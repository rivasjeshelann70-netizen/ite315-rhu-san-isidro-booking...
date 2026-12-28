<?php
// RHU San Isidro - Patient Inquiries, FAQs & Clinic Info
$pageTitle = 'RHU San Isidro';
$clinicName = 'RHU San Isidro';
$portalSubtitle = 'Admin Monitoring Portal';
$lastSyncTime = '10:24 AM';

require_once __DIR__ . '/../includes/db.php';
if (empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
log_activity('admin_page_view', 'Administrator viewed Inquiries, FAQs & Clinic Info');
$db = db_connect();
$countPendingAppointments = (int)$db->query("SELECT COUNT(*) AS total FROM appointments WHERE status='Pending'")->fetch_assoc()['total'];
$countPatients = (int)$db->query("SELECT COUNT(*) AS total FROM patients")->fetch_assoc()['total'];
$countUnreadMessages = (int)$db->query("SELECT COUNT(*) AS total FROM messages WHERE status='Unread'")->fetch_assoc()['total'];
$inquiries = [];
$messageRows = $db->query("SELECT id,full_name,email,phone,subject,message,status,created_at FROM messages ORDER BY id DESC LIMIT 200");
while ($row = $messageRows->fetch_assoc()) $inquiries[]=['id'=>'INQ-'.str_pad((string)$row['id'],3,'0',STR_PAD_LEFT),'status'=>$row['status'],'status_type'=>strtolower($row['status'])==='unread'?'unread':'replied','subject'=>$row['subject'],'time_ago'=>date('M j, Y g:i A',strtotime($row['created_at'])),'message'=>'"'.addslashes($row['message']).'"','sender'=>$row['full_name'].' ('.$row['email'].' â€¢ '.($row['phone']?:'-').')','reply'=>null,'action_label'=>strtolower($row['status'])==='unread'?'Reply Now':'Update Reply','_db_id'=>$row['id']];
$faqs = [];
$faqRows = $db->query("SELECT id,question,answer FROM faqs WHERE is_published=1 ORDER BY sort_order,id");
while ($row=$faqRows->fetch_assoc()) $faqs[]=['id'=>$row['id'],'question'=>$row['question'],'answer'=>$row['answer']];
$clinicDetails=[];
$settingRows=$db->query("SELECT setting_key,setting_value FROM clinic_settings");
while($row=$settingRows->fetch_assoc()) $clinicDetails[$row['setting_key']]=$row['setting_value'];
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

        .badge-alert-active {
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

        /* Cards */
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

        .filter-dropdown-sm {
            font-size: 11px;
            font-weight: 500;
            color: #374151;
            border: 1px solid var(--border-soft);
            border-radius: 6px;
            padding: 4px 10px;
            background-color: var(--bg-surface);
        }

        /* Inquiry Items */
        .inquiry-row {
            border-top: 1px solid #f2edf0;
            padding: 13px 0;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
        }

        .inquiry-row:first-of-type {
            margin-top: 10px;
        }

        .badge-unread,
        .admin-reply-box {
            background-color: #b85f70;
            color: #ffffff;
        }

        .badge-replied {
            background-color: #dcfce7;
            color: #16a34a;
            font-size: 9px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 4px;
        }

        .inquiry-subject {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .inquiry-time {
            font-size: 10px;
            color: var(--text-muted);
        }

        .inquiry-quote {
            font-size: 11px;
            color: #374151;
            margin-top: 4px;
        }

        .inquiry-sender {
            font-size: 10px;
            color: var(--text-muted);
            margin-top: 3px;
        }

        .admin-reply-box {
            background-color: #fdf6f8;
            border: 1px solid #f3dce3;
            border-radius: 6px;
            padding: 6px 10px;
            margin-top: 7px;
            font-size: 10.5px;
            color: #7c1d36;
            font-weight: 500;
        }

        .btn-reply-maroon {
            background-color: var(--maroon-primary);
            color: #ffffff;
            border: 1px solid var(--maroon-primary);
            font-size: 10.5px;
            font-weight: 600;
            padding: 5px 11px;
            border-radius: 6px;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-reply-maroon:hover {
            background-color: var(--maroon-hover);
            border-color: var(--maroon-hover);
            color: #ffffff;
        }

        .btn-reply-outline {
            background-color: var(--bg-surface);
            color: #374151;
            border: 1px solid var(--border-soft);
            font-size: 10.5px;
            font-weight: 600;
            padding: 5px 11px;
            border-radius: 6px;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-reply-outline:hover {
            background-color: #f9f6f7;
            color: var(--text-primary);
        }

        /* FAQ Cards */
        .faq-item-card {
            border: 1px solid #f0eaec;
            border-radius: 8px;
            padding: 10px 12px;
            margin-top: 10px;
            background-color: #ffffff;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .faq-item-card[data-db-id] {
            cursor: pointer;
        }

        .faq-question {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 2px;
        }

        .faq-answer {
            font-size: 10.5px;
            color: var(--text-secondary);
            line-height: 1.38;
        }

        .faq-edit-icon {
            color: #9ca3af;
            font-size: 12px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .faq-edit-icon:hover {
            color: var(--maroon-primary);
        }

        /* Clinic Details Form */
        .clinic-field-label {
            font-size: 10.5px;
            font-weight: 700;
            color: #374151;
            margin-bottom: 4px;
            display: block;
        }

        .clinic-input {
            width: 100%;
            font-size: 11px;
            color: #374151;
            background-color: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 6px;
            padding: 6px 10px;
            margin-bottom: 10px;
        }

        .btn-save-clinic {
            width: 100%;
            background-color: var(--maroon-primary);
            color: #ffffff;
            border: 1px solid var(--maroon-primary);
            border-radius: 6px;
            padding: 7px 12px;
            font-size: 11.5px;
            font-weight: 600;
            margin-top: 2px;
        }

        .btn-save-clinic:hover {
            background-color: var(--maroon-hover);
            border-color: var(--maroon-hover);
            color: #ffffff;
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
                    <a href="health_vaccines_cms.php" class="nav-link">
                        <span class="nav-left">
                            <i class="bi bi-file-earmark-medical"></i>
                            <span>Health &amp; Vaccines</span>
                        </span>
                    </a>
                </li>
                <li>
                    <a href="patient_inquiries_faqs_clinic_info.php" class="nav-link active">
                        <span class="nav-left">
                            <i class="bi bi-envelope-fill"></i>
                            <span>Inquiries, FAQs &amp; Info</span>
                        </span>
                        <span class="badge-alert-active"><?php echo (int)$countUnreadMessages; ?></span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Workspace -->
        <main class="main-content" id="inquiries-faqs">
            <!-- Header -->
            <header class="page-header">
                <div class="d-flex align-items-start gap-2">
                    <button class="btn btn-sm btn-outline-secondary d-lg-none mt-1" type="button" id="sidebarToggle" aria-label="Toggle Menu">
                        <i class="bi bi-list"></i>
                    </button>
                    <div>
                        <div class="breadcrumb-mini">RHU San Isidro &gt; Patient Inquiries, FAQs &amp; Clinic Info</div>
                        <h1 class="page-title">Patient Inquiries, FAQs &amp; Clinic Info</h1>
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

            <!-- Top Inbox Card -->
            <section class="panel-card mb-3" aria-label="Patient Inquiries and Messages Inbox">
                <div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-1">
                    <div>
                        <div class="section-eyebrow">Frontend "Contact Us" Submissions</div>
                        <h2 class="card-heading">Patient Inquiries &amp; Messages Inbox</h2>
                    </div>
                    <select id="inboxFilterSelect" class="filter-dropdown-sm" aria-label="Filter Messages">
                        <option value="all" selected>All Messages</option>
                        <option value="unread">Unread</option>
                        <option value="replied">Replied</option>
                    </select>
                </div>

                <div id="inquiriesList">
                    <?php foreach ($inquiries as $inq): ?>
                        <?php $isReplied = ($inq['status_type'] === 'replied'); ?>
                        <div class="inquiry-row" data-msg-status="<?php echo htmlspecialchars($inq['status_type']); ?>" data-db-id="<?php echo (int)$inq['_db_id']; ?>">
                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="<?php echo $isReplied ? 'badge-replied' : 'badge-unread'; ?>">
                                        <?php echo htmlspecialchars($inq['status']); ?>
                                    </span>
                                    <span class="inquiry-subject"><?php echo htmlspecialchars($inq['subject']); ?></span>
                                    <span class="inquiry-time">&bull; <?php echo htmlspecialchars($inq['time_ago']); ?></span>
                                </div>
                                <div class="inquiry-quote"><?php echo htmlspecialchars($inq['message']); ?></div>
                                <div class="inquiry-sender">From: <?php echo htmlspecialchars($inq['sender']); ?></div>

                                <?php if (!empty($inq['reply'])): ?>
                                    <div class="admin-reply-box">
                                        <?php echo htmlspecialchars($inq['reply']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <button type="button" class="<?php echo $isReplied ? 'btn-reply-outline' : 'btn-reply-maroon'; ?>">
                                <i class="bi bi-reply-fill"></i>
                                <span><?php echo htmlspecialchars($inq['action_label']); ?></span>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Bottom Row: Frequently Asked Questions (FAQ) + RHU San Isidro Clinic Details -->
            <section class="row g-3">
                <div class="col-lg-7">
                    <div class="panel-card h-100">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                            <div>
                                <h2 class="card-heading">Frequently Asked Questions (FAQ)</h2>
                                <p class="card-subtitle">Manage accordion items shown on the Contact Us page</p>
                            </div>
                            <button type="button" class="btn-reply-maroon" id="addFaqBtn">
                                + Add FAQ
                            </button>
                        </div>

                        <?php foreach ($faqs as $faq): ?>
                            <div class="faq-item-card" data-db-id="<?php echo (int)$faq['id']; ?>">
                                <div>
                                    <div class="faq-question"><?php echo htmlspecialchars($faq['question']); ?></div>
                                    <div class="faq-answer"><?php echo htmlspecialchars($faq['answer']); ?></div>
                                </div>
                                <a href="#edit-faq" class="faq-edit-icon" aria-label="Edit FAQ"><i class="bi bi-pencil-square"></i></a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="panel-card h-100">
                        <div class="mb-3">
                            <h2 class="card-heading">RHU San Isidro Clinic Details</h2>
                            <p class="card-subtitle">Displayed in Contact Us page &amp; website footer</p>
                        </div>

                        <form id="clinicDetailsForm">
                            <label for="clinicHotline" class="clinic-field-label">Hotline &amp; Emergency Phone</label>
                            <input type="text" id="clinicHotline" class="clinic-input" value="<?php echo htmlspecialchars($clinicDetails['hotline']); ?>">

                            <label for="clinicEmail" class="clinic-field-label">Official Email Address</label>
                            <input type="text" id="clinicEmail" class="clinic-input" value="<?php echo htmlspecialchars($clinicDetails['email']); ?>">

                            <label for="clinicAddress" class="clinic-field-label">Clinic Address</label>
                            <input type="text" id="clinicAddress" class="clinic-input" value="<?php echo htmlspecialchars($clinicDetails['address']); ?>">

                            <label for="clinicHours" class="clinic-field-label">Operating Hours</label>
                            <input type="text" id="clinicHours" class="clinic-input" value="<?php echo htmlspecialchars($clinicDetails['hours']); ?>">

                            <button type="submit" class="btn-save-clinic">Save &amp; Sync Clinic Information</button>
                        </form>
                    </div>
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
            const inboxFilterSelect = document.getElementById('inboxFilterSelect');
            const inquiryRows = document.querySelectorAll('.inquiry-row');
            const clinicDetailsForm = document.getElementById('clinicDetailsForm');

            if (sidebarToggle && sidebarMenu) {
                sidebarToggle.addEventListener('click', function () {
                    sidebarMenu.classList.toggle('show');
                });
            }

            if (inboxFilterSelect) {
                inboxFilterSelect.addEventListener('change', function () {
                    const filter = inboxFilterSelect.value;
                    inquiryRows.forEach(function (row) {
                        const status = row.getAttribute('data-msg-status');
                        row.style.display = (filter === 'all' || status === filter) ? '' : 'none';
                    });
                });
            }

            if (clinicDetailsForm) {
                clinicDetailsForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                });
            }
        })();
    </script>
</body>
</html>


