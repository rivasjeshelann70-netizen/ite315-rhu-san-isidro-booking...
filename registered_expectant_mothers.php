<?php
// RHU San Isidro - Registered Expectant Mothers
$pageTitle = 'RHU San Isidro';
$clinicName = 'RHU San Isidro';
$portalSubtitle = 'Admin Monitoring Portal';
$lastSyncTime = '10:24 AM';

require_once __DIR__ . '/../includes/db.php';
if (empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
log_activity('admin_page_view', 'Administrator viewed Registered Expectant Mothers');
$db = db_connect();
$countPendingAppointments = (int)$db->query("SELECT COUNT(*) AS total FROM appointments WHERE status='Pending'")->fetch_assoc()['total'];
$countPatients = (int)$db->query("SELECT COUNT(*) AS total FROM patients")->fetch_assoc()['total'];
$countUnreadMessages = (int)$db->query("SELECT COUNT(*) AS total FROM messages WHERE status='Unread'")->fetch_assoc()['total'];
$rows = $db->query("SELECT id,patient_code,first_name,last_name,email,phone,address,gestational_weeks,risk_status,created_at FROM patients ORDER BY id DESC LIMIT 200");
$patients = [];
while ($row = $rows->fetch_assoc()) {
    $initials = strtoupper(substr($row['first_name'], 0, 1) . substr($row['last_name'], 0, 1));
    $trimester = $row['gestational_weeks'] ? (($row['gestational_weeks'] < 13) ? '1st Trimester' : (($row['gestational_weeks'] < 28) ? '2nd Trimester' : '3rd Trimester')) : 'Not set';
    $patients[] = [
        'initials' => $initials,
        'name' => $row['first_name'] . ' ' . $row['last_name'],
        'address' => $row['address'] ?: 'Address not set',
        'email' => $row['email'] ?: '-',
        'phone' => $row['phone'] ?: '-',
        'gestational_age' => ($row['gestational_weeks'] ? $row['gestational_weeks'] . ' Weeks (' . $trimester . ')' : 'Not set'),
        'nurse' => 'Nurse Maria Clara Santos, RN',
        'registered_date' => date('M d, Y', strtotime($row['created_at'])),
        'status' => $row['risk_status'] ?: 'Active',
        'status_type' => stripos((string)$row['risk_status'], 'risk') !== false ? 'high-risk' : 'active',
        '_db_id' => $row['id'],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <!-- Bootstrap 5.3 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-main: #f7f5f6;
            --bg-surface: #ffffff;
            --bg-sidebar: #fcfafb;
            --maroon-primary: #9B4D5B;
            --maroon-hover: #843E4B;
            --maroon-live: #9B4D5B;
            --border-subtle: #ece6e8;
            --border-soft: #e4dee0;
            --text-primary: #18181b;
            --text-secondary: #6b7280;
            --text-muted: #9ca3af;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background-color: var(--bg-main);
            color: var(--text-primary);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 13px;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Sidebar */
        .sidebar {
            width: 215px;
            min-width: 215px;
            background-color: var(--bg-sidebar);
            border-right: 1px solid var(--border-subtle);
            display: flex;
            flex-direction: column;
            z-index: 1030;
        }

        .brand-box {
            padding: 12px 14px;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-avatar {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background-color: var(--maroon-primary);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .brand-avatar img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 3px;
        }

        .brand-title {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.2;
            color: var(--text-primary);
        }

        .brand-subtitle {
            font-size: 10.5px;
            color: var(--text-secondary);
            line-height: 1.2;
            margin-top: 2px;
        }

        .sync-bar {
            padding: 8px 14px;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 10.5px;
        }

        .sync-status {
            color: #16a34a;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: #16a34a;
            display: inline-block;
        }

        .sync-time {
            color: var(--text-muted);
            font-size: 10px;
        }

        .nav-section-label {
            font-size: 9.5px;
            font-weight: 600;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            text-transform: uppercase;
            padding: 14px 14px 6px;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0 8px;
            margin: 0;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 10px;
            border-radius: 7px;
            color: #374151;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
            margin-bottom: 3px;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar-nav .nav-link:hover:not(.active) {
            background-color: #f2ecee;
            color: var(--text-primary);
        }

        .sidebar-nav .nav-link.active {
            background-color: var(--maroon-primary);
            color: #ffffff;
            font-weight: 600;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
        }

        .nav-left i {
            font-size: 13.5px;
            flex-shrink: 0;
        }

        .badge-pending {
            background-color: #fef3c7;
            color: #d97706;
            font-size: 10px;
            font-weight: 600;
            padding: 1px 6px;
            border-radius: 999px;
        }

        .badge-count-active {
            color: #ffffff;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-alert {
            background-color: #ef4444;
            color: #ffffff;
            font-size: 10px;
            font-weight: 600;
            padding: 1px 6px;
            border-radius: 999px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 14px 20px 22px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 14px;
        }

        .breadcrumb-mini {
            font-size: 10.5px;
            color: var(--text-muted);
            margin-bottom: 2px;
        }

        .page-title {
            font-size: 19px;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
            letter-spacing: -0.01em;
        }

        .btn-simulate {
            background-color: var(--bg-surface);
            color: #374151;
            border: 1px solid #e2dcdf;
            font-size: 11.5px;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 6px;
        }

        .btn-simulate:hover {
            background-color: #fafafa;
            border-color: #d1c9cd;
            color: var(--text-primary);
        }

        .btn-walkin {
            background-color: var(--maroon-primary);
            color: #ffffff;
            border: 1px solid var(--maroon-primary);
            font-size: 11.5px;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 6px;
        }

        .btn-walkin:hover {
            background-color: var(--maroon-hover);
            border-color: var(--maroon-hover);
            color: #ffffff;
        }

        /* Directory Card */
        .directory-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 10px;
            padding: 15px 16px;
        }

        .section-eyebrow {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.05em;
            color: var(--maroon-primary);
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .card-heading {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }

        .card-subtitle {
            font-size: 11px;
            color: var(--text-secondary);
            margin: 2px 0 0;
        }

        .search-input-wrap {
            position: relative;
            width: 215px;
        }

        .search-input-wrap i {
            position: absolute;
            left: 9px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 11px;
        }

        .search-input-box {
            width: 100%;
            font-size: 11px;
            padding: 5px 10px 5px 25px;
            border: 1px solid var(--border-soft);
            border-radius: 6px;
            background-color: var(--bg-surface);
            color: var(--text-primary);
        }

        .search-input-box::placeholder {
            color: var(--text-muted);
        }

        .btn-register-patient {
            background-color: var(--maroon-primary);
            color: #ffffff;
            border: 1px solid var(--maroon-primary);
            font-size: 11px;
            font-weight: 600;
            padding: 5px 11px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-register-patient:hover {
            background-color: var(--maroon-hover);
            border-color: var(--maroon-hover);
            color: #ffffff;
        }

        /* Table */
        .patients-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
        }

        .patients-table thead th {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: var(--text-muted);
            text-transform: uppercase;
            padding: 9px 10px;
            border-top: 1px solid var(--border-subtle);
            border-bottom: 1px solid var(--border-subtle);
            background-color: #fcfbfc;
            white-space: nowrap;
        }

        .patients-table tbody td {
            padding: 12px 10px;
            border-bottom: 1px solid #f3eff1;
            vertical-align: middle;
            font-size: 11px;
            color: #374151;
        }

        .patients-table tbody tr:last-child td {
            border-bottom: none;
        }

        .patient-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .initials-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background-color: #f3edf0;
            color: var(--maroon-primary);
            font-size: 10px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .patient-name {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.25;
        }

        .patient-address {
            font-size: 10px;
            color: var(--text-muted);
            line-height: 1.3;
            margin-top: 1px;
        }

        .contact-email {
            font-size: 11px;
            color: #374151;
            line-height: 1.3;
        }

        .contact-phone {
            font-size: 10px;
            color: var(--text-muted);
            line-height: 1.3;
            margin-top: 1px;
        }

        .badge-status-active {
            background-color: #dcfce7;
            color: #16a34a;
            font-size: 10px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 999px;
            display: inline-block;
        }

        .badge-status-high-risk {
            background-color: #fef3c7;
            color: #d97706;
            font-size: 10px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 999px;
            display: inline-block;
            line-height: 1.25;
        }

        .view-chart-link {
            color: var(--maroon-primary);
            font-size: 10.5px;
            font-weight: 600;
            text-decoration: none;
            line-height: 1.2;
            display: inline-block;
        }

        .view-chart-link:hover {
            color: var(--maroon-hover);
            text-decoration: underline;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: -220px;
                transition: left 0.2s ease;
            }

            .sidebar.show {
                left: 0;
                box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15);
            }

            .main-content {
                padding: 12px 14px 20px;
            }
        }

        @media (max-width: 575.98px) {
            .search-input-wrap {
                width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="admin-theme.css">
</head>
<body>
    <div class="app-shell">
        <!-- Left Sidebar -->
        <aside class="sidebar" id="sidebarMenu" aria-label="Primary Navigation">
            <div class="brand-box">
                <div class="brand-avatar">
                    <img src="../assets/icons/logo (2).png" alt="RHU San Isidro logo">
                </div>
                <div>
                    <div class="brand-title"><?php echo htmlspecialchars($clinicName); ?></div>
                    <div class="brand-subtitle"><?php echo htmlspecialchars($portalSubtitle); ?></div>
                </div>
            </div>

            <div class="sync-bar">
                <span class="sync-status">
                    <span class="status-dot"></span>
                    Frontend Live Sync
                </span>
                <span class="sync-time"><?php echo htmlspecialchars($lastSyncTime); ?></span>
            </div>

            <div class="nav-section-label">Activity &amp; Operations</div>
            <ul class="sidebar-nav">
                <li>
                    <a href="Actvity_Overview.php" class="nav-link">
                        <span class="nav-left">
                            <i class="bi bi-graph-up"></i>
                            <span>Activity Overview</span>
                        </span>
                    </a>
                </li>
                <li>
                    <a href="bookings_slot_management.php.php" class="nav-link">
                        <span class="nav-left">
                            <i class="bi bi-calendar3"></i>
                            <span>Bookings &amp; Slots</span>
                        </span>
                        <span class="badge-pending"><?php echo (int)$countPendingAppointments; ?></span>
                    </a>
                </li>
                <li>
                    <a href="registered_expectant_mothers.php" class="nav-link active">
                        <span class="nav-left">
                            <i class="bi bi-people-fill"></i>
                            <span>Registered Patients</span>
                        </span>
                        <span class="badge-count-active"><?php echo (int)$countPatients; ?></span>
                    </a>
                </li>
                <li>
                    <a href="report.php" class="nav-link">
                        <span class="nav-left"><i class="bi bi-file-earmark-text"></i><span>Reports &amp; Print</span></span>
                    </a>
                <li><a href="backup_restore.php" class="nav-link"><span class="nav-left"><i class="bi bi-database"></i><span>Backup &amp; Restore</span></span></a></li>
                </li>
            </ul>

            <div class="nav-section-label">Frontend Content CMS</div>
            <ul class="sidebar-nav">
                <li>
                    <a href="health_vaccines_cms.php" class="nav-link">
                        <span class="nav-left">
                            <i class="bi bi-file-earmark-medical"></i>
                            <span>Health &amp; Vaccines</span>
                        </span>
                    </a>
                </li>
                <li>
                    <a href="patient_inquiries_faqs_clinic_info.php" class="nav-link">
                        <span class="nav-left">
                            <i class="bi bi-envelope"></i>
                            <span>Inquiries, FAQs &amp; Info</span>
                        </span>
                        <span class="badge-alert"><?php echo (int)$countUnreadMessages; ?></span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content" id="registered-patients">
            <!-- Header -->
            <header class="page-header">
                <div class="d-flex align-items-start gap-2">
                    <button class="btn btn-sm btn-outline-secondary d-lg-none mt-1" type="button" id="sidebarToggle" aria-label="Toggle Menu">
                        <i class="bi bi-list"></i>
                    </button>
                    <div>
                        <div class="breadcrumb-mini">RHU San Isidro &gt; Registered Expectant Mothers</div>
                        <h1 class="page-title">Registered Expectant Mothers</h1>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-simulate" id="simulateBtn">
                        <i class="bi bi-lightning-charge-fill me-1"></i>Simulate Patient Activity
                    </button>
                    <button type="button" class="btn btn-walkin" id="walkinBtn">
                        <i class="bi bi-plus me-1"></i>New Walk-in Booking
                    </button>
                </div>
            </header>

            <!-- Directory Card -->
            <section class="directory-card" aria-label="Registered Expectant Mothers Directory">
                <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                    <div>
                        <div class="section-eyebrow">Frontend "Create Account" Directory</div>
                        <h2 class="card-heading">Registered Expectant Mothers</h2>
                        <p class="card-subtitle">Monitor maternal accounts, gestational age, and prenatal chart history</p>
                    </div>

                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <div class="search-input-wrap">
                            <i class="bi bi-search"></i>
                            <input type="text" id="patientSearchInput" class="search-input-box" placeholder="Search name, email, phone...">
                        </div>

                        <button type="button" class="btn-register-patient" id="registerPatientBtn">
                            <i class="bi bi-person-plus-fill"></i>
                            <span>Register Patient</span>
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="patients-table" id="patientsTable">
                        <thead>
                            <tr>
                                <th>PATIENT NAME</th>
                                <th>CONTACT DETAILS</th>
                                <th>GESTATIONAL AGE</th>
                                <th>ASSIGNED NURSE</th>
                                <th>REGISTERED DATE</th>
                                <th>ACCOUNT STATUS</th>
                                <th class="text-end">RECORDS</th>
                            </tr>
                        </thead>
                        <tbody id="patientsTableBody">
                            <?php foreach ($patients as $patient): ?>
                                <?php
                                    $isHighRisk = ($patient['status_type'] === 'high-risk');
                                    $badgeClass = $isHighRisk ? 'badge-status-high-risk' : 'badge-status-active';
                                    $searchBlob = strtolower(
                                        $patient['name'] . ' ' .
                                        $patient['address'] . ' ' .
                                        $patient['email'] . ' ' .
                                        $patient['phone'] . ' ' .
                                        $patient['nurse'] . ' ' .
                                        $patient['status']
                                    );
                                ?>
                                <tr data-search="<?php echo htmlspecialchars($searchBlob); ?>" data-db-id="<?php echo (int)$patient['_db_id']; ?>">
                                    <td>
                                        <div class="patient-cell">
                                            <span class="initials-avatar"><?php echo htmlspecialchars($patient['initials']); ?></span>
                                            <div>
                                                <div class="patient-name"><?php echo htmlspecialchars($patient['name']); ?></div>
                                                <div class="patient-address"><?php echo htmlspecialchars($patient['address']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="contact-email"><?php echo htmlspecialchars($patient['email']); ?></div>
                                        <div class="contact-phone"><?php echo htmlspecialchars($patient['phone']); ?></div>
                                    </td>
                                    <td><?php echo htmlspecialchars($patient['gestational_age']); ?></td>
                                    <td><?php echo htmlspecialchars($patient['nurse']); ?></td>
                                    <td><?php echo htmlspecialchars($patient['registered_date']); ?></td>
                                    <td>
                                        <span class="<?php echo $badgeClass; ?>">
                                            <?php echo htmlspecialchars($patient['status']); ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="#view-chart" class="view-chart-link">View<br>Chart</a>
                                        <a href="#delete-patient" class="view-chart-link delete-patient-link">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <!-- Bootstrap 5.3 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/admin-crud.js"></script>
    <script>
        (function () {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarMenu = document.getElementById('sidebarMenu');
            const searchInput = document.getElementById('patientSearchInput');
            const tableRows = document.querySelectorAll('#patientsTableBody tr');

            if (sidebarToggle && sidebarMenu) {
                sidebarToggle.addEventListener('click', function () {
                    sidebarMenu.classList.toggle('show');
                });
            }

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    const query = (searchInput.value || '').trim().toLowerCase();
                    tableRows.forEach(function (row) {
                        const haystack = row.getAttribute('data-search') || '';
                        row.style.display = (!query || haystack.indexOf(query) !== -1) ? '' : 'none';
                    });
                });
            }
        })();
    </script>
</body>
</html>


