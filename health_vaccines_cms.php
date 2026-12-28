<?php
// RHU San Isidro - Health Resources & Prenatal Immunizations CMS
$pageTitle = 'RHU San Isidro';
$clinicName = 'RHU San Isidro';
$portalSubtitle = 'Admin Monitoring Portal';
$lastSyncTime = '10:24 AM';

require_once __DIR__ . '/../includes/db.php';
if (empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
log_activity('admin_page_view', 'Administrator viewed Health & Vaccines CMS');
$db = db_connect();
$countPendingAppointments = (int)$db->query("SELECT COUNT(*) AS total FROM appointments WHERE status='Pending'")->fetch_assoc()['total'];
$countPatients = (int)$db->query("SELECT COUNT(*) AS total FROM patients")->fetch_assoc()['total'];
$countUnreadMessages = (int)$db->query("SELECT COUNT(*) AS total FROM messages WHERE status='Unread'")->fetch_assoc()['total'];
$pregnancyGuides = [];
$resourceRows = $db->query("SELECT id,title,description,is_published FROM health_resources ORDER BY id");
while ($row = $resourceRows->fetch_assoc()) $pregnancyGuides[] = ['id'=>$row['id'],'title'=>$row['title'],'description'=>$row['description'],'status'=>$row['is_published']?'Published':'Draft','icon'=>'bi-heart-pulse','icon_bg'=>'#F7ECEE','icon_color'=>'#9B4D5B'];
$weeklyHealthTips = [];
$tipRows = $db->query("SELECT id,title,content FROM health_tips WHERE is_active=1 ORDER BY id");
while ($row = $tipRows->fetch_assoc()) $weeklyHealthTips[] = ['id'=>$row['id'],'title'=>$row['title'],'description'=>$row['content']];
$immunizationSchedule = [];
$immRows = $db->query("SELECT id,vaccine,recommended_week,purpose FROM health_immunizations WHERE is_active=1 ORDER BY id");
while ($row = $immRows->fetch_assoc()) $immunizationSchedule[] = ['id'=>$row['id'],'vaccine'=>$row['vaccine'],'recommended_week'=>$row['recommended_week'],'purpose'=>$row['purpose']];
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
            --border-soft: #e5dfe1;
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

        .badge-count {
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 500;
        }

        .badge-alert {
            background-color: #ef4444;
            color: #ffffff;
            font-size: 10px;
            font-weight: 600;
            padding: 1px 6px;
            border-radius: 999px;
        }

        /* Main Workspace */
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

        /* Section Cards */
        .panel-card {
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

        .btn-maroon-sm {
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

        .btn-maroon-sm:hover {
            background-color: var(--maroon-hover);
            border-color: var(--maroon-hover);
            color: #ffffff;
        }

        /* Guide Cards */
        .guide-subcard {
            border: 1px solid #f0eaec;
            border-radius: 8px;
            padding: 12px;
            background-color: #ffffff;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .guide-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .guide-icon-box {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }

        .badge-published {
            background-color: #dcfce7;
            color: #16a34a;
            font-size: 9.5px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 999px;
            border: 0;
            font-family: inherit;
            cursor: pointer;
        }

        .badge-published[data-published="0"] {
            background-color: #f1f5f9;
            color: #64748b;
        }

        .guide-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .guide-desc {
            font-size: 10.5px;
            color: var(--text-secondary);
            line-height: 1.38;
            margin-bottom: 12px;
        }

        .guide-footer {
            border-top: 1px solid #f4f0f2;
            padding-top: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 10.5px;
        }

        .cta-muted {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
        }

        .remove-link {
            color: #e11d48;
            text-decoration: none;
            font-weight: 500;
        }

        .remove-link:hover {
            text-decoration: underline;
        }

        /* Health Tips of the Week */
        .live-card-tag {
            background-color: #f3f0f1;
            color: #6b7280;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.04em;
            padding: 2px 7px;
            border-radius: 4px;
            text-transform: uppercase;
        }

        .tip-item {
            border: 1px solid #f0eaec;
            border-radius: 8px;
            padding: 9px 11px;
            margin-top: 9px;
            background-color: #ffffff;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .tip-check-icon {
            color: #7c3aed;
            font-size: 13px;
            margin-top: 1px;
            flex-shrink: 0;
        }

        .tip-title {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.25;
        }

        .tip-desc {
            font-size: 10.5px;
            color: var(--text-secondary);
            line-height: 1.35;
            margin-top: 2px;
        }

        .tip-trash {
            color: #d1d5db;
            font-size: 11px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .tip-trash:hover {
            color: #ef4444;
        }

        .btn-add-tip {
            width: 100%;
            margin-top: 11px;
            background-color: #faf8f9;
            border: 1px dashed #d8cfd3;
            color: #374151;
            font-size: 11px;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 6px;
        }

        .btn-add-tip:hover {
            background-color: #f4eff1;
            color: var(--text-primary);
        }

        /* Immunizations Table */
        .imm-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
        }

        .imm-table thead th {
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

        .imm-table tbody td {
            padding: 12px 10px;
            border-bottom: 1px solid #f3eff1;
            vertical-align: middle;
            font-size: 11px;
            color: #374151;
        }

        .imm-table tbody tr:last-child td {
            border-bottom: none;
        }

        .vaccine-name {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-primary);
            white-space: nowrap;
        }

        .delete-action-link {
            color: #e11d48;
            font-size: 11px;
            font-weight: 500;
            text-decoration: none;
        }

        .delete-action-link:hover {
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
                    <a href="registered_expectant_mothers.php" class="nav-link">
                        <span class="nav-left">
                            <i class="bi bi-people"></i>
                            <span>Registered Patients</span>
                        </span>
                        <span class="badge-count"><?php echo (int)$countPatients; ?></span>
                    </a>
                </li>
                <li>
                    <a href="report.php" class="nav-link">
                        <span class="nav-left">
                            <i class="bi bi-file-earmark-text"></i>
                            <span>Reports &amp; Print</span>
                        </span>
                    </a>
                <li><a href="backup_restore.php" class="nav-link"><span class="nav-left"><i class="bi bi-database"></i><span>Backup &amp; Restore</span></span></a></li>
                </li>
            </ul>

            <div class="nav-section-label">Frontend Content CMS</div>
            <ul class="sidebar-nav">
                <li>
                    <a href="health_vaccines_cms.php" class="nav-link active">
                        <span class="nav-left">
                            <i class="bi bi-file-earmark-medical-fill"></i>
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

        <!-- Main Workspace -->
        <main class="main-content" id="health-vaccines">
            <!-- Header -->
            <header class="page-header">
                <div class="d-flex align-items-start gap-2">
                    <button class="btn btn-sm btn-outline-secondary d-lg-none mt-1" type="button" id="sidebarToggle" aria-label="Toggle Menu">
                        <i class="bi bi-list"></i>
                    </button>
                    <div>
                        <div class="breadcrumb-mini">RHU San Isidro &gt; Health Resources &amp; Prenatal Immunizations CMS</div>
                        <h1 class="page-title">Health Resources &amp; Prenatal Immunizations CMS</h1>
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

            <!-- Top Row: Educational Pregnancy Guides + Health Tips of the Week -->
            <section class="row g-3 mb-3">
                <div class="col-xl-8">
                    <div class="panel-card h-100">
                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-3">
                            <div>
                                <div class="section-eyebrow">Frontend Health Resources Cards</div>
                                <h2 class="card-heading">Educational Pregnancy Guides</h2>
                            </div>
                            <button type="button" class="btn btn-maroon-sm" id="addGuideBtn">
                                <i class="bi bi-plus"></i>
                                <span>Add Guide</span>
                            </button>
                        </div>

                        <div class="row g-2 row-cols-1 row-cols-md-3">
                            <?php foreach ($pregnancyGuides as $guide): ?>
                                <div class="col">
                                    <div class="guide-subcard" data-db-id="<?php echo (int)$guide['id']; ?>">
                                        <div>
                                            <div class="guide-top">
                                                <span class="guide-icon-box" style="background-color: <?php echo htmlspecialchars($guide['icon_bg']); ?>; color: <?php echo htmlspecialchars($guide['icon_color']); ?>;">
                                                    <i class="bi <?php echo htmlspecialchars($guide['icon']); ?>"></i>
                                                </span>
                                                <button type="button" class="badge-published resource-publish-toggle" data-published="<?php echo $guide['status'] === 'Published' ? '1' : '0'; ?>" aria-label="<?php echo $guide['status'] === 'Published' ? 'Hide this guide from the frontend' : 'Publish this guide to the frontend'; ?>" title="Click to <?php echo $guide['status'] === 'Published' ? 'hide' : 'publish'; ?> this guide"><?php echo htmlspecialchars($guide['status']); ?></button>
                                            </div>
                                            <div class="guide-title"><?php echo htmlspecialchars($guide['title']); ?></div>
                                            <div class="guide-desc"><?php echo htmlspecialchars($guide['description']); ?></div>
                                        </div>
                                        <div class="guide-footer">
                                            <a href="#guide-cta" class="cta-muted">Read Guide CTA</a>
                                            <a href="#remove-guide" class="remove-link">Remove</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4">
                    <div class="panel-card h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-start justify-content-between gap-2">
                                <h2 class="card-heading">Health Tips of the Week</h2>
                                <span class="live-card-tag">Live Card</span>
                            </div>
                            <p class="card-subtitle">For a healthy mom and baby, these tips are highlighted on the patient portal:</p>

                            <?php foreach ($weeklyHealthTips as $tip): ?>
                                <div class="tip-item" data-db-id="<?php echo (int)$tip['id']; ?>">
                                    <div class="d-flex align-items-start gap-2">
                                        <i class="bi bi-check-circle-fill tip-check-icon"></i>
                                        <div>
                                            <div class="tip-title"><?php echo htmlspecialchars($tip['title']); ?></div>
                                            <div class="tip-desc"><?php echo htmlspecialchars($tip['description']); ?></div>
                                        </div>
                                    </div>
                                    <a href="#delete-tip" class="tip-trash" aria-label="Delete tip"><i class="bi bi-trash"></i></a>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <button type="button" class="btn btn-add-tip" id="addTipBtn">
                            + Add / Edit Weekly Health Tip
                        </button>
                    </div>
                </div>
            </section>

            <!-- Bottom Section: Required Prenatal Immunizations Schedule -->
            <section class="panel-card" aria-label="Required Prenatal Immunizations Schedule">
                <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                    <div>
                        <h2 class="card-heading">Required Prenatal Immunizations Schedule</h2>
                        <p class="card-subtitle">Directly updates the "Required Prenatal Immunizations" table on the patient Health Resources page</p>
                    </div>
                    <button type="button" class="btn btn-maroon-sm" id="addImmunizationBtn">
                        <i class="bi bi-pencil-square"></i>
                        <span>Add Immunization Row</span>
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="imm-table">
                        <thead>
                            <tr>
                                <th>VACCINE</th>
                                <th>RECOMMENDED WEEK</th>
                                <th>PURPOSE</th>
                                <th class="text-end">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($immunizationSchedule as $row): ?>
                                <tr data-db-id="<?php echo (int)$row['id']; ?>">
                                    <td><span class="vaccine-name"><?php echo htmlspecialchars($row['vaccine']); ?></span></td>
                                    <td><?php echo htmlspecialchars($row['recommended_week']); ?></td>
                                    <td><?php echo htmlspecialchars($row['purpose']); ?></td>
                                    <td class="text-end">
                                        <a href="#delete-row" class="delete-action-link">Delete</a>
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

            if (sidebarToggle && sidebarMenu) {
                sidebarToggle.addEventListener('click', function () {
                    sidebarMenu.classList.toggle('show');
                });
            }
        })();
    </script>
</body>
</html>


