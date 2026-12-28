<?php
require_once __DIR__ . '/../includes/db.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$db = db_connect();
$systemTitle = 'RHU San Isidro';
$backupMarker = '-- RHU SAN ISDIDRO PREGNANT HEALTHCARE BOOKING MANAGEMENT SYSTEM BACKUP';
$storageDir = __DIR__ . '/backups';
$historyFile = $storageDir . '/history.json';
$maxBackupBytes = 20 * 1024 * 1024;
$message = '';
$messageType = 'success';

if (empty($_SESSION['backup_csrf'])) {
    $_SESSION['backup_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['backup_csrf'];

function backup_history_read(string $historyFile): array
{
    if (!is_file($historyFile)) return [];
    $items = json_decode((string)file_get_contents($historyFile), true);
    return is_array($items) ? $items : [];
}

function backup_history_write(string $historyFile, array $items): void
{
    foreach (array_slice($items, 100) as $expired) {
        if (isset($expired['id']) && preg_match('/^[a-f0-9]{32}$/', (string)$expired['id'])) {
            @unlink(dirname($historyFile) . '/' . $expired['id'] . '.sql');
        }
    }
    $json = json_encode(array_slice($items, 0, 100), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if ($json === false || file_put_contents($historyFile, $json, LOCK_EX) === false) {
        throw new RuntimeException('Could not update backup history.');
    }
}

function backup_safe_name(string $id): string
{
    if (!preg_match('/^[a-f0-9]{32}$/', $id)) throw new RuntimeException('Invalid backup reference.');
    return $id . '.sql';
}

function backup_sql_value(mysqli $db, $value): string
{
    return $value === null ? 'NULL' : "'" . $db->real_escape_string((string)$value) . "'";
}

function record_backup(array &$history, string $id, string $name, int $size, string $source): void
{
    array_unshift($history, [
        'id' => $id,
        'name' => $name,
        'created_at' => date('Y-m-d H:i:s'),
        'size' => $size,
        'source' => $source,
        'status' => 'Available',
    ]);
}

if (!is_dir($storageDir) && !mkdir($storageDir, 0700, true) && !is_dir($storageDir)) {
    throw new RuntimeException('Backup storage is not available.');
}
// Keep SQL dumps and the history manifest from being served directly by Apache.
$denyFile = $storageDir . '/.htaccess';
if (!is_file($denyFile)) file_put_contents($denyFile, "Require all denied\n", LOCK_EX);
$indexFile = $storageDir . '/index.php';
if (!is_file($indexFile)) file_put_contents($indexFile, "<?php http_response_code(404); exit;\n", LOCK_EX);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrfToken, (string)($_POST['csrf_token'] ?? ''))) {
        $message = 'Your session token expired. Reload the page and try again.';
        $messageType = 'danger';
    } else {
        $history = backup_history_read($historyFile);
        $action = (string)($_POST['action'] ?? '');
        try {
            if ($action === 'backup') {
                $tablesResult = $db->query('SHOW TABLES');
                $tables = [];
                while ($row = $tablesResult->fetch_row()) $tables[] = $row[0];
                $dump = $backupMarker . "\n-- Generated: " . date('Y-m-d H:i:s') . "\nSET FOREIGN_KEY_CHECKS=0;\n\n";
                foreach ($tables as $table) {
                    $safeTable = '`' . str_replace('`', '``', $table) . '`';
                    $createResult = $db->query('SHOW CREATE TABLE ' . $safeTable);
                    $create = $createResult->fetch_row();
                    $dump .= 'DROP TABLE IF EXISTS ' . $safeTable . ";\n" . $create[1] . ";\n";
                    $rows = $db->query('SELECT * FROM ' . $safeTable);
                    while ($data = $rows->fetch_assoc()) {
                        $columns = array_map(static fn($column) => '`' . str_replace('`', '``', $column) . '`', array_keys($data));
                        $values = array_map(static fn($value) => backup_sql_value($db, $value), array_values($data));
                        $dump .= 'INSERT INTO ' . $safeTable . ' (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $values) . ");\n";
                    }
                    $dump .= "\n";
                }
                $dump .= "SET FOREIGN_KEY_CHECKS=1;\n";
                $id = bin2hex(random_bytes(16));
                $filename = $id . '.sql';
                if (file_put_contents($storageDir . '/' . $filename, $dump, LOCK_EX) === false) throw new RuntimeException('Could not save the backup file.');
                record_backup($history, $id, 'Database backup ' . date('Y-m-d H:i:s'), strlen($dump), 'Created');
                backup_history_write($historyFile, $history);
                log_activity('database_backup_created', 'Administrator created database backup');
                header('Content-Type: application/sql; charset=utf-8');
                header('Content-Disposition: attachment; filename="rhu-backup-' . date('Y-m-d-His') . '.sql"');
                header('Content-Length: ' . strlen($dump));
                echo $dump;
                exit;
            }

            if ($action === 'upload_restore') {
                if (!isset($_FILES['backup_file']) || $_FILES['backup_file']['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Select a valid SQL backup file.');
                if ($_FILES['backup_file']['size'] > $maxBackupBytes) throw new RuntimeException('Backup files must be 20 MB or smaller.');
                $originalName = basename((string)$_FILES['backup_file']['name']);
                if (strtolower(pathinfo($originalName, PATHINFO_EXTENSION)) !== 'sql') throw new RuntimeException('Only .sql backup files are accepted.');
                if (($_POST['confirm_restore'] ?? '') !== 'RESTORE') throw new RuntimeException('Type RESTORE in the confirmation field to proceed.');
                $sql = file_get_contents($_FILES['backup_file']['tmp_name']);
                if ($sql === false || trim($sql) === '' || (strpos($sql, $backupMarker) !== 0 && strpos($sql, '-- RHU SAN ISDIDRO PREGNANT HEALTHCARE BOOKING MANAGEMENT SYSTEM BACKUP') !== 0 && strpos($sql, '-- BRGY LOBAGON WASTE COLLECTION MANAGEMENT SYSTEM BACKUP') !== 0)) throw new RuntimeException('This file is not a recognized RHU database backup.');
                $id = bin2hex(random_bytes(16));
                $target = $storageDir . '/' . $id . '.sql';
                if (file_put_contents($target, $sql, LOCK_EX) === false) throw new RuntimeException('Could not store the uploaded backup.');
                record_backup($history, $id, $originalName, strlen($sql), 'Uploaded');
                backup_history_write($historyFile, $history);
                if (!$db->multi_query($sql)) throw new RuntimeException('The database rejected the backup file.');
                do {
                    if ($result = $db->store_result()) $result->free();
                    if (!$db->more_results()) break;
                    if (!$db->next_result()) throw new RuntimeException('The backup could not be fully restored.');
                } while (true);
                log_activity('database_restored', 'Administrator restored backup ' . $originalName);
                $message = 'Backup uploaded and restored successfully.';
            } elseif ($action === 'restore_saved') {
                if (($_POST['confirm_restore'] ?? '') !== 'RESTORE') throw new RuntimeException('Type RESTORE in the confirmation field to proceed.');
                $id = (string)($_POST['backup_id'] ?? '');
                backup_safe_name($id);
                $entry = null;
                foreach ($history as $item) if (($item['id'] ?? '') === $id) { $entry = $item; break; }
                if (!$entry || !is_file($storageDir . '/' . $id . '.sql')) throw new RuntimeException('That backup is no longer available.');
                $sql = file_get_contents($storageDir . '/' . $id . '.sql');
                if ($sql === false || (strpos($sql, $backupMarker) !== 0 && strpos($sql, '-- RHU SAN ISDIDRO PREGNANT HEALTHCARE BOOKING MANAGEMENT SYSTEM BACKUP') !== 0 && strpos($sql, '-- BRGY LOBAGON WASTE COLLECTION MANAGEMENT SYSTEM BACKUP') !== 0)) throw new RuntimeException('The saved backup file is invalid.');
                if (!$db->multi_query($sql)) throw new RuntimeException('The database rejected the backup file.');
                do {
                    if ($result = $db->store_result()) $result->free();
                    if (!$db->more_results()) break;
                    if (!$db->next_result()) throw new RuntimeException('The backup could not be fully restored.');
                } while (true);
                log_activity('database_restored', 'Administrator restored saved backup ' . $entry['name']);
                $message = 'Saved backup restored successfully.';
            } elseif ($action === 'download_saved') {
                $id = (string)($_POST['backup_id'] ?? '');
                $filename = backup_safe_name($id);
                $entry = null;
                foreach ($history as $item) if (($item['id'] ?? '') === $id) { $entry = $item; break; }
                if (!$entry || !is_file($storageDir . '/' . $filename)) throw new RuntimeException('That backup is no longer available.');
                $content = file_get_contents($storageDir . '/' . $filename);
                if ($content === false) throw new RuntimeException('Could not read the backup file.');
                log_activity('database_backup_downloaded', 'Administrator downloaded saved backup');
                header('Content-Type: application/sql; charset=utf-8');
                header('Content-Disposition: attachment; filename="rhu-backup-' . preg_replace('/[^0-9-]/', '', str_replace(' ', '-', $entry['created_at'])) . '.sql"');
                header('Content-Length: ' . strlen($content));
                echo $content;
                exit;
            } elseif ($action === 'delete_saved') {
                $id = (string)($_POST['backup_id'] ?? '');
                $filename = backup_safe_name($id);
                if (!unlink($storageDir . '/' . $filename)) throw new RuntimeException('Could not delete that backup.');
                $history = array_values(array_filter($history, static fn($item) => ($item['id'] ?? '') !== $id));
                backup_history_write($historyFile, $history);
                log_activity('database_backup_deleted', 'Administrator deleted a saved database backup');
                $message = 'Backup deleted.';
            } else {
                throw new RuntimeException('Unknown backup action.');
            }
        } catch (Throwable $error) {
            $message = $error->getMessage();
            $messageType = 'danger';
            while ($db->more_results()) {
                if (!$db->next_result()) break;
                if ($result = $db->store_result()) $result->free();
            }
        }
    }
}

$history = backup_history_read($historyFile);
log_activity('admin_page_view', 'Administrator viewed Backup & Restore');
function backup_h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function backup_size($bytes): string { return number_format((int)$bytes / 1024, 1) . ' KB'; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Database Backup &amp; Restore — <?= backup_h($systemTitle) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="admin-theme.css" rel="stylesheet">
    <style>
        .backup-panel{background:#fff;border:1px solid var(--admin-rose-border);border-radius:12px;padding:24px;margin-top:20px;box-shadow:0 1px 2px rgba(15,23,42,.03)}
        .backup-icon{font-size:22px;color:var(--admin-rose)}
        .table td,.table th{vertical-align:middle}
        .action-row{display:flex;gap:8px;flex-wrap:wrap}
        .backup-name{font-weight:600}
        .table-responsive{overflow-x:auto}
        .btn-admin-primary{background:var(--admin-rose);border-color:var(--admin-rose);color:#fff}
        .btn-admin-primary:hover{background:var(--admin-rose-hover);border-color:var(--admin-rose-hover);color:#fff}
        .btn-admin-outline{border-color:var(--admin-rose);color:var(--admin-rose)}
        .btn-admin-outline:hover{background:var(--admin-rose);color:#fff}
        @media(max-width:760px){.backup-panel{padding:18px}}
    </style>
</head>
<body><div class="app-shell">
    <aside class="sidebar" id="sidebarMenu" aria-label="Primary Navigation">
        <div class="brand-box">
            <div class="brand-avatar"><img src="../assets/icons/logo (2).png" alt="RHU San Isidro logo"></div>
            <div><div class="brand-title"><?= backup_h($systemTitle) ?></div><div class="brand-subtitle">Admin Monitoring Portal</div></div>
        </div>
        <div class="sync-bar"><span class="sync-status"><span class="status-dot"></span>Admin Portal</span><span class="sync-time">RHU San Isidro</span></div>
        <div class="nav-section-label">Activity &amp; Operations</div>
        <ul class="sidebar-nav">
            <li><a class="nav-link" href="Actvity_Overview.php"><i class="bi bi-graph-up"></i>Activity Overview</a></li>
            <li><a class="nav-link" href="bookings_slot_management.php.php"><i class="bi bi-calendar3"></i>Bookings &amp; Slots</a></li>
            <li><a class="nav-link" href="registered_expectant_mothers.php"><i class="bi bi-people"></i>Registered Patients</a></li>
            <li><a class="nav-link" href="report.php"><i class="bi bi-file-earmark-text"></i>Reports &amp; Print</a></li>
            <li><a class="nav-link active" href="backup_restore.php"><i class="bi bi-database"></i>Backup &amp; Restore</a></li>
        </ul>
        <div class="nav-section-label">Frontend Content CMS</div>
        <ul class="sidebar-nav">
            <li><a class="nav-link" href="health_vaccines_cms.php"><i class="bi bi-file-earmark-medical"></i>Health &amp; Vaccines</a></li>
            <li><a class="nav-link" href="patient_inquiries_faqs_clinic_info.php"><i class="bi bi-envelope"></i>Inquiries, FAQs &amp; Info</a></li>
        </ul>
  </aside>
    <main class="main-content">
        <header class="page-header"><div><div class="section-eyebrow">System Administration / Database</div><h1 class="page-title h3 mt-1 mb-0">Database Backup &amp; Restore</h1></div></header>
    <p class="text-secondary">Create and download full database backups, restore a backup, and review securely stored backup history.</p>
    <?php if ($message !== ''): ?><div class="alert alert-<?= backup_h($messageType) ?>" role="alert"><?= backup_h($message) ?></div><?php endif; ?>
    <div class="row g-3 mt-1">
            <div class="col-lg-6"><section class="backup-panel h-100"><div class="d-flex gap-3"><i class="bi bi-download backup-icon"></i><div><h2 class="h5">Create database backup</h2><p class="text-secondary">Save a full SQL copy and download it to your device. A protected copy will appear in backup history.</p>
                <form method="post"><input type="hidden" name="csrf_token" value="<?= backup_h($csrfToken) ?>"><input type="hidden" name="action" value="backup"><button class="btn btn-admin-primary" type="submit"><i class="bi bi-download me-2"></i>Create &amp; Download</button></form>
      </div></div></section></div>
            <div class="col-lg-6"><section class="backup-panel h-100"><div class="d-flex gap-3"><i class="bi bi-upload backup-icon"></i><div class="flex-grow-1"><h2 class="h5">Upload and restore</h2><p class="text-secondary">Restore a system backup file up to 20 MB. Restoring replaces database tables and records.</p>
        <form method="post" enctype="multipart/form-data" onsubmit="return confirm('Restore this backup? Existing database tables and records may be replaced.');">
          <input type="hidden" name="csrf_token" value="<?= backup_h($csrfToken) ?>"><input type="hidden" name="action" value="upload_restore"><div class="mb-3"><label class="form-label" for="backup_file">SQL backup file</label><input class="form-control" type="file" name="backup_file" id="backup_file" accept=".sql,application/sql,text/plain" required></div>
          <div class="mb-3"><label class="form-label" for="confirm_restore_upload">Type RESTORE to confirm</label><input class="form-control" id="confirm_restore_upload" name="confirm_restore" autocomplete="off" required></div><button class="btn btn-admin-outline" type="submit"><i class="bi bi-arrow-counterclockwise me-2"></i>Upload &amp; Restore</button>
        </form>
      </div></div></section></div>
    </div>
    <section class="backup-panel"><div class="d-flex justify-content-between align-items-start flex-wrap gap-2"><div><h2 class="h5 mb-1">Backup history</h2><p class="text-secondary mb-0">Stored backup files are restricted to authenticated admin actions.</p></div><span class="badge text-bg-light"><?= count($history) ?> backups</span></div>
      <div class="table-responsive mt-3"><table class="table table-hover"><thead><tr><th>Backup</th><th>Created</th><th>Source</th><th>Size</th><th>Actions</th></tr></thead><tbody>
      <?php if (!$history): ?><tr><td colspan="5" class="text-center text-secondary py-4">No backups yet.</td></tr><?php else: foreach ($history as $item): ?><tr>
        <td><div class="backup-name"><?= backup_h($item['name'] ?? 'Database backup') ?></div><small class="text-secondary"><?= backup_h($item['status'] ?? 'Available') ?></small></td><td><?= backup_h($item['created_at'] ?? '') ?></td><td><?= backup_h($item['source'] ?? '') ?></td><td><?= backup_size($item['size'] ?? 0) ?></td>
        <td><div class="action-row"><form method="post"><input type="hidden" name="csrf_token" value="<?= backup_h($csrfToken) ?>"><input type="hidden" name="backup_id" value="<?= backup_h($item['id'] ?? '') ?>"><input type="hidden" name="action" value="download_saved"><button class="btn btn-sm btn-outline-secondary" type="submit" aria-label="Download backup"><i class="bi bi-download"></i></button></form>
          <form method="post" onsubmit="return confirm('Restore this saved backup? Current records may be replaced.');"><input type="hidden" name="csrf_token" value="<?= backup_h($csrfToken) ?>"><input type="hidden" name="backup_id" value="<?= backup_h($item['id'] ?? '') ?>"><input type="hidden" name="action" value="restore_saved"><input type="hidden" name="confirm_restore" value="RESTORE"><button class="btn btn-sm btn-outline-danger" type="submit">Restore</button></form>
          <form method="post" onsubmit="return confirm('Permanently delete this backup file?');"><input type="hidden" name="csrf_token" value="<?= backup_h($csrfToken) ?>"><input type="hidden" name="backup_id" value="<?= backup_h($item['id'] ?? '') ?>"><input type="hidden" name="action" value="delete_saved"><button class="btn btn-sm btn-outline-secondary" type="submit" aria-label="Delete backup"><i class="bi bi-trash"></i></button></form></div></td>
      </tr><?php endforeach; endif; ?></tbody></table></div>
    </section>
  </main>
</div></body></html>
