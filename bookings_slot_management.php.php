<?php
require_once __DIR__ . '/../includes/db.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
log_activity('admin_page_view', 'Administrator viewed Bookings & Slot Management');

$clinicName     = 'RHU San Isidro';
$portalSubtitle = 'Admin Monitoring Portal';
$currentTime    = date('g:i A');

$db = db_connect();

$nurseRows = $db->query("SELECT nurse_name FROM clinic_nurses WHERE is_active=1 ORDER BY nurse_name");
$nurses = [];
if ($nurseRows) {
    while ($nurse = $nurseRows->fetch_assoc()) {
        $nurses[] = $nurse['nurse_name'];
    }
}
if (!$nurses) {
    $nurses[] = 'Nurse Maria Clara Santos, RN - Maternal Care Specialist';
}

$appointmentRows = $db->query("SELECT id,first_name,last_name,email,phone,appointment_type,appointment_date,time_slot,notes,status FROM appointments ORDER BY appointment_date DESC, id DESC LIMIT 200");
$bookings = [];
if ($appointmentRows) {
    while ($row = $appointmentRows->fetch_assoc()) {
        $slotRow = $db->prepare('SELECT assigned_nurse FROM clinic_date_slots WHERE slot_date=? LIMIT 1');
        $slotRow->bind_param('s', $row['appointment_date']);
        $slotRow->execute();
        $slotRecord = $slotRow->get_result()->fetch_assoc();

        $bookings[] = [
            'db_id'   => (int)$row['id'],
            'id'      => 'BK-' . date('Y', strtotime($row['appointment_date'])) . '-' . str_pad((string)$row['id'], 3, '0', STR_PAD_LEFT),
            'patient' => trim($row['first_name'] . ' ' . $row['last_name']),
            'phone'   => $row['phone'] ?: 'Not provided',
            'type'    => $row['appointment_type'],
            'date'    => date('M j, Y', strtotime($row['appointment_date'])),
            'raw_date'=> $row['appointment_date'],
            'shift'   => $row['time_slot'],
            'nurse'   => $slotRecord['assigned_nurse'] ?? 'Auto-assigned',
            'status'  => $row['status'],
        ];
    }
}

// Count data for live sidebar updates
$countPendingAppointments = (int)$db->query("SELECT COUNT(*) AS total FROM appointments WHERE status='Pending'")->fetch_assoc()['total'];
$countPatients = (int)$db->query("SELECT COUNT(*) AS total FROM patients")->fetch_assoc()['total'];
$countUnreadMessages = (int)$db->query("SELECT COUNT(*) AS total FROM messages WHERE status='Unread'")->fetch_assoc()['total'];

// The calendar is populated from the database by JavaScript.
$calendarCells = [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($clinicName); ?> â€” Bookings &amp; Clinic Slot Management</title>

  <!-- Bootstrap 5.3.3 CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Google Fonts: Inter -->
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
      --indigo-selected: #4F46E5;
      --selected-rose: #B87987;
    }

    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background-color: var(--blush-bg);
      color: #1E293B;
      margin: 0;
      overflow-x: hidden;
    }

    /* App Shell */
    .app-wrapper {
      display: flex;
      min-height: 100vh;
    }

    /* Left Sidebar */
    .sidebar {
      width: 256px;
      background-color: #FFFFFF;
      border-right: 1px solid var(--rose-border);
      flex-shrink: 0;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: sticky;
      top: 0;
      height: 100vh;
      z-index: 1030;
    }

    .sidebar-brand {
      background-color: var(--rose-primary);
      color: #FFFFFF;
      padding: 20px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .brand-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background-color: rgba(255, 255, 255, 0.96);
      color: var(--rose-primary);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      flex-shrink: 0;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
    }

    .brand-avatar img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      padding: 4px;
    }

    .brand-title {
      font-size: 14px;
      font-weight: 700;
      line-height: 1.2;
      margin: 0;
    }

    .brand-subtitle {
      font-size: 11px;
      color: rgba(255, 255, 255, 0.85);
      line-height: 1.2;
      margin: 2px 0 0 0;
    }

    .sync-status-bar {
      background-color: rgba(247, 236, 238, 0.75);
      border-bottom: 1px solid var(--rose-border);
      padding: 10px 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 11px;
    }

    .sync-indicator {
      color: var(--rose-primary);
      font-weight: 500;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .sync-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background-color: #10B981;
      display: inline-block;
    }

    .sync-time {
      color: #64748B;
      font-weight: 500;
    }

    .sidebar-nav {
      padding: 12px;
    }

    .nav-section-label {
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: #94A3B8;
      padding: 12px 12px 6px 12px;
    }

    .nav-link-custom {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 4px;
      border-radius: 8px;
      font-size: 13.5px;
      font-weight: 500;
      color: #475569;
      text-decoration: none;
      transition: all 0.15s ease;
    }

    .nav-link-custom:hover {
      background-color: var(--rose-soft);
      color: var(--rose-primary);
    }

    .nav-link-custom.active {
      background-color: var(--rose-primary);
      color: #FFFFFF;
      box-shadow: 0 1px 2px rgba(155, 77, 91, 0.25);
    }

    .nav-link-left {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .nav-link-left i {
      width: 16px;
      text-align: center;
      font-size: 14px;
    }

    .badge-live {
      font-size: 10px;
      font-weight: 600;
      padding: 2px 7px;
      border-radius: 4px;
      background-color: var(--rose-soft);
      color: var(--rose-primary);
    }

    .badge-pending {
      font-size: 10px;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 999px;
      background-color: #FEF3C7;
      color: #92400E;
    }

    .badge-count-muted {
      font-size: 11px;
      font-weight: 600;
      color: #94A3B8;
    }

    .badge-unread {
      font-size: 10px;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 999px;
      background-color: var(--rose-primary);
      color: #FFFFFF;
    }

    /* Sidebar Footer */
    .sidebar-footer {
      padding: 12px;
      border-top: 1px solid var(--rose-border);
      background-color: var(--blush-bg);
    }

    .admin-profile-card {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px;
      border-radius: 8px;
      background-color: #FFFFFF;
      border: 1px solid var(--rose-border);
    }

    .admin-initials {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background-color: var(--rose-soft);
      border: 1px solid var(--rose-border);
      color: var(--rose-primary);
      font-size: 11px;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .btn-lock-screen {
      margin-top: 8px;
      width: 100%;
      padding: 8px 12px;
      border-radius: 8px;
      border: 1px solid var(--rose-border);
      background-color: #FFFFFF;
      color: var(--rose-primary);
      font-size: 11.5px;
      font-weight: 600;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
      transition: background-color 0.15s ease;
    }

    .btn-lock-screen:hover {
      background-color: var(--rose-soft);
      color: var(--rose-primary);
    }

    /* Main Workspace */
    .main-workspace {
      flex: 1;
      min-width: 0;
      display: flex;
      flex-direction: column;
    }

    /* Top Bar */
    .topbar {
      background-color: #FFFFFF;
      border-bottom: 1px solid var(--rose-border);
      padding: 16px 32px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      position: sticky;
      top: 0;
      z-index: 1020;
    }

    .breadcrumb-row {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 12px;
      color: #64748B;
    }

    .breadcrumb-active {
      color: var(--rose-primary);
      font-weight: 600;
    }

    .page-heading {
      font-size: 20px;
      font-weight: 700;
      color: var(--text-dark);
      margin: 2px 0 0 0;
      letter-spacing: -0.01em;
    }

    .btn-simulate {
      background-color: var(--rose-soft);
      color: var(--rose-primary);
      border: 1px solid var(--rose-border);
      font-size: 12px;
      font-weight: 600;
      padding: 8px 13px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: background-color 0.15s ease;
    }

    .btn-simulate:hover {
      background-color: #F1DDE1;
      color: var(--rose-primary);
    }

    .btn-walkin {
      background-color: var(--rose-primary);
      color: #FFFFFF;
      border: 1px solid var(--rose-primary);
      font-size: 12px;
      font-weight: 600;
      padding: 8px 15px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: background-color 0.15s ease;
    }

    .btn-walkin:hover {
      background-color: var(--rose-hover);
      color: #FFFFFF;
    }

    /* Main Content Body */
    .content-container {
      padding: 24px 32px 36px 32px;
      max-width: 1360px;
      width: 100%;
      margin: 0 auto;
    }

    @media (max-width: 767.98px) {
      .topbar, .content-container {
        padding-left: 16px;
        padding-right: 16px;
      }
    }

    .panel-card {
      background-color: #FFFFFF;
      border: 1px solid var(--rose-border);
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }

    .section-eyebrow {
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--rose-primary);
      display: block;
    }

    .panel-title {
      font-size: 16px;
      font-weight: 700;
      color: var(--text-dark);
      margin: 2px 0 0 0;
    }

    .panel-subtitle {
      font-size: 12px;
      color: #64748B;
      margin: 2px 0 0 0;
    }

    /* Legend Pill Bar */
    .legend-box {
      background-color: var(--blush-bg);
      border: 1px solid var(--rose-border);
      border-radius: 8px;
      padding: 8px 14px;
      display: inline-flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 14px;
      font-size: 12px;
      color: #334155;
    }

    .legend-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      display: inline-block;
      margin-right: 5px;
    }

    /* Calendar Toolbar */
    .calendar-toolbar {
      background-color: var(--blush-bg);
      border: 1px solid var(--rose-border);
      border-radius: 12px;
      padding: 10px 12px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      margin-bottom: 12px;
    }

    .btn-cal-nav {
      width: 32px;
      height: 32px;
      border-radius: 8px;
      background-color: #FFFFFF;
      border: 1px solid #E2E8F0;
      color: #475569;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      transition: all 0.15s ease;
    }

    .btn-cal-nav:hover {
      border-color: var(--rose-primary);
      color: var(--rose-primary);
    }

    .btn-cal-today {
      height: 32px;
      padding: 0 11px;
      border-radius: 8px;
      background-color: #FFFFFF;
      border: 1px solid var(--rose-border);
      color: var(--rose-primary);
      font-size: 11px;
      font-weight: 600;
      transition: all 0.15s ease;
    }

    .btn-cal-today:hover {
      background-color: var(--rose-primary);
      color: #FFFFFF;
    }

    .cal-select {
      background-color: #FFFFFF;
      border: 1px solid #CBD5E1;
      border-radius: 8px;
      padding: 5px 10px;
      font-size: 12px;
      font-weight: 700;
      color: #1E293B;
      cursor: pointer;
    }

    .cal-select:focus {
      outline: none;
      border-color: var(--rose-primary);
    }

    /* 7-Column Calendar Grid */
    .cal-grid-7 {
      display: grid;
      grid-template-columns: repeat(7, minmax(0, 1fr));
      gap: 6px;
    }

    .cal-weekday-header {
      text-align: center;
      font-size: 11px;
      font-weight: 600;
      color: #94A3B8;
      padding-bottom: 4px;
    }

    .cal-cell {
      min-height: 54px;
      border-radius: 8px;
      padding: 6px 4px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      border: 1px solid transparent;
      cursor: pointer;
      transition: all 0.15s ease;
      background: none;
    }

    .cal-cell-empty {
      background-color: rgba(248, 250, 252, 0.7);
      cursor: default;
    }

    .cal-cell-available {
      background-color: #DCFCE7;
      border-color: #4ADE80;
      color: #166534;
    }

    .cal-cell-available:hover {
      border-color: #34D399;
    }

    .cal-cell-limited {
      background-color: #FFFBEB;
      border-color: #FDE68A;
      color: #78350F;
    }

    .cal-cell-limited:hover {
      border-color: #FBBF24;
    }

    .cal-cell-full {
      background-color: #FEE2E2;
      border-color: #F87171;
      color: #991B1B;
    }

    .cal-cell-full:hover {
      border-color: #FB7185;
    }

    .cal-cell-closed {
      background-color: #E5E7EB;
      border-color: #9CA3AF;
      color: #4B5563;
    }

    .cal-cell-closed:hover {
      background-color: #E2E8F0;
      border-color: #94A3B8;
    }

    .cal-cell-selected {
      outline: 3px solid var(--selected-rose);
      outline-offset: 1px;
      box-shadow: 0 0 0 5px #E8C5CB;
    }

    .cal-day-num {
      font-size: 12px;
      font-weight: 700;
      line-height: 1.2;
    }

    .cal-slot-text {
      font-size: 10px;
      font-weight: 500;
      margin-top: 2px;
      opacity: 0.92;
    }

    /* Right Configuration Panel */
    .config-panel {
      background-color: var(--blush-bg);
      border: 1px solid var(--rose-border);
      border-radius: 12px;
      padding: 16px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      height: 100%;
    }

    .date-badge-indigo {
      background-color: var(--indigo-selected);
      color: #FFFFFF;
      font-size: 11.5px;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 999px;
    }

    .mode-toolbar {
      background-color: #FFFFFF;
      border: 1px solid #E2E8F0;
      border-radius: 8px;
      padding: 8px 12px;
      margin-top: 10px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 6px;
      font-size: 12px;
    }

    .btn-mode-pill {
      border: none;
      border-radius: 5px;
      padding: 3px 8px;
      font-size: 11px;
      font-weight: 600;
      cursor: pointer;
      transition: opacity 0.15s ease;
    }

    .btn-mode-pill:hover {
      opacity: 0.85;
    }

    .btn-mode-pill.active-mode {
      outline: 2px solid var(--rose-primary);
      outline-offset: 2px;
      font-weight: 700;
      box-shadow: 0 1px 3px rgba(155, 77, 91, 0.18);
    }

    .shift-box {
      background-color: #FFFFFF;
      border: 1px solid #E2E8F0;
      border-radius: 8px;
      padding: 12px;
    }

    .shift-title {
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      color: #334155;
    }

    .shift-status-avail {
      font-size: 10px;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 4px;
      background-color: #D1FAE5;
      color: #047857;
    }

    .shift-status-limited {
      font-size: 10px;
      font-weight: 700;
      padding: 2px 8px;
      border-radius: 4px;
      background-color: #FEF3C7;
      color: #B45309;
    }

    .btn-stepper {
      width: 24px;
      height: 24px;
      border-radius: 5px;
      border: none;
      background-color: #F1F5F9;
      color: #1E293B;
      font-size: 12px;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .btn-stepper:hover {
      background-color: #E2E8F0;
    }

    .nurse-box {
      background-color: #FFFFFF;
      border: 1px solid #E2E8F0;
      border-radius: 8px;
      padding: 12px;
      margin-top: 12px;
    }

    .nurse-select {
      width: 100%;
      background-color: var(--blush-bg);
      border: 1px solid var(--rose-border);
      border-radius: 8px;
      padding: 8px 10px;
      font-size: 12px;
      font-weight: 500;
      color: #1E293B;
    }

    .btn-publish-slots {
      width: 100%;
      background-color: var(--rose-primary);
      color: #FFFFFF;
      border: none;
      border-radius: 8px;
      padding: 9px 14px;
      font-size: 12px;
      font-weight: 600;
      margin-top: 14px;
      transition: background-color 0.15s ease;
    }

    .btn-publish-slots:hover {
      background-color: var(--rose-hover);
    }

    /* Patient Appointment Bookings Table */
    .table-card {
      background-color: #FFFFFF;
      border: 1px solid var(--rose-border);
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
      margin-top: 24px;
    }

    .table-header-bar {
      padding: 20px;
      border-bottom: 1px solid #F1F5F9;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }

    .search-input-wrap {
      position: relative;
    }

    .search-input-wrap i {
      position: absolute;
      left: 11px;
      top: 50%;
      transform: translateY(-50%);
      color: #94A3B8;
      font-size: 11px;
    }

    .search-input-custom {
      background-color: var(--blush-bg);
      border: 1px solid #E2E8F0;
      border-radius: 8px;
      padding: 6px 12px 6px 30px;
      font-size: 12px;
      width: 200px;
    }

    .search-input-custom:focus {
      outline: none;
      border-color: var(--rose-primary);
    }

    .status-filter-select {
      background-color: var(--blush-bg);
      border: 1px solid #E2E8F0;
      border-radius: 8px;
      padding: 6px 12px;
      font-size: 12px;
      font-weight: 500;
      color: #1E293B;
    }

    .bookings-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 12px;
    }

    .bookings-table thead tr {
      background-color: rgba(247, 236, 238, 0.65);
      border-bottom: 1px solid var(--rose-border);
      color: #475569;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }

    .bookings-table th {
      padding: 12px 16px;
    }

    .bookings-table td {
      padding: 14px 16px;
      border-bottom: 1px solid #F1F5F9;
      vertical-align: middle;
    }

    .bookings-table tbody tr:hover {
      background-color: rgba(251, 248, 248, 0.85);
    }

    .status-pill-pending {
      background-color: #FEF3C7;
      color: #92400E;
      border: 1px solid #FDE68A;
      font-size: 11px;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 999px;
      display: inline-block;
    }

    .status-pill-confirmed {
      background-color: #D1FAE5;
      color: #065F46;
      border: 1px solid #A7F3D0;
      font-size: 11px;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 999px;
      display: inline-block;
    }

    .status-pill-completed {
      background-color: #E0F2FE;
      color: #075985;
      border: 1px solid #BAE6FD;
      font-size: 11px;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 999px;
      display: inline-block;
    }

    .btn-action-approve {
      background-color: #059669;
      color: #FFFFFF;
      border: none;
      border-radius: 5px;
      padding: 4px 10px;
      font-size: 11px;
      font-weight: 600;
    }

    .btn-action-approve:hover {
      background-color: #047857;
    }

    .btn-action-complete {
      background-color: #0284C7;
      color: #FFFFFF;
      border: none;
      border-radius: 5px;
      padding: 4px 10px;
      font-size: 11px;
      font-weight: 600;
    }

    .btn-action-complete:hover {
      background-color: #0369A1;
    }

    .btn-action-cancel {
      background-color: #F1F5F9;
      color: #475569;
      border: none;
      border-radius: 5px;
      padding: 4px 10px;
      font-size: 11px;
      font-weight: 600;
      margin-left: 4px;
    }

    .btn-action-cancel:hover {
      background-color: #FFE4E6;
      color: #BE123C;
    }

    /* Footer */
    .app-footer {
      background-color: #FFFFFF;
      border-top: 1px solid var(--rose-border);
      padding: 14px 28px;
      font-size: 12px;
      color: #64748B;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }

    /* Mobile Sidebar Responsive */
    @media (max-width: 991.98px) {
      .sidebar {
        position: fixed;
        left: -260px;
        transition: left 0.25s ease;
      }
      .sidebar.open {
        left: 0;
      }
    }
  </style>
  <link rel="stylesheet" href="admin-theme.css">
</head>
<body>

<div class="app-wrapper">

  <!-- ===================================================================== -->
  <!-- LEFT SIDEBAR NAVIGATION                                               -->
  <!-- ===================================================================== -->
  <aside id="adminSidebar" class="sidebar">
    <div>
      <!-- Brand Header -->
      <div class="sidebar-brand">
        <div class="brand-avatar">
          <img src="../assets/icons/logo%20(2).png" alt="RHU San Isidro Logo">
        </div>
        <div>
          <h1 class="brand-title"><?php echo htmlspecialchars($clinicName); ?></h1>
          <p class="brand-subtitle"><?php echo htmlspecialchars($portalSubtitle); ?></p>
        </div>
      </div>

      <!-- Frontend Live Sync Bar -->
      <div class="sync-status-bar">
        <span class="sync-indicator">
          <span class="sync-dot"></span>
          Frontend Live Sync
        </span>
        <span class="sync-time"><?php echo htmlspecialchars($currentTime); ?></span>
      </div>

      <!-- Navigation Links -->
      <nav class="sidebar-nav" aria-label="Admin Navigation">
        <div class="nav-section-label">Activity &amp; Operations</div>

        <a href="Actvity_Overview.php" class="nav-link-custom">
          <span class="nav-link-left">
            <i class="fa-solid fa-chart-line"></i>
            <span>Activity Overview</span>
          </span>
          <span class="badge-live">Live</span>
        </a>

        <a href="bookings_slot_management.php.php" class="nav-link-custom active">
          <span class="nav-link-left">
            <i class="fa-regular fa-calendar-check"></i>
            <span>Bookings &amp; Slots</span>
          </span>
          <span class="badge-pending"><?php echo (int)$countPendingAppointments; ?></span>
        </a>

        <a href="registered_expectant_mothers.php" class="nav-link-custom">
          <span class="nav-link-left">
            <i class="fa-solid fa-users"></i>
            <span>Registered Patients</span>
          </span>
          <span class="badge-count-muted"><?php echo (int)$countPatients; ?></span>
        </a>

        <a href="report.php" class="nav-link-custom">
          <span class="nav-link-left"><i class="fa-solid fa-file-lines"></i><span>Reports &amp; Print</span></span>
        </a>
        <a href="backup_restore.php" class="nav-link-custom"><span class="nav-link-left"><i class="fa-solid fa-database"></i><span>Backup &amp; Restore</span></span></a>

        <div class="nav-section-label mt-2">Frontend Content CMS</div>

        <a href="health_vaccines_cms.php" class="nav-link-custom">
          <span class="nav-link-left">
            <i class="fa-solid fa-book-medical"></i>
            <span>Health &amp; Vaccines</span>
          </span>
        </a>

        <a href="patient_inquiries_faqs_clinic_info.php" class="nav-link-custom">
          <span class="nav-link-left">
            <i class="fa-regular fa-envelope"></i>
            <span>Inquiries, FAQs &amp; Info</span>
          </span>
          <span class="badge-unread"><?php echo (int)$countUnreadMessages; ?></span>
        </a>
      </nav>
    </div>

    <!-- Bottom Admin Profile & Lock Screen Button -->
    <div class="sidebar-footer">
      <div class="admin-profile-card">
        <div class="admin-initials">MS</div>
        <div class="min-w-0">
          <div style="font-size: 12px; font-weight: 600; color: #1E293B;" class="text-truncate">Nurse Maria Santos</div>
          <div style="font-size: 10px; color: #64748B;" class="text-truncate">Maternal Care Admin</div>
        </div>
      </div>
      <a href="#lock" class="btn-lock-screen">
        <i class="fa-solid fa-arrow-right-from-bracket"></i>
        <span>Admin Login Screen / Lock</span>
      </a>
    </div>
  </aside>

  <!-- ===================================================================== -->
  <!-- MAIN WORKSPACE                                                        -->
  <!-- ===================================================================== -->
  <div class="main-workspace">

    <!-- Top Header Bar -->
    <header class="topbar">
      <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none" onclick="document.getElementById('adminSidebar').classList.toggle('open')">
          <i class="fa-solid fa-bars"></i>
        </button>
        <div>
          <div class="breadcrumb-row">
            <span><?php echo htmlspecialchars($clinicName); ?></span>
            <i class="fa-solid fa-chevron-right" style="font-size: 9px;"></i>
            <span class="breadcrumb-active">Bookings &amp; Clinic Slot Management</span>
          </div>
          <h2 class="page-heading">Bookings &amp; Clinic Slot Management</h2>
        </div>
      </div>

      <div class="d-flex flex-wrap align-items-center gap-2">
        <button type="button" class="btn-simulate" onclick="simulatePatientActivity()">
          <i class="fa-solid fa-bolt"></i>
          <span>Simulate Patient Activity</span>
        </button>
        <button type="button" class="btn-walkin" data-bs-toggle="modal" data-bs-target="#walkInModal">
          <i class="fa-solid fa-plus"></i>
          <span>New Walk-in Booking</span>
        </button>
      </div>
    </header>

    <!-- Main Body -->
    <main class="content-container flex-grow-1">

      <!-- TOP PANEL: DAILY CLINIC SLOT AVAILABILITY & SHIFT SCHEDULE -->
      <section class="panel-card">
        <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 pb-3 border-bottom" style="border-color: #F1F5F9 !important;">
          <div>
            <span class="section-eyebrow">Frontend "Book Now" Calendar Control</span>
            <h3 class="panel-title">Daily Clinic Slot Availability &amp; Shift Schedule</h3>
            <p class="panel-subtitle">Every date is shown. Select a day to edit its morning and afternoon capacity; booked appointments are deducted from open slots.</p>
          </div>

          <div class="legend-box">
            <span><span class="legend-dot" style="background-color: #10B981;"></span>Available slots</span>
            <span><span class="legend-dot" style="background-color: #F43F5E;"></span>Full</span>
            <span><span class="legend-dot" style="background-color: #94A3B8;"></span>Clinic closed</span>
            <span><span class="legend-dot" style="background-color: #B87987;"></span>Selected date</span>
          </div>
        </div>

        <div class="row g-4 pt-3">

          <!-- Left 7 Columns: Calendar -->
          <div class="col-12 col-lg-7">
            <div class="calendar-toolbar">
              <div class="d-flex align-items-center gap-1">
                <button type="button" id="prevMonthBtn" class="btn-cal-nav" title="Previous Month">
                  <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button type="button" id="nextMonthBtn" class="btn-cal-nav" title="Next Month">
                  <i class="fa-solid fa-chevron-right"></i>
                </button>
                <button type="button" id="todayBtn" class="btn-cal-today">Today</button>
              </div>

              <div class="d-flex align-items-center gap-2">
                <select id="adminCalendarMonth" class="cal-select" aria-label="Select Month">
                  <option>January</option>
                  <option>February</option>
                  <option>March</option>
                  <option>April</option>
                  <option>May</option>
                  <option>June</option>
                  <option>July</option>
                  <option>August</option>
                  <option>September</option>
                  <option>October</option>
                  <option>November</option>
                  <option selected>December</option>
                </select>
                <select id="adminCalendarYear" class="cal-select" aria-label="Select Year">
                  <option>2025</option>
                  <option selected>2026</option>
                  <option>2027</option>
                  <option>2028</option>
                  <option>2029</option>
                </select>
              </div>

              <span id="calendarMonthLabel" style="font-size: 11px; font-weight: 600; color: #9B4D5B;">Dec 2026</span>
            </div>

            <!-- Day Headers -->
            <div class="cal-grid-7 mb-1">
              <div class="cal-weekday-header">Mon</div>
              <div class="cal-weekday-header">Tue</div>
              <div class="cal-weekday-header">Wed</div>
              <div class="cal-weekday-header">Thu</div>
              <div class="cal-weekday-header">Fri</div>
              <div class="cal-weekday-header">Sat</div>
              <div class="cal-weekday-header">Sun</div>
            </div>

            <!-- Calendar Cells -->
            <div id="calendarDaysGrid" class="cal-grid-7"></div>
          </div>

          <!-- Right 5 Columns: Selected Date Configuration -->
          <div class="col-12 col-lg-5">
            <div class="config-panel">
              <div>
                <div class="d-flex align-items-center justify-content-between gap-2">
                  <span class="section-eyebrow">Selected Date Configuration</span>
                  <span id="selectedDatePill" class="date-badge-indigo">Dec 2, 2026</span>
                </div>

                <!-- Day Schedule Mode Bar -->
                <div class="mode-toolbar">
                  <span style="color: #475569; font-weight: 500;">Day Schedule Mode:</span>
                  <div class="d-flex flex-wrap align-items-center gap-1">
                    <button type="button" class="btn-mode-pill mode-pill" data-mode="Open" style="background-color: #ECFDF5; color: #047857;">Open / Schedule</button>
                    <button type="button" class="btn-mode-pill mode-pill" data-mode="Full" style="background-color: #FFF1F2; color: #BE123C;">Mark Full</button>
                    <button type="button" class="btn-mode-pill mode-pill" data-mode="Closed" style="background-color: #F1F5F9; color: #334155;">Set Closed</button>
                    <button type="button" class="btn-mode-pill" id="viewBookingsBtn" style="background-color: #EEF2FF; color: #4338CA;">View Bookings</button>
                  </div>
                </div>

                <!-- Morning & Afternoon Shift Cards -->
                <div class="row g-2.5 mt-2">
                  <div class="col-12 col-sm-6">
                    <div class="shift-box">
                      <div class="d-flex align-items-center justify-content-between">
                        <span class="shift-title">Morning Shift</span>
                        <span id="morningStatus" class="shift-status-avail">Available</span>
                      </div>
                      <div style="font-size: 11.5px; color: #64748B; margin-top: 4px;">
                        <i class="fa-regular fa-clock me-1"></i>8:00 AM - 12:00 PM
                      </div>
                      <div class="d-flex align-items-center justify-content-between mt-3">
                        <span style="font-size: 12px; color: #475569;">Slot Capacity:</span>
                        <div class="d-flex align-items-center gap-1">
                          <button type="button" class="btn-stepper" onclick="stepCount('morningCount', -1)">-</button>
                          <span id="morningCount" style="font-size: 13.5px; font-weight: 700; width: 20px; text-align: center;">5</span>
                          <button type="button" class="btn-stepper" onclick="stepCount('morningCount', 1)">+</button>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-12 col-sm-6">
                    <div class="shift-box">
                      <div class="d-flex align-items-center justify-content-between">
                        <span class="shift-title">Afternoon Shift</span>
                        <span id="afternoonStatus" class="shift-status-avail">Available</span>
                      </div>
                      <div style="font-size: 11.5px; color: #64748B; margin-top: 4px;">
                        <i class="fa-regular fa-clock me-1"></i>1:00 PM - 4:00 PM
                      </div>
                      <div class="d-flex align-items-center justify-content-between mt-3">
                        <span style="font-size: 12px; color: #475569;">Slot Capacity:</span>
                        <div class="d-flex align-items-center gap-1">
                          <button type="button" class="btn-stepper" onclick="stepCount('afternoonCount', -1)">-</button>
                          <span id="afternoonCount" style="font-size: 13.5px; font-weight: 700; width: 20px; text-align: center;">5</span>
                          <button type="button" class="btn-stepper" onclick="stepCount('afternoonCount', 1)">+</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Assigned Nurse on Duty Box -->
                <div class="nurse-box">
                  <div class="d-flex align-items-center justify-content-between mb-2">
                    <span style="font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: #475569;">
                      Assigned Nurse on Duty (Auto-shown on Frontend)
                    </span>
                    <button type="button" class="btn btn-link p-0 text-decoration-none" style="font-size: 11px; font-weight: 600; color: #9B4D5B;" data-bs-toggle="modal" data-bs-target="#nurseModal">
                      <i class="fa-solid fa-pen-to-square me-1"></i>Edit / Add Nurse
                    </button>
                  </div>
                  <select id="nurseDropdown" class="nurse-select" aria-label="Assigned Nurse on Duty">
                    <?php foreach ($nurses as $nurse): ?>
                      <option><?php echo htmlspecialchars($nurse); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <button type="button" id="publishSlotsBtn" class="btn-publish-slots">
                Publish Slot Availability to Frontend
              </button>
            </div>
          </div>

        </div>
      </section>

      <!-- BOTTOM PANEL: PATIENT APPOINTMENT BOOKINGS TABLE -->
      <section class="table-card">
        <div class="table-header-bar">
          <div>
            <h3 class="panel-title">Patient Appointment Bookings</h3>
            <p class="panel-subtitle">Approve, reschedule, or complete bookings submitted from the frontend form</p>
          </div>

          <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="search-input-wrap">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" id="tableSearch" class="search-input-custom" placeholder="Search patient, ID, type..." onkeyup="filterRows()" />
            </div>

            <select id="statusFilter" class="status-filter-select" onchange="filterRows()" aria-label="Filter by status">
              <option value="ALL">All Statuses</option>
              <option value="Pending">Pending</option>
              <option value="Confirmed">Confirmed</option>
              <option value="Completed">Completed</option>
              <option value="Cancelled">Cancelled</option>
            </select>
          </div>
        </div>

        <div class="table-responsive">
          <table class="bookings-table" id="bookingsTable">
            <thead>
              <tr>
                <th>Booking ID</th>
                <th>Patient</th>
                <th>Appointment Type</th>
                <th>Date &amp; Shift</th>
                <th>Assigned Nurse</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($bookings as $row): ?>
                <tr data-db-id="<?php echo (int)$row['db_id']; ?>" data-status="<?php echo htmlspecialchars($row['status']); ?>" data-date="<?php echo htmlspecialchars($row['raw_date']); ?>">
                  <td style="font-weight: 700; color: #9B4D5B; white-space: nowrap;"><?php echo htmlspecialchars($row['id']); ?></td>
                  <td>
                    <div style="font-weight: 600; color: #0F172A;"><?php echo htmlspecialchars($row['patient']); ?></div>
                    <div style="font-size: 11px; color: #64748B;"><?php echo htmlspecialchars($row['phone']); ?></div>
                  </td>
                  <td style="font-weight: 500; color: #334155;"><?php echo htmlspecialchars($row['type']); ?></td>
                  <td>
                    <div style="font-weight: 600; color: #1E293B;"><?php echo htmlspecialchars($row['date']); ?></div>
                    <div style="font-size: 11px; color: #64748B;"><?php echo htmlspecialchars($row['shift']); ?></div>
                  </td>
                  <td style="color: #475569;"><?php echo htmlspecialchars($row['nurse']); ?></td>
                  <td>
                    <?php if ($row['status'] === 'Pending'): ?>
                      <span class="status-pill-pending">Pending</span>
                    <?php elseif ($row['status'] === 'Confirmed'): ?>
                      <span class="status-pill-confirmed">Confirmed</span>
                    <?php elseif ($row['status'] === 'Completed'): ?>
                      <span class="status-pill-completed">Completed</span>
                    <?php else: ?>
                      <span class="status-pill-pending">Cancelled</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-end" style="white-space: nowrap;">
                    <?php if ($row['status'] === 'Pending'): ?>
                      <button type="button" class="btn-action-approve" data-status="Confirmed">Approve</button>
                      <button type="button" class="btn-action-cancel" data-status="Cancelled">Cancel</button>
                    <?php elseif ($row['status'] === 'Confirmed'): ?>
                      <button type="button" class="btn-action-complete" data-status="Completed">Complete</button>
                      <button type="button" class="btn-action-cancel" data-status="Cancelled">Cancel</button>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>

    </main>

    <!-- Footer -->
    <footer class="app-footer">
      <span>&copy; 2026 RHU San Isidro — Admin Console</span>
      <span style="color: #9B4D5B; font-weight: 500;">All frontend modules connected &amp; monitored</span>
    </footer>

  </div>
</div>

<!-- ===================================================================== -->
<!-- EDIT / ADD NURSE MODAL (BOOTSTRAP 5)                                  -->
<!-- ===================================================================== -->
<div class="modal fade" id="nurseModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header text-white" style="background-color: #9B4D5B;">
        <h5 class="modal-title fs-6 fw-bold">Edit / Add Nurse on Duty</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="font-size: 13px;">
        <label class="form-label fw-semibold">Update Selected Nurse Name &amp; Role</label>
        <input type="text" id="editNurseInput" class="form-control form-control-sm" value="Nurse Maria Clara Santos, RN - Maternal Care Specialist" />
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-sm text-white fw-semibold" style="background-color: #9B4D5B;" data-bs-dismiss="modal" onclick="updateNurseName()">Save Nurse Name</button>
      </div>
    </div>
  </div>
</div>

<!-- ===================================================================== -->
<!-- NEW WALK-IN BOOKING MODAL (BOOTSTRAP 5)                               -->
<!-- ===================================================================== -->
<div class="modal fade" id="walkInModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header text-white" style="background-color: #9B4D5B;">
        <h5 class="modal-title fs-6 fw-bold">New Walk-in Prenatal Booking</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="walkInForm">
        <div class="modal-body" style="font-size: 13px;">
          <div class="mb-3">
            <label class="form-label fw-semibold">Patient Full Name</label>
            <input type="text" id="walkinName" name="patient_name" class="form-control form-control-sm" placeholder="e.g., Maria Lourdes Reyes" required />
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Appointment Type</label>
            <select id="walkinType" name="appointment_type" class="form-select form-select-sm">
              <option>Prenatal Check-up</option>
              <option>Prenatal Immunization (TT2)</option>
              <option>Nutritional Counseling</option>
              <option>High-Risk Maternal Support</option>
            </select>
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label fw-semibold">Date</label>
              <input type="date" id="walkinDate" name="date" class="form-control form-control-sm" value="2026-12-02" required />
            </div>
            <div class="col-6">
              <label class="form-label fw-semibold">Shift</label>
              <select id="walkinShift" name="shift" class="form-select form-select-sm">
                <option>Morning (8:00 AM - 12:00 PM)</option>
                <option>Afternoon (1:00 PM - 4:00 PM)</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-sm text-white fw-semibold" style="background-color: #9B4D5B;">Confirm Booking</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap 5.3.3 JS Bundle CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];

  function stepCount(elementId, delta) {
    const el = document.getElementById(elementId);
    el.textContent = Math.max(0, Math.min(12, parseInt(el.textContent, 10) + delta));
    const statusId = elementId === 'morningCount' ? 'morningStatus' : 'afternoonStatus';
    const statusEl = document.getElementById(statusId);
    const cell = document.querySelector(`#calendarDaysGrid [data-date="${selectedSlotDate}"]`);
    const booked = parseInt(cell?.dataset[elementId === 'morningCount' ? 'morningBooked' : 'afternoonBooked'] || '0', 10);
    const remaining = Math.max(0, parseInt(el.textContent, 10) - booked);
    statusEl.textContent = remaining === 0 ? 'Full' : remaining <= 2 ? 'Limited' : 'Available';
    statusEl.className = `shift-status-${remaining <= 2 ? 'limited' : 'avail'}`;
    updateSelectedCalendarCell();
    queueSlotCapacitySave();
  }

  async function postAdmin(action, fields = {}) {
    const response = await fetch('../api/admin.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: new URLSearchParams({action, ...fields}),
      credentials: 'same-origin'
    });
    const result = await response.json();
    if (!response.ok || !result.ok) throw new Error(result.message || 'Database operation failed.');
    return result;
  }

  function filterRows() {
     const query = document.getElementById('tableSearch').value.toLowerCase();
     const status = document.getElementById('statusFilter').value;
     document.querySelectorAll('#bookingsTable tbody tr').forEach(row => {
       const text = row.textContent.toLowerCase();
       const rowStatus = row.dataset.status;
       const matchesDate = !selectedDateFilter || row.dataset.date === selectedDateFilter;
       row.style.display = text.includes(query) && matchesDate && (status === 'ALL' || rowStatus === status) ? '' : 'none';
     });
   }

  let selectedSlotDate = '';
  let selectedDateFilter = '';
  let selectedDateLabel = '';
  let calendarRecords = [];
  let capacitySaveTimer = null;

  async function loadAdminCalendar() {
    const monthSelect = document.getElementById('adminCalendarMonth');
    const yearSelect = document.getElementById('adminCalendarYear');
    const grid = document.getElementById('calendarDaysGrid');
    const monthIndex = monthNames.indexOf(monthSelect.value);
    const year = Number(yearSelect.value);

    let records = [];
    try {
      const response = await fetch(`../api/slots.php?month=${monthIndex + 1}&year=${year}`, {credentials:'same-origin', cache:'no-store'});
      const result = await response.json();
      if (result.ok) records = result.slots || [];
    } catch (_) {}
    calendarRecords = records;

    grid.innerHTML = '';
    const firstMondayIndex = (new Date(year, monthIndex, 1).getDay() + 6) % 7;
    for (let i = 0; i < firstMondayIndex; i++) {
      const empty = document.createElement('div');
      empty.className = 'cal-cell cal-cell-empty';
      grid.appendChild(empty);
    }

    const days = new Date(year, monthIndex + 1, 0).getDate();
    for (let day = 1; day <= days; day++) {
      const date = `${year}-${String(monthIndex + 1).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
      const record = records.find(item => item.slot_date === date);
      let morning = record ? parseInt(record.morning_slots, 10) : 5;
      let afternoon = record ? parseInt(record.afternoon_slots, 10) : 5;
      let morningCapacity = record ? parseInt(record.morning_capacity ?? record.morning_slots, 10) : 5;
      let afternoonCapacity = record ? parseInt(record.afternoon_capacity ?? record.afternoon_slots, 10) : 5;
      let status = record ? record.schedule_status : 'Open';

      if (status === 'Closed') {
        status = 'Closed'; morning = 0; afternoon = 0; morningCapacity = 0; afternoonCapacity = 0;
      } else if (status === 'Full' || morning + afternoon === 0) {
        status = 'Full'; morning = 0; afternoon = 0; morningCapacity = 0; afternoonCapacity = 0;
      }

      const total = morning + afternoon;
      let cls = 'cal-cell-available';
      let label = `${total} slots`;
      if (status === 'Closed') { cls = 'cal-cell-closed'; label = 'Closed'; }
      else if (status === 'Full') { cls = 'cal-cell-full'; label = 'Full'; }
      else if (total <= 2) { label = `${total} left`; }

      const cell = document.createElement('button');
      cell.type = 'button';
      cell.className = `cal-cell ${cls}`;
      cell.dataset.date = date;
      cell.dataset.morning = String(morningCapacity);
      cell.dataset.afternoon = String(afternoonCapacity);
      cell.dataset.morningBooked = String(record?.morning_booked || 0);
      cell.dataset.afternoonBooked = String(record?.afternoon_booked || 0);
      cell.dataset.status = status;
      cell.dataset.nurse = record?.assigned_nurse || '';
      cell.setAttribute('aria-label', `${monthNames[monthIndex]} ${day}, ${year}: ${status === 'Open' ? `${total} available slots` : status}`);
      cell.innerHTML = `<span class="cal-day-num">${day}</span><span class="cal-slot-text">${label}</span>`;
      cell.addEventListener('click', () => selectCalendarDate(cell));
      grid.appendChild(cell);
    }
    const usedCells = firstMondayIndex + days;
    const trailingEmptyCount = (7 - (usedCells % 7)) % 7;
    for (let i = 0; i < trailingEmptyCount; i++) {
      const empty = document.createElement('div');
      empty.className = 'cal-cell cal-cell-empty';
      grid.appendChild(empty);
    }

    document.getElementById('calendarMonthLabel').textContent = `${monthSelect.value.slice(0,3)} ${year}`;

    const today = new Date();
    const todayDate = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2,'0')}-${String(today.getDate()).padStart(2,'0')}`;
    let selected = grid.querySelector(`[data-date="${todayDate}"]`);
    if (!selected) selected = grid.querySelector('.cal-cell:not(.cal-cell-empty):not(.cal-cell-closed):not(.cal-cell-full)');
    const previouslySelected = selectedSlotDate && grid.querySelector(`[data-date="${selectedSlotDate}"]`);
    if (previouslySelected) selectCalendarDate(previouslySelected);
    else if (selected) selectCalendarDate(selected);
  }

  function selectCalendarDate(cell) {
    document.querySelectorAll('.cal-cell-selected').forEach(item => {
      item.classList.remove('cal-cell-selected');
    });
    cell.classList.add('cal-cell-selected');

    selectedSlotDate = cell.dataset.date;
    const [year, month, day] = selectedSlotDate.split('-').map(Number);
    selectedDateLabel = `${monthNames[month - 1].slice(0,3)} ${day}, ${year}`;
    document.getElementById('selectedDatePill').textContent = selectedDateLabel;
    document.getElementById('walkinDate').value = selectedSlotDate;

    const record = calendarRecords.find(item => item.slot_date === selectedSlotDate);
    const morning = record ? parseInt(record.morning_capacity ?? record.morning_slots, 10) : 5;
    const afternoon = record ? parseInt(record.afternoon_capacity ?? record.afternoon_slots, 10) : 5;
    const morningRemaining = record ? parseInt(record.morning_slots, 10) : 5;
    const afternoonRemaining = record ? parseInt(record.afternoon_slots, 10) : 5;
    document.getElementById('morningCount').textContent = String(Number.isFinite(morning) ? morning : 0);
    document.getElementById('afternoonCount').textContent = String(Number.isFinite(afternoon) ? afternoon : 0);
    document.querySelectorAll('.btn-stepper').forEach(button => button.disabled = (record?.schedule_status === 'Closed' || record?.schedule_status === 'Full'));
    const dayUnavailable = record?.schedule_status === 'Closed' || record?.schedule_status === 'Full';
    document.getElementById('morningStatus').textContent = dayUnavailable ? (record.schedule_status === 'Closed' ? 'Clinic closed' : 'Full') : (morningRemaining === 0 ? 'Full' : morningRemaining <= 2 ? 'Limited' : 'Available');
    document.getElementById('afternoonStatus').textContent = dayUnavailable ? (record.schedule_status === 'Closed' ? 'Clinic closed' : 'Full') : (afternoonRemaining === 0 ? 'Full' : afternoonRemaining <= 2 ? 'Limited' : 'Available');
    document.getElementById('morningStatus').className = `shift-status-${dayUnavailable || morningRemaining <= 2 ? 'limited' : 'avail'}`;
    document.getElementById('afternoonStatus').className = `shift-status-${dayUnavailable || afternoonRemaining <= 2 ? 'limited' : 'avail'}`;

    const nurseSelect = document.getElementById('nurseDropdown');
    if (nurseSelect) nurseSelect.selectedIndex = 0;
    if (cell.dataset.nurse && nurseSelect) {
      for (const option of nurseSelect.options) {
        if (option.value === cell.dataset.nurse) { nurseSelect.value = cell.dataset.nurse; break; }
      }
    }

    document.querySelectorAll('.mode-pill').forEach(button => button.classList.remove('active-mode'));
    const status = cell.dataset.status || 'Open';
    document.querySelector(`.mode-pill[data-mode="${status}"]`)?.classList.add('active-mode');
  }

  function moveCalendar(delta) {
    const monthSelect = document.getElementById('adminCalendarMonth');
    const yearSelect = document.getElementById('adminCalendarYear');
    let monthIndex = monthNames.indexOf(monthSelect.value) + delta;
    let year = Number(yearSelect.value);
    if (monthIndex < 0) { monthIndex = 11; year--; }
    if (monthIndex > 11) { monthIndex = 0; year++; }
    monthSelect.value = monthNames[monthIndex];
    if (![...yearSelect.options].some(option => Number(option.value || option.textContent) === year)) {
      const option = document.createElement('option');
      option.value = String(year);
      option.textContent = String(year);
      yearSelect.appendChild(option);
    }
    yearSelect.value = String(year);
    loadAdminCalendar();
  }

  document.getElementById('prevMonthBtn').addEventListener('click', () => moveCalendar(-1));
  document.getElementById('nextMonthBtn').addEventListener('click', () => moveCalendar(1));
  document.getElementById('todayBtn').addEventListener('click', () => {
    const today = new Date();
    document.getElementById('adminCalendarMonth').value = monthNames[today.getMonth()];
    document.getElementById('adminCalendarYear').value = String(today.getFullYear());
    loadAdminCalendar();
  });
  document.getElementById('adminCalendarMonth').addEventListener('change', loadAdminCalendar);
  document.getElementById('adminCalendarYear').addEventListener('change', loadAdminCalendar);

  async function saveSelectedSchedule(mode) {
    if (!selectedSlotDate) throw new Error('Please select a calendar date.');
    window.clearTimeout(capacitySaveTimer);
    await postAdmin('slot_save', {
      slot_date: selectedSlotDate,
      morning_slots: document.getElementById('morningCount').textContent,
      afternoon_slots: document.getElementById('afternoonCount').textContent,
      schedule_status: mode,
      assigned_nurse: document.getElementById('nurseDropdown').value
    });
    await loadAdminCalendar();
  }

  function updateSelectedCalendarCell() {
    const cell = document.querySelector(`#calendarDaysGrid [data-date="${selectedSlotDate}"]`);
    if (!cell || cell.dataset.status !== 'Open') return;
    const morningCapacity = parseInt(document.getElementById('morningCount').textContent, 10) || 0;
    const afternoonCapacity = parseInt(document.getElementById('afternoonCount').textContent, 10) || 0;
    const morningLeft = Math.max(0, morningCapacity - parseInt(cell.dataset.morningBooked || '0', 10));
    const afternoonLeft = Math.max(0, afternoonCapacity - parseInt(cell.dataset.afternoonBooked || '0', 10));
    const totalLeft = morningLeft + afternoonLeft;
    cell.dataset.morning = String(morningCapacity);
    cell.dataset.afternoon = String(afternoonCapacity);
    cell.classList.remove('cal-cell-available', 'cal-cell-limited', 'cal-cell-full', 'cal-cell-closed');
    if (totalLeft === 0) {
      cell.dataset.status = 'Full';
      cell.classList.add('cal-cell-full');
      cell.querySelector('.cal-slot-text').textContent = 'Full';
    } else {
      cell.dataset.status = 'Open';
      cell.classList.add('cal-cell-available');
      cell.querySelector('.cal-slot-text').textContent = totalLeft <= 2 ? `${totalLeft} left` : `${totalLeft} slots`;
    }
  }

  function queueSlotCapacitySave() {
    if (!selectedSlotDate || document.querySelector('.mode-pill.active-mode')?.dataset.mode !== 'Open') return;
    const fields = {
      slot_date: selectedSlotDate,
      morning_slots: document.getElementById('morningCount').textContent,
      afternoon_slots: document.getElementById('afternoonCount').textContent,
      schedule_status: 'Open',
      assigned_nurse: document.getElementById('nurseDropdown').value
    };
    window.clearTimeout(capacitySaveTimer);
    capacitySaveTimer = window.setTimeout(async () => {
      try {
        await postAdmin('slot_save', fields);
        await loadAdminCalendar();
      } catch (error) {
        alert(`Unable to save slot capacity: ${error.message}`);
      }
    }, 450);
  }

  document.querySelectorAll('.mode-pill').forEach(button => button.addEventListener('click', async () => {
    document.querySelectorAll('.mode-pill').forEach(item => item.classList.remove('active-mode'));
    button.classList.add('active-mode');
    if (!selectedSlotDate) { alert('Please select a calendar date.'); return; }
    const unavailable = button.dataset.mode !== 'Open';
    document.querySelectorAll('.btn-stepper').forEach(stepper => stepper.disabled = unavailable);
    if (unavailable) {
      document.getElementById('morningCount').textContent = '0';
      document.getElementById('afternoonCount').textContent = '0';
    } else {
      const record = calendarRecords.find(item => item.slot_date === selectedSlotDate);
      if (!record || record.schedule_status !== 'Open') {
        document.getElementById('morningCount').textContent = '5';
        document.getElementById('afternoonCount').textContent = '5';
      }
    }
    const closed = button.dataset.mode === 'Closed';
    ['morningStatus', 'afternoonStatus'].forEach(id => {
      const statusEl = document.getElementById(id);
      statusEl.textContent = closed ? 'Clinic closed' : button.dataset.mode === 'Full' ? 'Full' : 'Available';
      statusEl.className = `shift-status-${button.dataset.mode === 'Open' ? 'avail' : 'limited'}`;
    });
    document.querySelectorAll('.mode-pill').forEach(item => item.disabled = true);
    try {
      await saveSelectedSchedule(button.dataset.mode);
    } catch (error) {
      alert(error.message);
    } finally {
      document.querySelectorAll('.mode-pill').forEach(item => item.disabled = false);
    }
  }));

  document.getElementById('publishSlotsBtn').addEventListener('click', async event => {
    if (!selectedSlotDate) { alert('Please select a calendar date.'); return; }
    const mode = document.querySelector('.mode-pill.active-mode')?.dataset.mode || 'Open';
    const button = event.currentTarget;
    const originalLabel = 'Publish Slot Availability to Frontend';
    button.disabled = true;
    button.textContent = 'Publishing schedule...';
    try {
      await saveSelectedSchedule(mode);
      button.textContent = 'Published â€” frontend calendar updated';
      setTimeout(() => { button.textContent = originalLabel; }, 2200);
    } catch (error) {
      button.textContent = originalLabel;
      alert(error.message);
    } finally {
      button.disabled = false;
    }
  });

  document.querySelectorAll('#bookingsTable button[data-status]').forEach(button => button.addEventListener('click', async () => {
    const row = button.closest('tr');
    const id = row?.dataset.dbId;
    if (!id) return;
    try { await postAdmin('appointment_status', {id, status: button.dataset.status}); location.reload(); }
    catch (error) { alert(error.message); }
  }));

  document.getElementById('walkInForm').addEventListener('submit', async event => {
    event.preventDefault();
    const fullName = document.getElementById('walkinName').value.trim().split(/\s+/);
    const firstName = fullName.shift() || '';
    const lastName = fullName.join(' ') || firstName;
    try {
      await postAdmin('walkin_create', {
        first_name: firstName,
        last_name: lastName,
        appointment_type: document.getElementById('walkinType').value,
        appointment_date: document.getElementById('walkinDate').value,
        time_slot: document.getElementById('walkinShift').value
      });
      bootstrap.Modal.getInstance(document.getElementById('walkInModal'))?.hide();
      location.reload();
    } catch (error) { alert(error.message); }
  });

  async function updateNurseName() {
    const name = document.getElementById('editNurseInput').value.trim();
    if (!name) return;
    try { await postAdmin('nurse_save', {nurse_name:name}); location.reload(); }
    catch (error) { alert(error.message); }
  }

  document.getElementById('viewBookingsBtn').addEventListener('click', () => {
    selectedDateFilter = selectedSlotDate;
    document.getElementById('tableSearch').value = '';
    document.getElementById('statusFilter').value = 'ALL';
    filterRows();
    document.querySelector('.table-card')?.scrollIntoView({behavior:'smooth'});
    document.querySelector('.table-header-bar .panel-subtitle').textContent = `Showing bookings for ${selectedDateLabel}`;
  });

  const clearDateFilterBtn = document.createElement('button');
  clearDateFilterBtn.type = 'button';
  clearDateFilterBtn.className = 'btn btn-sm btn-light border';
  clearDateFilterBtn.textContent = 'Show All Dates';
  clearDateFilterBtn.addEventListener('click', () => {
    selectedDateFilter = '';
    document.getElementById('tableSearch').value = '';
    document.getElementById('statusFilter').value = 'ALL';
    document.querySelector('.table-header-bar .panel-subtitle').textContent = 'Approve, reschedule, or complete bookings submitted from the frontend form';
    filterRows();
  });
  document.querySelector('.table-header-bar .d-flex.flex-wrap').appendChild(clearDateFilterBtn);

  document.getElementById('tableSearch').addEventListener('input', filterRows);
  document.getElementById('statusFilter').addEventListener('change', filterRows);

  async function simulatePatientActivity() {
    if (!selectedSlotDate) { alert('Please select a calendar date first.'); return; }
    try {
      await postAdmin('simulate_booking', {
        appointment_date: selectedSlotDate,
        time_slot: parseInt(document.getElementById('morningCount').textContent, 10) > 0
          ? 'Morning (8:00 AM - 12:00 PM)'
          : 'Afternoon (1:00 PM - 4:00 PM)'
      });
      location.reload();
    } catch (error) { alert(error.message); }
  }

  loadAdminCalendar();
</script>
</body>
</html>


