<?php
// =========================================================================
// RHU SAN ISIDRO â€” REPORTS & PRINT (MATERNAL CARE SUMMARY)
// =========================================================================

// RHU San Isidro - Reports & Print (Maternal Care Summary)
require_once __DIR__ . '/../includes/db.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$db = db_connect();
log_activity('admin_page_view', 'Administrator viewed Reports & Print');

// Dynamic Form / Filter Handling
$reportType   = $_GET['report_type']   ?? 'comprehensive';
$preparedBy   = $_GET['prepared_by']   ?? 'Nurse Maria Clara Santos, RN';

$monthLabel = 'This Month â€” ' . date('F Y');
$reportPeriod = $_GET['report_period'] ?? $monthLabel;

$hasSubmitted = isset($_GET['submitted']);
$incKpi        = $hasSubmitted ? isset($_GET['inc_kpi'])        : in_array($reportType, ['comprehensive', 'immunization'], true);
$incServices   = $hasSubmitted ? isset($_GET['inc_services'])   : in_array($reportType, ['comprehensive', 'immunization'], true);
$incBookings   = $hasSubmitted ? isset($_GET['inc_bookings'])   : in_array($reportType, ['comprehensive', 'bookings'], true);
$incRegistry   = $hasSubmitted ? isset($_GET['inc_registry'])   : in_array($reportType, ['comprehensive', 'registry'], true);
$incSlots      = $hasSubmitted ? isset($_GET['inc_slots'])      : in_array($reportType, ['comprehensive', 'bookings'], true);

$referenceNo = 'RHU-SI-' . date('Ymd-His');
$dateGenerated = date('F j, Y');

$todayLabel = 'Today â€” ' . date('F j, Y');
$weekStartLabel = 'This Week â€” ' . date('M j', strtotime('monday this week')) . ' â€“ ' . date('M j, Y', strtotime('sunday this week'));
$monthLabel = 'This Month â€” ' . date('F Y');
if (str_starts_with($reportPeriod, 'Today â€”')) {
    $periodStart = $periodEnd = date('Y-m-d');
} elseif (str_starts_with($reportPeriod, 'This Week â€”')) {
    $periodStart = date('Y-m-d', strtotime('monday this week'));
    $periodEnd = date('Y-m-d', strtotime('sunday this week'));
} else {
    $periodStart = date('Y-m-01');
    $periodEnd = date('Y-m-t');
}

$totalBookings = (int)$db->query("SELECT COUNT(*) total FROM appointments WHERE appointment_date BETWEEN '{$periodStart}' AND '{$periodEnd}'")->fetch_assoc()['total'];
$confirmedCompleted = (int)$db->query("SELECT COUNT(*) total FROM appointments WHERE appointment_date BETWEEN '{$periodStart}' AND '{$periodEnd}' AND status IN ('Confirmed','Completed')")->fetch_assoc()['total'];
$totalPatients = (int)$db->query("SELECT COUNT(*) total FROM patients")->fetch_assoc()['total'];
$highRiskPatients = (int)$db->query("SELECT COUNT(*) total FROM patients WHERE LOWER(risk_status) LIKE '%high%'")->fetch_assoc()['total'];
$totalImmunizations = (int)$db->query("SELECT COUNT(*) total FROM health_immunizations WHERE is_active=1")->fetch_assoc()['total'];

$kpis = [
    ['label' => 'TOTAL BOOKINGS', 'value' => (string)$totalBookings, 'sub' => 'Logged appointments', 'color' => '#0F172A'],
    ['label' => 'CONFIRMED / COMPLETED', 'value' => (string)$confirmedCompleted, 'sub' => 'Verified clinic visits', 'color' => '#047857'],
    ['label' => 'REGISTERED MOTHERS', 'value' => (string)$totalPatients, 'sub' => 'Active maternal accounts', 'color' => '#9B4D5B'],
    ['label' => 'HIGH-RISK MONITORED', 'value' => (string)$highRiskPatients, 'sub' => 'Priority maternal care', 'color' => '#B45309'],
    ['label' => 'IMMUNIZATION TYPES', 'value' => (string)$totalImmunizations, 'sub' => 'Active immunization records', 'color' => '#4338CA'],
];

$serviceCategories = [];
$serviceResult = $db->query("SELECT appointment_type name, COUNT(*) patients FROM appointments WHERE appointment_type<>'' AND appointment_date BETWEEN '{$periodStart}' AND '{$periodEnd}' GROUP BY appointment_type ORDER BY patients DESC");
if ($serviceResult) {
    while ($row = $serviceResult->fetch_assoc()) {
        $share = $totalBookings > 0 ? (100 * (int)$row['patients'] / $totalBookings) : 0;
        $serviceCategories[] = ['name' => $row['name'], 'patients' => (int)$row['patients'], 'share' => number_format($share, 1) . '%'];
    }
}

$requiredVaccines = [];
$vaccineResult = $db->query("SELECT vaccine,recommended_week,purpose FROM health_immunizations WHERE is_active=1 ORDER BY id");
if ($vaccineResult) {
    while ($row = $vaccineResult->fetch_assoc()) {
        $requiredVaccines[] = ['vaccine' => $row['vaccine'], 'schedule' => $row['recommended_week'], 'purpose' => $row['purpose']];
    }
}

$bookingsLog = [];
$appointmentResult = $db->query("SELECT id,first_name,last_name,phone,appointment_type,appointment_date,time_slot,status FROM appointments WHERE appointment_date BETWEEN '{$periodStart}' AND '{$periodEnd}' ORDER BY appointment_date DESC,id DESC LIMIT 200");
if ($appointmentResult) {
    while ($row = $appointmentResult->fetch_assoc()) {
        $bookingsLog[] = [
            'id' => 'BK-' . date('Y', strtotime($row['appointment_date'])) . '-' . str_pad((string)$row['id'], 3, '0', STR_PAD_LEFT),
            'patient' => trim($row['first_name'] . ' ' . $row['last_name']),
            'phone' => $row['phone'] ?: 'â€”',
            'service' => $row['appointment_type'],
            'date' => date('M j, Y', strtotime($row['appointment_date'])),
            'shift' => $row['time_slot'],
            'nurse' => 'RHU Assigned Provider',
            'status' => $row['status'],
        ];
    }
}

$registeredMothers = [];
$patientResult = $db->query("SELECT id,patient_code,first_name,last_name,phone,address,gestational_weeks,risk_status FROM patients ORDER BY id DESC");
if ($patientResult) {
    while ($row = $patientResult->fetch_assoc()) {
        $weeks = (int)$row['gestational_weeks'];
        $trimester = $weeks >= 28 ? '3rd Trimester' : ($weeks >= 14 ? '2nd Trimester' : '1st Trimester');
        $ageText = $weeks > 0 ? $weeks . ' Weeks (' . $trimester . ')' : 'Gestational age not recorded';
        $riskStatus = trim((string)$row['risk_status']);
        $registeredMothers[] = [
            'id' => $row['patient_code'] ?: 'PT-' . str_pad((string)$row['id'], 7, '0', STR_PAD_LEFT),
            'name' => trim($row['first_name'] . ' ' . $row['last_name']),
            'phone' => $row['phone'] ?: 'â€”',
            'barangay' => $row['address'] ?: 'Address not recorded',
            'age' => $ageText,
            'provider' => 'RHU Maternal Care Provider',
            'status' => (stripos($riskStatus, 'high') !== false) ? 'High-Risk Monitor' : 'Active',
        ];
    }
}

$currentSlot = $db->query("SELECT * FROM clinic_date_slots WHERE slot_date=CURDATE() LIMIT 1")->fetch_assoc();
$slotTotal = $currentSlot ? ((int)$currentSlot['morning_slots'] + (int)$currentSlot['afternoon_slots']) : 0;
$maxSlotResult = $db->query("SELECT COALESCE(SUM(max_capacity),0) total FROM checkup_schedules")->fetch_assoc();
$slotCapacity = $currentSlot ? ((int)$currentSlot['morning_slots'] + (int)$currentSlot['afternoon_slots']) : (int)($maxSlotResult['total'] ?? 0);
$activeNurseCount = (int)$db->query("SELECT COUNT(*) total FROM clinic_nurses WHERE is_active=1")->fetch_assoc()['total'];

// CSV Export Action
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=RHU_San_Isidro_Maternal_Report_2026-12-03.csv');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['RHU San Isidro â€” Comprehensive Monthly Maternal Report']);
    fputcsv($out, ['Reference No.', $referenceNo, 'Date Generated', $dateGenerated, 'Prepared By', $preparedBy]);
    fputcsv($out, []);
    fputcsv($out, ['Booking ID', 'Patient Name', 'Phone', 'Service / Appointment Type', 'Date', 'Shift', 'Attending Nurse / Midwife', 'Status']);
    foreach ($bookingsLog as $row) {
        fputcsv($out, [$row['id'], $row['patient'], $row['phone'], $row['service'], $row['date'], $row['shift'], $row['nurse'], $row['status']]);
    }
    fputcsv($out, []);
    fputcsv($out, ['Patient ID', 'Expectant Mother', 'Phone', 'Barangay Address', 'Gestational Age', 'Assigned Care Provider', 'Care Status']);
    foreach ($registeredMothers as $m) {
        fputcsv($out, [$m['id'], $m['name'], $m['phone'], $m['barangay'], $m['age'], $m['provider'], $m['status']]);
    }
    fclose($out);
    exit;
}

function getBookingStatusBadgeClass(string $status): string {
    return match ($status) {
        'Confirmed' => 'badge-status-confirmed',
        'Completed' => 'badge-status-completed',
        default     => 'badge-status-pending',
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>RHU San Isidro — Reports &amp; Print</title>
  <!-- Bootstrap 5.3.3 CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Inter Google Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <!-- Font Awesome 6.5.1 Icons CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <style>
    :root {
      --rose-primary: #9B4D5B;
      --rose-hover: #843E4B;
      --rose-soft: #F7ECEE;
      --rose-border: #EAD5D9;
      --blush-bg: #FBF8F8;
      --text-dark: #0F172A;
      --text-muted: #64748B;
      --border-light: #E2E8F0;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--blush-bg);
      color: var(--text-dark);
      margin: 0;
      padding: 0;
      -webkit-font-smoothing: antialiased;
    }

    /* Layout Wrapper */
    .app-shell {
      display: flex;
      min-height: 100vh;
    }

    /* Left Sidebar (Fixed 256px on desktop) */
    .sidebar {
      width: 256px;
      background-color: #FFFFFF;
      border-right: 1px solid var(--rose-border);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      flex-shrink: 0;
      position: sticky;
      top: 0;
      height: 100vh;
      z-index: 1030;
    }

    .sidebar-brand {
      background-color: var(--rose-primary);
      color: #FFFFFF;
      padding: 18px 20px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .brand-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background-color: #FFFFFF;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      flex-shrink: 0;
    }

    .brand-avatar img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }

    .sidebar-sync-bar {
      background-color: #F9EFF1;
      border-bottom: 1px solid var(--rose-border);
      padding: 9px 16px;
      font-size: 11px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .sync-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background-color: #10B981;
      display: inline-block;
      margin-right: 6px;
    }

    .nav-section-label {
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: #94A3B8;
      padding: 14px 12px 6px;
    }

    .sidebar-nav-link {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 12px;
      border-radius: 8px;
      font-size: 13.5px;
      font-weight: 500;
      color: #475569;
      text-decoration: none;
      margin-bottom: 4px;
      transition: all 0.15s ease;
    }

    .sidebar-nav-link:hover {
      background-color: var(--rose-soft);
      color: var(--rose-primary);
    }

    .sidebar-nav-link.active {
      background-color: var(--rose-primary);
      color: #FFFFFF;
      font-weight: 600;
      box-shadow: 0 1px 2px rgba(155, 77, 91, 0.25);
    }

    .sidebar-nav-link.active .nav-pill {
      background-color: rgba(255, 255, 255, 0.2);
      color: #FFFFFF;
    }

    .nav-pill {
      font-size: 10px;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 999px;
    }

    /* Main Content Area */
    .main-area {
      flex: 1;
      min-width: 0;
      display: flex;
      flex-direction: column;
    }

    /* Sticky Top Header Bar */
    .topbar {
      background-color: #FFFFFF;
      border-bottom: 1px solid var(--rose-border);
      padding: 14px 32px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      position: sticky;
      top: 0;
      z-index: 1020;
    }

    .breadcrumb-mini {
      font-size: 11.5px;
      color: var(--text-muted);
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .page-heading {
      font-size: 19px;
      font-weight: 700;
      color: var(--text-dark);
      margin: 2px 0 0;
    }

    /* Top Header Action Buttons */
    .btn-top-outline {
      background-color: #FFFFFF;
      border: 1px solid #CBD5E1;
      color: #334155;
      font-size: 12px;
      font-weight: 600;
      padding: 7px 13px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      text-decoration: none;
      transition: background 0.15s;
    }

    .btn-top-outline:hover {
      background-color: #F8FAFC;
      color: #0F172A;
    }

    .btn-top-soft {
      background-color: var(--rose-soft);
      border: 1px solid var(--rose-border);
      color: var(--rose-primary);
      font-size: 12px;
      font-weight: 600;
      padding: 7px 13px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      text-decoration: none;
    }

    .btn-top-soft:hover {
      background-color: #F1DDE1;
      color: var(--rose-primary);
    }

    .btn-top-primary {
      background-color: var(--rose-primary);
      border: 1px solid var(--rose-primary);
      color: #FFFFFF;
      font-size: 12px;
      font-weight: 600;
      padding: 7px 14px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      text-decoration: none;
    }

    .btn-top-primary:hover {
      background-color: var(--rose-hover);
      color: #FFFFFF;
    }

    /* Centered Report Workspace Container */
    .report-workspace {
      max-width: 980px;
      width: 100%;
      margin: 28px auto 48px;
      padding: 0 20px;
    }

    /* Config Card (Top Box) */
    .config-card {
      background-color: #FFFFFF;
      border: 1px solid var(--rose-border);
      border-radius: 12px;
      padding: 20px 24px;
      margin-bottom: 24px;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }

    .config-kicker {
      font-size: 10.5px;
      font-weight: 700;
      letter-spacing: 0.05em;
      text-transform: uppercase;
      color: var(--rose-primary);
    }

    .config-title {
      font-size: 15.5px;
      font-weight: 700;
      color: var(--text-dark);
      margin: 2px 0;
    }

    .config-subtitle {
      font-size: 12px;
      color: var(--text-muted);
      margin: 0;
    }

    .config-label {
      font-size: 11.5px;
      font-weight: 600;
      color: #334155;
      margin-bottom: 5px;
      display: block;
    }

    .config-input {
      background-color: var(--blush-bg);
      border: 1px solid #E2E8F0;
      border-radius: 8px;
      font-size: 12.5px;
      font-weight: 500;
      color: #1E293B;
      padding: 8px 12px;
    }

    .config-input:focus {
      background-color: #FFFFFF;
      border-color: var(--rose-primary);
      box-shadow: 0 0 0 3px rgba(155, 77, 91, 0.12);
    }

    .form-check-input:checked {
      background-color: var(--rose-primary);
      border-color: var(--rose-primary);
    }

    /* Printable Official Sheet Card (Bottom Document Box) */
    .report-sheet {
      background-color: #FFFFFF;
      border: 1px solid var(--rose-border);
      border-radius: 12px;
      padding: 36px 40px;
      box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }

    .sheet-header {
      border-bottom: 2px solid var(--rose-primary);
      padding-bottom: 20px;
      margin-bottom: 22px;
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 20px;
    }

    .sheet-seal {
      width: 54px;
      height: 54px;
      border-radius: 50%;
      background-color: #FFFFFF;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      flex-shrink: 0;
    }

    .sheet-seal img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }

    .sheet-pill {
      display: inline-block;
      background-color: var(--rose-soft);
      color: var(--rose-primary);
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      padding: 3px 9px;
      border-radius: 4px;
      margin-bottom: 6px;
    }

    .section-heading {
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--rose-primary);
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 12px;
    }

    .section-bar {
      width: 5px;
      height: 15px;
      background-color: var(--rose-primary);
      border-radius: 2px;
      display: inline-block;
    }

    /* Executive Summary KPI Boxes */
    .kpi-box {
      border: 1px solid #E2E8F0;
      background-color: #FDFBFB;
      border-radius: 8px;
      padding: 12px 14px;
      height: 100%;
    }

    .kpi-box-label {
      font-size: 9.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: #64748B;
      display: block;
    }

    .kpi-box-value {
      font-size: 21px;
      font-weight: 700;
      line-height: 1.25;
      margin: 4px 0 2px;
      display: block;
    }

    .kpi-box-sub {
      font-size: 10.5px;
      color: #64748B;
      display: block;
    }

    /* Official Report Tables */
    .report-table-wrap {
      border: 1px solid #E2E8F0;
      border-radius: 8px;
      overflow: hidden;
    }

    .report-table {
      width: 100%;
      margin-bottom: 0;
      font-size: 12px;
      border-collapse: collapse;
    }

    .report-table thead th {
      background-color: var(--rose-soft);
      color: #334155;
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      padding: 9px 12px;
      border-bottom: 1px solid var(--rose-border);
      white-space: nowrap;
    }

    .report-table tbody td {
      padding: 9px 12px;
      border-bottom: 1px solid #F1F5F9;
      vertical-align: middle;
      color: #1E293B;
    }

    .report-table tbody tr:last-child td {
      border-bottom: none;
    }

    .report-table tbody tr.total-row td {
      background-color: #F8FAFC;
      font-weight: 700;
      color: #0F172A;
    }

    /* Status Pill Badges */
    .badge-status-pending {
      background-color: #FEF3C7;
      color: #92400E;
      border: 1px solid #FDE68A;
      font-size: 10px;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 999px;
      display: inline-block;
    }

    .badge-status-confirmed {
      background-color: #ECFDF5;
      color: #047857;
      border: 1px solid #A7F3D0;
      font-size: 10px;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 999px;
      display: inline-block;
    }

    .badge-status-completed {
      background-color: #F0F9FF;
      color: #0369A1;
      border: 1px solid #BAE6FD;
      font-size: 10px;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 999px;
      display: inline-block;
    }

    .badge-care-active {
      background-color: #D1FAE5;
      color: #065F46;
      font-size: 10px;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 999px;
      display: inline-block;
    }

    .badge-care-highrisk {
      background-color: #FEF3C7;
      color: #92400E;
      font-size: 10px;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 999px;
      display: inline-block;
    }

    /* Slot Summary Mini Cards */
    .slot-summary-box {
      border: 1px solid #E2E8F0;
      background-color: #F8FAFC;
      border-radius: 8px;
      padding: 12px 14px;
      height: 100%;
    }

    /* Signatory Footer */
    .signatory-line {
      border-bottom: 1px solid #1E293B;
      width: 250px;
      padding-bottom: 4px;
      font-size: 12.5px;
      font-weight: 700;
      color: #0F172A;
    }

    /* Mobile & Tablet Responsive Adjustments */
    @media (max-width: 991.98px) {
      .sidebar {
        position: fixed;
        left: -260px;
        transition: left 0.25s ease;
      }
      .sidebar.open {
        left: 0;
      }
      .topbar {
        padding: 12px 16px;
        flex-wrap: wrap;
      }
      .report-sheet {
        padding: 22px 18px;
      }
      .sheet-header {
        flex-direction: column;
      }
    }

    /* Print Media Styles */
    @media print {
      @page {
        size: A4 portrait;
        margin: 12mm 14mm;
      }
      body {
        background-color: #FFFFFF !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
      }
      .sidebar,
      .topbar,
      .config-card,
      .no-print {
        display: none !important;
      }
      .report-workspace {
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
      }
      .report-sheet {
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
      }
      .print-avoid-break {
        break-inside: avoid;
        page-break-inside: avoid;
      }
    }
  </style>
</head>
<body>

<div class="app-shell">

  <!-- =================================================================== -->
  <!-- LEFT SIDEBAR NAVIGATION                                             -->
  <!-- =================================================================== -->
  <aside id="adminSidebar" class="sidebar">
    <div>
      <!-- Rose Brand Block -->
      <div class="sidebar-brand">
        <div class="brand-avatar">
          <img src="../assets/icons/logo (2).png" alt="RHU San Isidro Logo" />
        </div>
        <div>
          <div class="fw-bold" style="font-size: 14px; line-height: 1.2;">RHU San Isidro</div>
          <div style="font-size: 11px; opacity: 0.88;">Admin Monitoring Portal</div>
        </div>
      </div>

      <!-- Frontend Live Sync Status Bar -->
      <div class="sidebar-sync-bar">
        <span class="fw-semibold" style="color: var(--rose-primary);">
          <span class="sync-dot"></span>Frontend Live Sync
        </span>
        <span class="text-muted" id="reportSyncTime"><?= htmlspecialchars(date('h:i A')) ?></span>
      </div>

      <!-- Navigation Links -->
      <nav class="p-3">
        <div class="nav-section-label">Activity &amp; Operations</div>

        <a href="Actvity_Overview.php" class="sidebar-nav-link">
          <span class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-chart-line" style="width: 16px; text-align: center;"></i>
            <span>Activity Overview</span>
          </span>
          <span class="nav-pill" style="background-color: #F1F5F9; color: #64748B;">Live</span>
        </a>

        <a href="bookings_slot_management.php.php" class="sidebar-nav-link">
          <span class="d-flex align-items-center gap-2">
            <i class="fa-regular fa-calendar-check" style="width: 16px; text-align: center;"></i>
            <span>Manage Bookings</span>
          </span>
          <span class="nav-pill" style="background-color: #FEF3C7; color: #92400E;"><?= $kpis[0]['value'] ?></span>
        </a>

        <a href="registered_expectant_mothers.php" class="sidebar-nav-link">
          <span class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-users" style="width: 16px; text-align: center;"></i>
            <span>Registered Patients</span>
          </span>
          <span class="text-muted fw-semibold" style="font-size: 11px;"><?= (int)$totalPatients ?></span>
        </a>

        <a href="report.php" class="sidebar-nav-link active">
          <span class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-file-lines" style="width: 16px; text-align: center;"></i>
            <span>Reports &amp; Print</span>
          </span>
          <span class="nav-pill">PDF/Print</span>
        </a>
        <a href="backup_restore.php" class="sidebar-nav-link"><span class="d-flex align-items-center gap-2"><i class="fa-solid fa-database" style="width: 16px; text-align: center;"></i><span>Backup &amp; Restore</span></span></a>

        <div class="nav-section-label mt-2">Frontend Content CMS</div>

        <a href="health_vaccines_cms.php" class="sidebar-nav-link">
          <span class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-book-medical" style="width: 16px; text-align: center;"></i>
            <span>Health &amp; Vaccines</span>
          </span>
        </a>

        <a href="patient_inquiries_faqs_clinic_info.php" class="sidebar-nav-link">
          <span class="d-flex align-items-center gap-2">
            <i class="fa-regular fa-envelope" style="width: 16px; text-align: center;"></i>
            <span>Inquiries, FAQs &amp; Info</span>
          </span>
        </a>
      </nav>
    </div>

    <!-- Bottom Admin Profile Card -->
    <div class="p-3 border-top" style="border-color: var(--rose-border) !important; background-color: var(--blush-bg);">
      <div class="d-flex align-items-center gap-2 p-2 bg-white rounded-3 border" style="border-color: var(--rose-border) !important;">
        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
             style="width: 34px; height: 34px; background-color: var(--rose-soft); color: var(--rose-primary); font-size: 12px;">
          <?= htmlspecialchars(strtoupper(substr((string)($_SESSION['admin_name'] ?? 'Admin'), 0, 2))) ?>
        </div>
        <div class="overflow-hidden">
          <div class="fw-semibold text-truncate" style="font-size: 12px;">
            <?= htmlspecialchars((string)($_SESSION['admin_name'] ?? 'System Administrator')) ?>
          </div>
          <div class="text-muted text-truncate" style="font-size: 10.5px;">Maternal Care Admin</div>
        </div>
      </div>
    </div>
  </aside>

  <!-- =================================================================== -->
  <!-- MAIN WORKSPACE                                                      -->
  <!-- =================================================================== -->
  <div class="main-area">

    <!-- Top Navigation Header -->
    <header class="topbar">
      <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none" onclick="document.getElementById('adminSidebar').classList.toggle('open')">
          <i class="fa-solid fa-bars"></i>
        </button>
        <div>
          <div class="breadcrumb-mini">
            <span>RHU San Isidro</span>
            <i class="fa-solid fa-chevron-right" style="font-size: 9px;"></i>
            <span class="fw-semibold" style="color: var(--rose-primary);">Reports &amp; Print â€” Maternal Care Summary</span>
          </div>
          <h1 class="page-heading">Reports &amp; Print â€” Maternal Care Summary</h1>
        </div>
      </div>

      <div class="d-flex flex-wrap align-items-center gap-2">
        <button type="button" onclick="window.print()" class="btn-top-outline">
          <i class="fa-solid fa-print" style="color: var(--rose-primary);"></i>
          <span>Print Report</span>
        </button>
        <a href="?export=csv" class="btn-top-soft">
          <i class="fa-solid fa-file-csv"></i>
          <span>Export CSV</span>
        </a>
        <button type="button" onclick="openStandalonePrint()" class="btn-top-outline">
          <i class="fa-solid fa-up-right-from-square" style="color: var(--rose-primary);"></i>
          <span>Standalone Print Window</span>
        </button>
        <button type="button" onclick="window.print()" class="btn-top-primary">
          <i class="fa-solid fa-print"></i>
          <span>Print Report</span>
        </button>
      </div>
    </header>

    <!-- Centered Reports Container -->
    <main class="report-workspace">

      <!-- =============================================================== -->
      <!-- TOP REPORT CONFIGURATION & ACTION CARD                          -->
      <!-- =============================================================== -->
      <section class="config-card no-print">
        <form method="GET" action="report.php" id="reportConfigForm">
          <input type="hidden" name="submitted" value="1" />

          <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 pb-3 mb-3 border-bottom">
            <div>
              <div class="config-kicker">Official Maternal &amp; Clinic Reporting Module</div>
              <h2 class="config-title">Generate &amp; Print RHU San Isidro Activity Report</h2>
              <p class="config-subtitle">Configure report scope below, preview the official formatted sheet, or export records to CSV.</p>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
              <a href="report.php?export=csv" class="btn-top-soft">
                <i class="fa-solid fa-file-csv"></i>
                <span>Export CSV</span>
              </a>
              <button type="button" onclick="openStandalonePrint()" class="btn-top-outline">
                <i class="fa-solid fa-up-right-from-square" style="color: var(--rose-primary);"></i>
                <span>Standalone Print Window</span>
              </button>
              <button type="button" onclick="window.print()" class="btn-top-primary">
                <i class="fa-solid fa-print"></i>
                <span>Print Report</span>
              </button>
            </div>
          </div>

          <!-- 3-Column Filter Row -->
          <div class="row g-3 mb-3">
            <div class="col-12 col-md-4">
              <label for="reportType" class="config-label">Report Type</label>
              <select id="reportType" name="report_type" class="form-select config-input" onchange="this.form.submit()">
                <option value="comprehensive" <?= $reportType === 'comprehensive' ? 'selected' : '' ?>>Comprehensive Monthly Maternal Report</option>
                <option value="bookings"      <?= $reportType === 'bookings'      ? 'selected' : '' ?>>Daily Clinic Bookings &amp; Slot Log</option>
                <option value="registry"      <?= $reportType === 'registry'      ? 'selected' : '' ?>>Registered Expectant Mothers Masterlist</option>
                <option value="immunization"  <?= $reportType === 'immunization'  ? 'selected' : '' ?>>Prenatal Immunization &amp; Health Services Summary</option>
              </select>
            </div>

            <div class="col-12 col-md-4">
              <label for="reportPeriod" class="config-label">Report Period</label>
              <select id="reportPeriod" name="report_period" class="form-select config-input" onchange="this.form.submit()">
                <option value="<?= htmlspecialchars($todayLabel) ?>" <?= str_starts_with($reportPeriod, 'Today â€”') ? 'selected' : '' ?>><?= htmlspecialchars($todayLabel) ?></option>
                <option value="<?= htmlspecialchars($weekStartLabel) ?>" <?= str_starts_with($reportPeriod, 'This Week â€”') ? 'selected' : '' ?>><?= htmlspecialchars($weekStartLabel) ?></option>
                <option value="<?= htmlspecialchars($monthLabel) ?>" <?= str_starts_with($reportPeriod, 'This Month â€”') ? 'selected' : '' ?>><?= htmlspecialchars($monthLabel) ?></option>
              </select>
            </div>

            <div class="col-12 col-md-4">
              <label for="preparedBy" class="config-label">Prepared By / Signatory</label>
              <input type="text" id="preparedBy" name="prepared_by" class="form-control config-input"
                     value="<?= htmlspecialchars($preparedBy) ?>" onchange="this.form.submit()" />
            </div>
          </div>

          <!-- Section Visibility Checkboxes -->
          <div class="pt-3 border-top d-flex flex-wrap align-items-center gap-4" style="font-size: 12px;">
            <span class="fw-semibold text-secondary">Include Sections:</span>

            <div class="form-check m-0">
              <input class="form-check-input" type="checkbox" name="inc_kpi" id="incKpi" <?= $incKpi ? 'checked' : '' ?> onchange="this.form.submit()">
              <label class="form-check-label" for="incKpi">Executive KPI Summary</label>
            </div>

            <div class="form-check m-0">
              <input class="form-check-input" type="checkbox" name="inc_services" id="incServices" <?= $incServices ? 'checked' : '' ?> onchange="this.form.submit()">
              <label class="form-check-label" for="incServices">Service &amp; Immunization Breakdown</label>
            </div>

            <div class="form-check m-0">
              <input class="form-check-input" type="checkbox" name="inc_bookings" id="incBookings" <?= $incBookings ? 'checked' : '' ?> onchange="this.form.submit()">
              <label class="form-check-label" for="incBookings">Appointment Bookings Table</label>
            </div>

            <div class="form-check m-0">
              <input class="form-check-input" type="checkbox" name="inc_registry" id="incRegistry" <?= $incRegistry ? 'checked' : '' ?> onchange="this.form.submit()">
              <label class="form-check-label" for="incRegistry">Registered Mothers Registry</label>
            </div>

            <div class="form-check m-0">
              <input class="form-check-input" type="checkbox" name="inc_slots" id="incSlots" <?= $incSlots ? 'checked' : '' ?> onchange="this.form.submit()">
              <label class="form-check-label" for="incSlots">Clinic Slot Utilization</label>
            </div>
          </div>
        </form>
      </section>

      <!-- =============================================================== -->
      <!-- OFFICIAL PRINTABLE REPORT SHEET                                 -->
      <!-- =============================================================== -->
      <article id="printableReportSheet" class="report-sheet">

        <!-- Official Republic / Municipal Health Header -->
        <div class="sheet-header print-avoid-break">
          <div class="d-flex align-items-start gap-3">
            <div class="sheet-seal">
              <img src="../assets/icons/logo (2).png" alt="RHU San Isidro Logo" />
            </div>
            <div>
              <div style="font-size: 10.5px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #64748B;">
                Republic of the Philippines
              </div>
              <div style="font-size: 12px; font-weight: 600; color: #334155;">
                Province of Surigao del Norte &bull; Municipality of San Isidro
              </div>
              <div style="font-size: 17px; font-weight: 700; color: var(--rose-primary); line-height: 1.25; margin-top: 2px;">
                Rural Health Unit (RHU San Isidro)
              </div>
              <div style="font-size: 11.5px; color: #475569; margin-top: 2px;">
                Maternal &amp; Prenatal Care Unit &bull; Poblacion, San Isidro, Siargao Island
              </div>
            </div>
          </div>

          <div class="text-md-end" style="font-size: 11.5px; line-height: 1.65;">
            <span class="sheet-pill">Official Clinic Report</span>
            <div class="text-secondary"><strong class="text-dark">Reference No.:</strong> <?= htmlspecialchars($referenceNo) ?></div>
            <div class="text-secondary"><strong class="text-dark">Date Generated:</strong> <?= htmlspecialchars($dateGenerated) ?></div>
            <div class="text-secondary"><strong class="text-dark">Period Covered:</strong> <?= htmlspecialchars($reportPeriod) ?></div>
          </div>
        </div>

        <!-- Centered Report Document Title -->
        <div class="text-center mb-4 print-avoid-break">
          <h2 style="font-size: 16.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.03em; margin: 0;">
            Comprehensive Monthly Maternal Report
          </h2>
          <p style="font-size: 11.5px; color: #64748B; margin: 4px 0 0;">
            Consolidated Prenatal Consultations, Immunization Schedule Coverage, and Registered Expectant Mothers Registry
          </p>
        </div>

        <!-- SECTION 1: EXECUTIVE SUMMARY INDICATORS -->
        <?php if ($incKpi): ?>
        <section class="mb-4 print-avoid-break">
          <h3 class="section-heading">
            <span class="section-bar"></span>
            <span>1. Executive Summary Indicators</span>
          </h3>

          <div class="row row-cols-2 row-cols-md-5 g-2">
            <?php foreach ($kpis as $kpi): ?>
            <div class="col">
              <div class="kpi-box">
                <span class="kpi-box-label"><?= htmlspecialchars($kpi['label']) ?></span>
                <span class="kpi-box-value" style="color: <?= $kpi['color'] ?>;"><?= htmlspecialchars($kpi['value']) ?></span>
                <span class="kpi-box-sub"><?= htmlspecialchars($kpi['sub']) ?></span>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </section>
        <?php endif; ?>

        <!-- SECTION 2: PRENATAL SERVICE DISTRIBUTION & REQUIRED IMMUNIZATION COVERAGE -->
        <?php if ($incServices): ?>
        <section class="mb-4 print-avoid-break">
          <h3 class="section-heading">
            <span class="section-bar"></span>
            <span>2. Prenatal Service Distribution &amp; Required Immunization Coverage</span>
          </h3>

          <div class="row g-3">
            <!-- Left Table: Maternal Service Category -->
            <div class="col-12 col-lg-6">
              <div class="report-table-wrap h-100">
                <table class="report-table">
                  <thead>
                    <tr>
                      <th>Maternal Service Category</th>
                      <th class="text-end">Patients</th>
                      <th class="text-end">Share</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($serviceCategories as $srv): ?>
                    <tr>
                      <td class="fw-medium"><?= htmlspecialchars($srv['name']) ?></td>
                      <td class="text-end fw-semibold"><?= $srv['patients'] ?></td>
                      <td class="text-end fw-bold" style="color: var(--rose-primary);"><?= htmlspecialchars($srv['share']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="total-row">
                      <td>Total Monthly Maternal Encounters</td>
                      <td class="text-end"><?= (int)$totalBookings ?></td>
                      <td class="text-end"><?= $totalBookings > 0 ? '100.0%' : '0.0%' ?></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Right Table: Required Vaccine Schedule -->
            <div class="col-12 col-lg-6">
              <div class="report-table-wrap h-100">
                <table class="report-table">
                  <thead>
                    <tr>
                      <th>Required Vaccine</th>
                      <th>Target Schedule</th>
                      <th>Clinical Purpose</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($requiredVaccines as $vac): ?>
                    <tr>
                      <td class="fw-semibold"><?= htmlspecialchars($vac['vaccine']) ?></td>
                      <td class="fw-medium" style="color: var(--rose-primary);"><?= htmlspecialchars($vac['schedule']) ?></td>
                      <td class="text-secondary"><?= htmlspecialchars($vac['purpose']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </section>
        <?php endif; ?>

        <!-- SECTION 3: DETAILED APPOINTMENT BOOKINGS LOG -->
        <?php if ($incBookings): ?>
        <section class="mb-4">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h3 class="section-heading mb-0">
              <span class="section-bar"></span>
              <span>3. Detailed Appointment Bookings Log</span>
            </h3>
            <span class="text-muted" style="font-size: 11px; font-weight: 500;">Showing <?= count($bookingsLog) ?> records</span>
          </div>

          <div class="report-table-wrap table-responsive">
            <table class="report-table">
              <thead>
                <tr>
                  <th>Booking ID</th>
                  <th>Patient Name</th>
                  <th>Service / Appointment Type</th>
                  <th>Date &amp; Shift</th>
                  <th>Attending Nurse / Midwife</th>
                  <th class="text-end">Status</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($bookingsLog as $b): ?>
                <tr>
                  <td class="fw-bold" style="color: var(--rose-primary); white-space: nowrap;"><?= htmlspecialchars($b['id']) ?></td>
                  <td>
                    <div class="fw-semibold text-dark"><?= htmlspecialchars($b['patient']) ?></div>
                    <div class="text-muted" style="font-size: 10.5px;"><?= htmlspecialchars($b['phone']) ?></div>
                  </td>
                  <td class="fw-medium"><?= htmlspecialchars($b['service']) ?></td>
                  <td>
                    <div class="fw-medium text-dark"><?= htmlspecialchars($b['date']) ?></div>
                    <div class="text-muted" style="font-size: 10.5px;"><?= htmlspecialchars($b['shift']) ?></div>
                  </td>
                  <td class="text-secondary"><?= htmlspecialchars($b['nurse']) ?></td>
                  <td class="text-end">
                    <span class="<?= getBookingStatusBadgeClass($b['status']) ?>"><?= htmlspecialchars($b['status']) ?></span>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </section>
        <?php endif; ?>

        <!-- SECTION 4: REGISTERED EXPECTANT MOTHERS REGISTRY SUMMARY -->
        <?php if ($incRegistry): ?>
        <section class="mb-4">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h3 class="section-heading mb-0">
              <span class="section-bar"></span>
              <span>4. Registered Expectant Mothers Registry Summary</span>
            </h3>
            <span class="text-muted" style="font-size: 11px; font-weight: 500;"><?= count($registeredMothers) ?> active accounts</span>
          </div>

          <div class="report-table-wrap table-responsive">
            <table class="report-table">
              <thead>
                <tr>
                  <th>Patient ID</th>
                  <th>Expectant Mother</th>
                  <th>Barangay Address</th>
                  <th>Gestational Age</th>
                  <th>Assigned Care Provider</th>
                  <th class="text-end">Care Status</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($registeredMothers as $m): ?>
                <tr>
                  <td class="fw-bold text-secondary" style="white-space: nowrap;"><?= htmlspecialchars($m['id']) ?></td>
                  <td>
                    <div class="fw-semibold text-dark"><?= htmlspecialchars($m['name']) ?></div>
                    <div class="text-muted" style="font-size: 10.5px;"><?= htmlspecialchars($m['phone']) ?></div>
                  </td>
                  <td class="text-secondary"><?= htmlspecialchars($m['barangay']) ?></td>
                  <td class="fw-medium" style="color: var(--rose-primary);"><?= htmlspecialchars($m['age']) ?></td>
                  <td class="text-secondary"><?= htmlspecialchars($m['provider']) ?></td>
                  <td class="text-end">
                    <span class="<?= $m['status'] === 'High-Risk Monitor' ? 'badge-care-highrisk' : 'badge-care-active' ?>">
                      <?= htmlspecialchars($m['status']) ?>
                    </span>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </section>
        <?php endif; ?>

        <!-- SECTION 5: CLINIC DAILY SLOT CAPACITY & UTILIZATION SUMMARY -->
        <?php if ($incSlots): ?>
        <section class="mb-4 print-avoid-break">
          <h3 class="section-heading">
            <span class="section-bar"></span>
            <span>5. Clinic Daily Slot Capacity &amp; Utilization Summary</span>
          </h3>

          <div class="row g-3">
            <div class="col-12 col-md-4">
              <div class="slot-summary-box">
                <div class="text-muted" style="font-size: 11px;">Standard Daily Clinic Capacity</div>
                <div class="fw-bold text-dark" style="font-size: 14px; margin: 2px 0;"><?= (int)$slotCapacity ?> Slots / Day</div>
                <div class="text-muted" style="font-size: 10.5px;">Morning &amp; Afternoon schedules</div>
              </div>
            </div>

            <div class="col-12 col-md-4">
              <div class="slot-summary-box">
                <div class="text-muted" style="font-size: 11px;">Current Open Slot Count</div>
                <div class="fw-bold" style="font-size: 14px; color: var(--rose-primary); margin: 2px 0;"><?= (int)$slotTotal ?> Open Slots Remaining</div>
                <div class="text-muted" style="font-size: 10.5px;">Live synced for <?= htmlspecialchars(date('M j, Y')) ?></div>
              </div>
            </div>

            <div class="col-12 col-md-4">
              <div class="slot-summary-box">
                <div class="text-muted" style="font-size: 11px;">Active Staff Roster</div>
                <div class="fw-bold text-dark" style="font-size: 14px; margin: 2px 0;"><?= (int)$activeNurseCount ?> Maternal Care Providers</div>
                <div class="text-muted" style="font-size: 10.5px;">RNs &amp; Registered Midwives on rotation</div>
              </div>
            </div>
          </div>
        </section>
        <?php endif; ?>

        <!-- OFFICIAL SIGNATORY FOOTER -->
        <footer class="pt-4 mt-4 border-top print-avoid-break">
          <div class="row g-4 justify-content-between">
            <div class="col-12 col-sm-6">
              <div class="text-muted" style="font-size: 11px; margin-bottom: 34px;">Prepared by:</div>
              <div class="signatory-line"><?= htmlspecialchars($preparedBy) ?></div>
              <div class="text-secondary mt-1" style="font-size: 11px;">Maternal Care Coordinator â€” RHU San Isidro</div>
            </div>

            <div class="col-12 col-sm-6 d-sm-flex flex-column align-items-sm-end">
              <div>
                <div class="text-muted" style="font-size: 11px; margin-bottom: 34px;">Noted by:</div>
                <div class="signatory-line">Municipal Health Officer</div>
                <div class="text-secondary mt-1" style="font-size: 11px;">Rural Health Unit â€” San Isidro, Surigao del Norte</div>
              </div>
            </div>
          </div>
        </footer>

      </article>
    </main>

  </div>
</div>

<!-- Bootstrap 5.3.3 JS Bundle CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  window.setInterval(() => {
    if (!document.hidden) window.location.reload();
  }, 30000);

  function openStandalonePrint() {
    const sheetHtml = document.getElementById('printableReportSheet').innerHTML;
    const printWindow = window.open('', '_blank', 'width=980,height=820');
    if (!printWindow) {
      window.print();
      return;
    }
    printWindow.document.open();
    printWindow.document.write(`
      <!DOCTYPE html>
      <html lang="en">
      <head>
        <meta charset="UTF-8" />
        <title>RHU San Isidro - Report</title>
        <base href="${window.location.href}" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
        <style>
          body { font-family: 'Inter', sans-serif; padding: 28px; color: #0F172A; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
          .sheet-header { border-bottom: 2px solid #9B4D5B; padding-bottom: 18px; margin-bottom: 20px; display: flex; justify-content: space-between; }
          .sheet-seal { width: 54px; height: 54px; border-radius: 50%; background: #FFFFFF; display: flex; align-items: center; justify-content: center; overflow: hidden; }
          .sheet-seal img { width: 100%; height: 100%; object-fit: contain; }
          .sheet-pill { background: #F7ECEE; color: #9B4D5B; font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 4px; text-transform: uppercase; display: inline-block; margin-bottom: 4px; }
          .section-heading { font-size: 12px; font-weight: 700; text-transform: uppercase; color: #9B4D5B; display: flex; align-items: center; gap: 8px; margin-bottom: 10px; }
          .section-bar { width: 5px; height: 15px; background: #9B4D5B; display: inline-block; border-radius: 2px; }
          .kpi-box, .slot-summary-box { border: 1px solid #E2E8F0; background: #FDFBFB; border-radius: 8px; padding: 10px 12px; }
          .kpi-box-label { font-size: 9px; font-weight: 700; color: #64748B; display: block; }
          .kpi-box-value { font-size: 20px; font-weight: 700; display: block; margin: 3px 0; }
          .kpi-box-sub { font-size: 10px; color: #64748B; display: block; }
          .report-table-wrap { border: 1px solid #E2E8F0; border-radius: 8px; overflow: hidden; }
          .report-table { width: 100%; font-size: 11.5px; border-collapse: collapse; }
          .report-table thead th { background: #F7ECEE; color: #334155; font-size: 10px; font-weight: 700; text-transform: uppercase; padding: 8px 10px; border-bottom: 1px solid #EAD5D9; }
          .report-table tbody td { padding: 8px 10px; border-bottom: 1px solid #F1F5F9; }
          .total-row td { background: #F8FAFC; font-weight: 700; }
          .badge-status-pending { background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 999px; }
          .badge-status-confirmed { background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 999px; }
          .badge-status-completed { background: #F0F9FF; color: #0369A1; border: 1px solid #BAE6FD; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 999px; }
          .badge-care-active { background: #D1FAE5; color: #065F46; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 999px; }
          .badge-care-highrisk { background: #FEF3C7; color: #92400E; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 999px; }
          .signatory-line { border-bottom: 1px solid #1E293B; width: 240px; padding-bottom: 4px; font-weight: 700; font-size: 12px; }
        </style>
      </head>
      <body onload="setTimeout(function(){ window.print(); }, 350);">
        ${sheetHtml}
      </body>
      </html>
    `);
    printWindow.document.close();
  }
</script>
</body>
</html>

