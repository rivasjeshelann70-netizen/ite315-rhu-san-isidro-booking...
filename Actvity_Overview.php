<?php
// RHU San Isidro - Activity Monitoring Overview
$pageTitle = 'RHU San Isidro';
$clinicName = 'RHU San Isidro';
$portalSubtitle = 'Admin Monitoring Portal';

require_once __DIR__ . '/../includes/db.php';
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
log_activity('admin_page_view', 'Administrator viewed Activity Overview');

$db = db_connect();
$todayDate = date('Y-m-d');
$yesterdayDate = date('Y-m-d', strtotime('-1 day'));

$countBookingsToday = (int)$db->query("SELECT COUNT(*) AS total FROM appointments WHERE appointment_date=CURDATE() AND status IN ('Pending','Confirmed','Completed')")->fetch_assoc()['total'];
$countBookingsYesterday = (int)$db->query("SELECT COUNT(*) AS total FROM appointments WHERE appointment_date='" . $db->real_escape_string($yesterdayDate) . "' AND status IN ('Pending','Confirmed','Completed')")->fetch_assoc()['total'];
$countPending = (int)$db->query("SELECT COUNT(*) AS total FROM appointments WHERE status = 'Pending'")->fetch_assoc()['total'];
$countPatients = (int)$db->query("SELECT COUNT(*) AS total FROM patients")->fetch_assoc()['total'];
$countUnread = (int)$db->query("SELECT COUNT(*) AS total FROM messages WHERE status = 'Unread'")->fetch_assoc()['total'];

$todayConfirmed = (int)$db->query("SELECT COUNT(*) AS total FROM appointments WHERE appointment_date=CURDATE() AND status IN ('Confirmed','Completed')")->fetch_assoc()['total'];
$todayPending = (int)$db->query("SELECT COUNT(*) AS total FROM appointments WHERE appointment_date=CURDATE() AND status='Pending'")->fetch_assoc()['total'];

$todaySlotQuery = $db->prepare('SELECT morning_slots,afternoon_slots,schedule_status FROM clinic_date_slots WHERE slot_date=? LIMIT 1');
$todaySlotQuery->bind_param('s', $todayDate);
$todaySlotQuery->execute();
$todaySlotRow = $todaySlotQuery->get_result()->fetch_assoc();

if ($todaySlotRow) {
    $morningCapacity = (int)$todaySlotRow['morning_slots'];
    $afternoonCapacity = (int)$todaySlotRow['afternoon_slots'];
    $scheduleStatus = $todaySlotRow['schedule_status'];
} else {
    $morningCapacity = 5;
    $afternoonCapacity = 5;
    $scheduleStatus = 'Open';
}

$morningBookedToday = (int)$db->query("SELECT COUNT(*) AS total FROM appointments WHERE appointment_date=CURDATE() AND time_slot LIKE 'Morning%' AND status IN ('Pending','Confirmed')")->fetch_assoc()['total'];
$afternoonBookedToday = (int)$db->query("SELECT COUNT(*) AS total FROM appointments WHERE appointment_date=CURDATE() AND time_slot LIKE 'Afternoon%' AND status IN ('Pending','Confirmed')")->fetch_assoc()['total'];

if (in_array($scheduleStatus, ['Full', 'Closed'], true)) {
    $morningSlotsLeft = 0;
    $afternoonSlotsLeft = 0;
} else {
    $morningSlotsLeft = max(0, $morningCapacity - $morningBookedToday);
    $afternoonSlotsLeft = max(0, $afternoonCapacity - $afternoonBookedToday);
}
$availableSlotsToday = $morningSlotsLeft + $afternoonSlotsLeft;

$bookingDifference = $countBookingsToday - $countBookingsYesterday;
if ($bookingDifference > 0) {
    $bookingBadge = '+' . $bookingDifference . ' vs yesterday';
    $bookingBadgeColor = '#16a34a';
} elseif ($bookingDifference < 0) {
    $bookingBadge = $bookingDifference . ' vs yesterday';
    $bookingBadgeColor = '#dc2626';
} else {
    $bookingBadge = 'Same as yesterday';
    $bookingBadgeColor = '#2563eb';
}

$weeklyTrend = [];
$startOfWeek = strtotime('monday this week');
$dayLabels = ['Mon','Tue','Wed','Thu','Fri','Sat'];
$weeklyQuery = $db->prepare("SELECT COUNT(*) AS total_count, SUM(status='Completed') AS completed_count, SUM(status='Pending') AS pending_count, SUM(status='Cancelled') AS cancelled_count FROM appointments WHERE appointment_date=?");
for ($index = 0; $index < 6; $index++) {
    $date = date('Y-m-d', strtotime("+{$index} days", $startOfWeek));
    $weeklyQuery->bind_param('s', $date);
    $weeklyQuery->execute();
    $dayCounts = $weeklyQuery->get_result()->fetch_assoc();
    $weeklyTrend[] = [
        'day' => $dayLabels[$index] . ($date === $todayDate ? ' (Today)' : ''),
        'total_count' => (int)($dayCounts['total_count'] ?? 0),
        'completed_count' => (int)($dayCounts['completed_count'] ?? 0),
        'pending_count' => (int)($dayCounts['pending_count'] ?? 0),
        'cancelled_count' => (int)($dayCounts['cancelled_count'] ?? 0),
        'is_today' => $date === $todayDate,
        'date' => $date,
    ];
}

$monthlyTrend = [];
$monthStart = new DateTimeImmutable('first day of this month');
$monthlyQuery = $db->prepare("SELECT COUNT(*) AS total_count, SUM(status='Completed') AS completed_count, SUM(status='Pending') AS pending_count, SUM(status='Cancelled') AS cancelled_count FROM appointments WHERE appointment_date >= ? AND appointment_date < ?");
for ($monthOffset = 5; $monthOffset >= 0; $monthOffset--) {
    $periodStart = $monthStart->modify('-' . $monthOffset . ' months');
    $periodEnd = $periodStart->modify('+1 month');
    $periodStartDate = $periodStart->format('Y-m-d');
    $periodEndDate = $periodEnd->format('Y-m-d');
    $monthlyQuery->bind_param('ss', $periodStartDate, $periodEndDate);
    $monthlyQuery->execute();
    $monthCounts = $monthlyQuery->get_result()->fetch_assoc();
    $monthlyTrend[] = [
        'day' => $periodStart->format('M'),
        'total_count' => (int)($monthCounts['total_count'] ?? 0),
        'completed_count' => (int)($monthCounts['completed_count'] ?? 0),
        'pending_count' => (int)($monthCounts['pending_count'] ?? 0),
        'cancelled_count' => (int)($monthCounts['cancelled_count'] ?? 0),
        'is_today' => $periodStart->format('Y-m') === date('Y-m', strtotime($todayDate)),
    ];
}

$trendPeriod = ($_GET['trend_period'] ?? 'weekly') === 'monthly' ? 'monthly' : 'weekly';
$trendData = $trendPeriod === 'monthly' ? $monthlyTrend : $weeklyTrend;
$trendMaxCount = 1;
foreach ($trendData as $trend) {
    $trendMaxCount = max($trendMaxCount, $trend['completed_count'], $trend['pending_count'], $trend['cancelled_count']);
}

$routineCount = (int)$db->query("SELECT COUNT(*) AS total FROM appointments WHERE LOWER(appointment_type) LIKE '%prenatal%' OR LOWER(appointment_type) LIKE '%checkup%' OR LOWER(appointment_type) LIKE '%check-up%' ")->fetch_assoc()['total'];
$immunizationCount = (int)$db->query("SELECT COUNT(*) AS total FROM appointments WHERE LOWER(appointment_type) LIKE '%immun%' OR LOWER(appointment_type) LIKE '%vaccine%' OR LOWER(appointment_type) LIKE '%tt%' ")->fetch_assoc()['total'];
$counselingCount = (int)$db->query("SELECT COUNT(*) AS total FROM appointments WHERE LOWER(appointment_type) LIKE '%counsel%' OR LOWER(appointment_type) LIKE '%nutrition%' OR LOWER(appointment_type) LIKE '%ultrasound%' ")->fetch_assoc()['total'];
$highRiskCount = (int)$db->query("SELECT COUNT(*) AS total FROM patients WHERE LOWER(COALESCE(risk_status,'')) LIKE '%risk%' AND LOWER(COALESCE(risk_status,'')) NOT LIKE '%low risk%' ")->fetch_assoc()['total'];
$serviceTotal = $routineCount + $immunizationCount + $counselingCount + $highRiskCount;
$servicePercent = function($count) use ($serviceTotal) { return $serviceTotal > 0 ? (int)round(($count / $serviceTotal) * 100) : 0; };

$prenatalServices = [
    ['label'=>'Routine Prenatal Checkups','stat'=>($servicePercent($routineCount)).'% ('.$routineCount.')','percent'=>$servicePercent($routineCount),'bar_color'=>'#7c1d36','icon'=>'bi-activity'],
    ['label'=>'Prenatal Immunization (TT1/TT2, Flu)','stat'=>($servicePercent($immunizationCount)).'% ('.$immunizationCount.')','percent'=>$servicePercent($immunizationCount),'bar_color'=>'#9b3d55','icon'=>'bi-shield-plus'],
    ['label'=>'Nutritional Counseling & Supplementation','stat'=>($servicePercent($counselingCount)).'% ('.$counselingCount.')','percent'=>$servicePercent($counselingCount),'bar_color'=>'#b0556c','icon'=>'bi-heart-pulse'],
    ['label'=>'High-Risk Maternal Support','stat'=>($servicePercent($highRiskCount)).'% ('.$highRiskCount.')','percent'=>$servicePercent($highRiskCount),'bar_color'=>'#c47287','icon'=>'bi-bandaid'],
];

$activityFeed = [];
$logRows = $db->query("SELECT al.id,al.actor_type,al.user_id,al.action,al.details,al.created_at,CONCAT(u.first_name,' ',u.last_name) AS user_name FROM activity_logs al LEFT JOIN users u ON u.id=al.user_id WHERE al.action IN ('booking_created','contact_message_sent','account_created') OR (al.action='appointment_status_changed' AND (al.details LIKE '%changed to Confirmed%' OR al.details LIKE 'Booking confirmed BK-%')) ORDER BY al.created_at DESC,al.id DESC LIMIT 100");
while ($log = $logRows->fetch_assoc()) {
    $action = strtolower($log['action']);
    $icon = 'bi-clock-history'; $iconBg = '#f3e8ff'; $iconColor = '#7c3aed';
    if (strpos($action,'booking') !== false) { $icon='bi-calendar-plus'; $iconBg='#fce7f3'; $iconColor='#be185d'; }
    elseif (strpos($action,'account') !== false || strpos($action,'login') !== false) { $icon='bi-person-plus'; $iconBg='#dcfce7'; $iconColor='#16a34a'; }
    elseif (strpos($action,'contact') !== false || strpos($action,'message') !== false) { $icon='bi-chat-left-text'; $iconBg='#e0f2fe'; $iconColor='#0284c7'; }
    elseif (strpos($action,'confirm') !== false || strpos($action,'complete') !== false) { $icon='bi-check2-circle'; $iconBg='#ede9fe'; $iconColor='#7c3aed'; }

    $seconds = max(0, time() - strtotime($log['created_at']));
    if ($seconds < 60) $timeAgo = 'Just now';
    elseif ($seconds < 3600) $timeAgo = floor($seconds/60).' mins ago';
    elseif ($seconds < 86400) $timeAgo = floor($seconds/3600).' hour'.(floor($seconds/3600)>1?'s':'').' ago';
    else $timeAgo = floor($seconds/86400).' day'.(floor($seconds/86400)>1?'s':'').' ago';

    $title = [
        'booking_created' => 'New Booking Request',
        'contact_message_sent' => 'New Contact Us Inquiry',
        'account_created' => 'New Patient Account Created',
        'appointment_status_changed' => 'Booking Confirmed',
    ][$log['action']] ?? ucwords(str_replace('_',' ', $log['action']));
    $actorName = $log['actor_type'] === 'user' ? ($log['user_name'] ?: 'Registered user') : ($log['actor_type'] === 'admin' ? 'Administrator' : 'Guest');
    $activityFeed[] = ['id'=>(int)$log['id'],'actor_type'=>$log['actor_type'],'actor'=>$actorName,'title'=>$title,'time'=>$timeAgo,'description'=>$log['details'] ?: 'Recorded system activity.','icon'=>$icon,'icon_bg'=>$iconBg,'icon_color'=>$iconColor];
}

$kpiCards = [
    ['title'=>'Bookings Today','value'=>(string)$countBookingsToday,'badge'=>$bookingBadge,'badge_color'=>$bookingBadgeColor,'subtext'=>'Confirmed/Completed: '.$todayConfirmed.' â€¢ Pending: '.$todayPending,'icon'=>'bi-calendar2-check','icon_color'=>'#9B4D5B','link'=>'bookings_slot_management.php.php'],
    ['title'=>'Pending Approvals','value'=>(string)$countPending,'badge'=>'Action needed','badge_color'=>'#d97706','subtext'=>'Click to review requests','icon'=>'bi-clock','icon_color'=>'#d97706','link'=>'bookings_slot_management.php.php'],
    ['title'=>'Registered Patients','value'=>(string)$countPatients,'badge'=>'Active Mothers','badge_color'=>'#2563eb','subtext'=>'Synced with Create Account','icon'=>'bi-person-hearts','icon_color'=>'#2563eb','link'=>'registered_expectant_mothers.php'],
    ['title'=>'Unread Inquiries','value'=>(string)$countUnread,'badge'=>'Contact Us Form','badge_color'=>'#6366f1','subtext'=>'Click to open inbox','icon'=>'bi-chat-dots','icon_color'=>'#7c3aed','link'=>'patient_inquiries_faqs_clinic_info.php'],
    ['title'=>'Available Slots Today','value'=>(string)$availableSlotsToday,'badge'=>'Open Capacity','badge_color'=>'#16a34a','subtext'=>'Morning: '.$morningSlotsLeft.' â€¢ Afternoon: '.$afternoonSlotsLeft,'icon'=>'bi-check2-square','icon_color'=>'#16a34a','link'=>'bookings_slot_management.php.php'],
];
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
            --blush-track: #f5e5ea;
            --pending-bar: #f3d2da;
            --border-subtle: #ece6e8;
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
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.96);
            color: var(--maroon-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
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

        .badge-live {
            background-color: var(--maroon-live);
            color: #ffffff;
            font-size: 9.5px;
            font-weight: 600;
            padding: 1px 6px;
            border-radius: 4px;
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
            padding: 14px 20px 20px;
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
            padding: 14px 16px;
        }

        .kpi-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 10px;
            padding: 12px 14px;
            height: 100%;
        }

        .kpi-card-link {
            display: block;
            height: 100%;
            color: inherit;
            text-decoration: none;
            border-radius: 10px;
            transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .kpi-card-link:hover,
        .kpi-card-link:focus-visible {
            color: inherit;
            border-radius: 10px;
            transform: translateY(-2px);
            border-color: #d8ccd0;
            box-shadow: 0 6px 16px rgba(124, 29, 54, 0.08);
        }

        .kpi-card-link:focus-visible {
            outline: 2px solid var(--maroon-primary);
            outline-offset: 2px;
        }

        .kpi-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .kpi-label {
            font-size: 11.5px;
            font-weight: 500;
            color: #4b5563;
        }

        .kpi-icon {
            font-size: 13px;
        }

        .kpi-value-row {
            display: flex;
            align-items: baseline;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 5px;
        }

        .kpi-value {
            font-size: 21px;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.1;
        }

        .kpi-badge {
            font-size: 10.5px;
            font-weight: 500;
        }

        .kpi-sub {
            font-size: 10.5px;
            color: var(--text-muted);
            line-height: 1.3;
        }

        /* Section Titles */
        .card-heading {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text-primary);
            margin: 0;
        }

        .card-subtitle {
            font-size: 11px;
            color: var(--text-secondary);
            margin: 2px 0 0;
        }

        /* Stacked Bar Chart */
        .chart-legend {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 10.5px;
            color: var(--text-secondary);
        }

        .legend-swatch {
            width: 8px;
            height: 8px;
            border-radius: 2px;
            display: inline-block;
            margin-right: 4px;
        }

        .bar-chart-grid {
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            gap: 10px;
            min-height: 155px;
            margin-top: 14px;
            padding: 8px 8px 0;
            background: linear-gradient(to top, #e5e7eb 1px, transparent 1px);
            background-size: 100% 31px;
        }

        .bar-col {
            display: flex;
            flex: 1;
            min-width: 48px;
            max-width: 92px;
            flex-direction: column;
            align-items: center;
        }

        .bar-stack {
            display: flex;
            height: 125px;
            align-items: flex-end;
            justify-content: center;
            gap: 5px;
        }

        .bar-pair-item {
            position: relative;
            width: 18px;
            min-height: 2px;
            border-radius: 4px 4px 0 0;
            transition: height 0.25s ease;
            box-shadow: 0 2px 5px rgba(15, 23, 42, 0.08);
        }

        .bar-completed {
            background-color: #9B4D5B;
        }

        .bar-scheduled {
            border: 1px solid #d8aeb8;
            background-color: #f3d2da;
        }

        .bar-cancelled {
            background-color: #9ca3af;
        }

        .bar-count {
            position: absolute;
            top: -17px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 9.5px;
            font-weight: 700;
            color: #374151;
        }

        .bar-label {
            width: 100%;
            min-height: 23px;
            padding-top: 7px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            font-size: 10.5px;
            color: var(--text-secondary);
        }

        .bar-label.is-today {
            color: var(--maroon-primary);
            font-weight: 700;
        }

        .bar-total {
            color: var(--text-muted);
            font-size: 9px;
            font-weight: 600;
            text-align: center;
            white-space: nowrap;
        }

        /* Prenatal Service Progress */
        .service-row {
            margin-top: 12px;
        }

        .service-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11.5px;
            margin-bottom: 5px;
        }

        .service-name {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #374151;
            font-weight: 500;
        }

        .service-stat {
            font-weight: 700;
            color: var(--text-primary);
            font-size: 11px;
        }

        .service-track {
            width: 100%;
            height: 6px;
            background-color: var(--blush-track);
            border-radius: 999px;
            overflow: hidden;
        }

        .service-fill {
            height: 100%;
            border-radius: 999px;
        }

        /* Activity Feed */
        .feed-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 10px;
            padding: 14px 16px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .feed-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 11px 0;
            border-bottom: 1px solid #f3eff1;
        }

        .feed-item:last-of-type {
            border-bottom: none;
        }

        #activityFeedList {
            max-height: 520px;
            overflow-y: auto;
            padding-right: 4px;
        }

        .portal-links { position: relative; }
        .portal-links summary { color: var(--maroon-primary); font-weight: 600; cursor: pointer; list-style: none; }
        .portal-links summary::-webkit-details-marker { display: none; }
        .portal-links-menu {
            position: absolute;
            z-index: 5;
            right: 0;
            bottom: calc(100% + 8px);
            min-width: 220px;
            padding: 6px;
            background: #fff;
            border: 1px solid var(--border-subtle);
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(40, 20, 26, .14);
        }
        .portal-links-menu a { display: block; padding: 7px 9px; border-radius: 5px; color: var(--text-primary); font-size: 11px; text-decoration: none; }
        .portal-links-menu a:hover { background: #fbf3f5; }

        .feed-icon-box {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .feed-title-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 8px;
        }

        .feed-title {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .feed-time {
            font-size: 10px;
            color: var(--text-muted);
            white-space: nowrap;
        }

        .feed-desc {
            font-size: 11px;
            color: var(--text-secondary);
            line-height: 1.38;
            margin-top: 2px;
        }

        .feed-footer {
            border-top: 1px solid var(--border-subtle);
            padding-top: 10px;
            margin-top: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 10.5px;
        }

        .manage-link {
            color: var(--maroon-primary);
            font-weight: 600;
            text-decoration: none;
        }

        .manage-link:hover {
            text-decoration: underline;
            color: var(--maroon-hover);
        }

        /* Responsive adjustments */
        @media (min-width: 1200px) {
            .row-cols-xl-5 > * {
                flex: 0 0 20%;
                max-width: 20%;
            }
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

        .overview-clickable {
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        }

        .overview-clickable:hover {
            transform: translateY(-1px);
            border-color: #d8ccd0;
            box-shadow: 0 6px 16px rgba(124, 29, 54, 0.07);
        }

        .service-row.overview-clickable:hover {
            background-color: #fcf8f9;
            border-radius: 6px;
            box-shadow: none;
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
                <span class="sync-time" id="overviewLastUpdated">Updated just now</span>
            </div>

            <div class="nav-section-label">Activity &amp; Operations</div>
            <ul class="sidebar-nav">
                <li>
                    <a href="Actvity_Overview.php" class="nav-link active">
                        <span class="nav-left">
                            <i class="bi bi-graph-up"></i>
                            <span>Activity Overview</span>
                        </span>
                        <span class="badge-live">Live</span>
                    </a>
                </li>
                <li>
                    <a href="bookings_slot_management.php.php" class="nav-link">
                        <span class="nav-left">
                            <i class="bi bi-calendar3"></i>
                            <span>Bookings &amp; Slots</span>
                        </span>
                        <span class="badge-pending"><?php echo (int)$countPending; ?></span>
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
                    <a href="patient_inquiries_faqs_clinic_info.php" class="nav-link">
                        <span class="nav-left">
                            <i class="bi bi-envelope"></i>
                            <span>Inquiries, FAQs &amp; Info</span>
                        </span>
                        <span class="badge-alert"><?php echo (int)$countUnread; ?></span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content" id="overview">
            <!-- Top Header -->
            <header class="page-header">
                <div class="d-flex align-items-start gap-2">
                    <button class="btn btn-sm btn-outline-secondary d-lg-none mt-1" type="button" id="sidebarToggle" aria-label="Toggle Menu">
                        <i class="bi bi-list"></i>
                    </button>
                    <div>
                        <div class="breadcrumb-mini">RHU San Isidro &gt; Activity Monitoring Overview</div>
                        <h1 class="page-title">Activity Monitoring Overview</h1>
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

            <!-- KPI Summary Row -->
            <section class="row g-2 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-5 mb-3" aria-label="Key Metrics">
                <?php foreach ($kpiCards as $kpi): ?>
                    <?php
                        $kpiHref = $kpi['link'] ?? null;
                    ?>
                    <div class="col">
                        <?php if ($kpiHref): ?>
                            <a href="<?php echo htmlspecialchars($kpiHref); ?>" class="kpi-card-link">
                        <?php endif; ?>
                        <div class="kpi-card">
                            <div class="kpi-top">
                                <span class="kpi-label"><?php echo htmlspecialchars($kpi['title']); ?></span>
                                <i class="bi <?php echo htmlspecialchars($kpi['icon']); ?> kpi-icon" style="color: <?php echo htmlspecialchars($kpi['icon_color']); ?>;"></i>
                            </div>
                            <div class="kpi-value-row">
                                <span class="kpi-value"><?php echo htmlspecialchars($kpi['value']); ?></span>
                                <span class="kpi-badge" style="color: <?php echo htmlspecialchars($kpi['badge_color']); ?>;">
                                    <?php echo htmlspecialchars($kpi['badge']); ?>
                                </span>
                            </div>
                            <div class="kpi-sub"><?php echo htmlspecialchars($kpi['subtext']); ?></div>
                        </div>
                        <?php if ($kpiHref): ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </section>

            <!-- Analytics & Activity Feed Grid -->
            <section class="row g-3">
                <!-- Left Column: Trend Chart + Service Breakdown -->
                <div class="col-lg-8 d-flex flex-column gap-3">
                    <!-- Prenatal Appointments Trend -->
                    <div class="panel-card overview-clickable" data-href="bookings_slot_management.php.php">
                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                            <div>
                                <h2 class="card-heading"><?php echo $trendPeriod === 'monthly' ? 'Monthly' : 'Weekly'; ?> Prenatal Appointments Trend</h2>
                                <p class="card-subtitle"><?php echo $trendPeriod === 'monthly' ? 'Appointment totals and status counts over the last six months' : 'Appointment totals and status counts across this week'; ?></p>
                            </div>
                            <div class="d-flex flex-column align-items-end gap-2">
                                <div class="btn-group btn-group-sm" role="group" aria-label="Appointment chart time period">
                                    <a href="?trend_period=weekly" class="btn <?php echo $trendPeriod === 'weekly' ? 'btn-danger' : 'btn-outline-secondary'; ?>" aria-pressed="<?php echo $trendPeriod === 'weekly' ? 'true' : 'false'; ?>">Weekly</a>
                                    <a href="?trend_period=monthly" class="btn <?php echo $trendPeriod === 'monthly' ? 'btn-danger' : 'btn-outline-secondary'; ?>" aria-pressed="<?php echo $trendPeriod === 'monthly' ? 'true' : 'false'; ?>">Monthly</a>
                                </div>
                                <div class="chart-legend">
                                    <span><span class="legend-swatch" style="background-color: #9B4D5B;"></span>Completed</span>
                                    <span><span class="legend-swatch" style="background-color: #f3d2da;"></span>Pending</span>
                                    <span><span class="legend-swatch" style="background-color: #9ca3af;"></span>Cancelled</span>
                                </div>
                            </div>
                        </div>

                        <div class="bar-chart-grid" role="img" aria-label="<?php echo $trendPeriod === 'monthly' ? 'Monthly' : 'Weekly'; ?> prenatal appointments showing total, completed, pending, and cancelled records">
                            <?php foreach ($trendData as $col): ?>
                                <?php
                                    $chartMaxHeight = 110;
                                    $completedHeight = $col['completed_count'] > 0
                                        ? max(8, (int) round(($col['completed_count'] / $trendMaxCount) * $chartMaxHeight))
                                        : 2;
                                    $pendingHeight = $col['pending_count'] > 0
                                        ? max(8, (int) round(($col['pending_count'] / $trendMaxCount) * $chartMaxHeight))
                                        : 2;
                                    $cancelledHeight = $col['cancelled_count'] > 0
                                        ? max(8, (int) round(($col['cancelled_count'] / $trendMaxCount) * $chartMaxHeight))
                                        : 2;
                                ?>
                                <div class="bar-col" title="<?= htmlspecialchars($col['day']) ?>: <?= (int)$col['total_count'] ?> total, <?= (int)$col['completed_count'] ?> completed, <?= (int)$col['pending_count'] ?> pending, <?= (int)$col['cancelled_count'] ?> cancelled">
                                    <div class="bar-stack">
                                        <div class="bar-pair-item bar-completed" title="<?= (int)$col['completed_count'] ?> completed" style="height: <?= $completedHeight ?>px;">
                                            <span class="bar-count"><?= (int)$col['completed_count'] ?></span>
                                        </div>
                                        <div class="bar-pair-item bar-scheduled" title="<?= (int)$col['pending_count'] ?> pending" style="height: <?= $pendingHeight ?>px;">
                                            <span class="bar-count"><?= (int)$col['pending_count'] ?></span>
                                        </div>
                                        <div class="bar-pair-item bar-cancelled" title="<?= (int)$col['cancelled_count'] ?> cancelled" style="height: <?= $cancelledHeight ?>px;">
                                            <span class="bar-count"><?= (int)$col['cancelled_count'] ?></span>
                                        </div>
                                    </div>

                                    <div class="bar-label <?php echo $col['is_today'] ? 'is-today' : ''; ?>">
                                        <?php echo htmlspecialchars($col['day']); ?>
                                    </div>
                                    <div class="bar-total">Total: <?= (int)$col['total_count'] ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Bookings by Prenatal Service -->
                    <div class="panel-card overview-clickable" data-href="bookings_slot_management.php.php">
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div>
                                <h2 class="card-heading">Bookings by Prenatal Service</h2>
                                <p class="card-subtitle">Distribution across RHU San Isidro core maternal services</p>
                            </div>
                            <span class="sync-time">This Month</span>
                        </div>

                        <?php foreach ($prenatalServices as $service): ?>
                            <div class="service-row overview-clickable">
                                <div class="service-meta">
                                    <span class="service-name">
                                        <i class="bi <?php echo htmlspecialchars($service['icon']); ?>" style="color: <?php echo htmlspecialchars($service['bar_color']); ?>;"></i>
                                        <span><?php echo htmlspecialchars($service['label']); ?></span>
                                    </span>
                                    <span class="service-stat"><?php echo htmlspecialchars($service['stat']); ?></span>
                                </div>
                                <div class="service-track">
                                    <div class="service-fill" style="width: <?php echo (int) $service['percent']; ?>%; background-color: <?php echo htmlspecialchars($service['bar_color']); ?>;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Right Column: Real-Time Frontend Activity Feed -->
                <div class="col-lg-4">
                    <div class="feed-card overview-clickable" data-href="bookings_slot_management.php.php">
                        <div>
                            <div class="d-flex align-items-start justify-content-between gap-2 mb-1">
                                <div>
                                    <h2 class="card-heading d-flex align-items-center gap-2">
                                        <span class="status-dot"></span>
                                        <span>Real-Time Frontend Activity Feed</span>
                                    </h2>
                                    <p class="card-subtitle">Live: new booking requests, contact inquiries, patient accounts &amp; booking confirmations</p>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span id="activitySyncStatus" class="sync-time">Connecting to live activity...</span>
                                    <button type="button" id="clearActivityFeed" class="btn btn-sm btn-light border" title="Clear the visible feed; saved activity history is retained">Clear</button>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <input id="activitySearch" class="form-control form-control-sm" type="search" placeholder="Search users or activity" aria-label="Search activity" style="max-width:220px;">
                                <select id="activityActorFilter" class="form-select form-select-sm" aria-label="Filter activity by actor" style="max-width:150px;">
                                    <option value="all">All actors</option>
                                    <option value="user">Registered users</option>
                                    <option value="guest">Guests</option>
                                    <option value="admin">Admins</option>
                                </select>
                            </div>

                            <div id="activityFeedList">
                                <?php foreach ($activityFeed as $item): ?>
                                    <div class="feed-item" data-activity-id="<?php echo (int)$item['id']; ?>" data-actor-type="<?php echo htmlspecialchars($item['actor_type']); ?>">
                                        <div class="feed-icon-box" style="background-color: <?php echo htmlspecialchars($item['icon_bg']); ?>; color: <?php echo htmlspecialchars($item['icon_color']); ?>;">
                                            <i class="bi <?php echo htmlspecialchars($item['icon']); ?>"></i>
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <div class="feed-title-row">
                                                <span class="feed-title"><?php echo htmlspecialchars($item['title']); ?></span>
                                                <span class="feed-time"><?php echo htmlspecialchars($item['time']); ?></span>
                                            </div>
                                            <div class="feed-desc"><strong><?php echo htmlspecialchars($item['actor']); ?>:</strong> <?php echo htmlspecialchars($item['description']); ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="feed-footer">
                            <span class="sync-time">Monitoring all 5 frontend portals</span>
                            <details class="portal-links">
                                <summary>Manage All 5 Portals &rarr;</summary>
                                <nav class="portal-links-menu" aria-label="Admin portals">
                                    <a href="Actvity_Overview.php">Activity Overview</a>
                                    <a href="bookings_slot_management.php.php">Bookings &amp; Slot Management</a>
                                    <a href="registered_expectant_mothers.php">Registered Expectant Mothers</a>
                                    <a href="health_vaccines_cms.php">Health &amp; Vaccines CMS</a>
                                    <a href="patient_inquiries_faqs_clinic_info.php">Inquiries, FAQs &amp; Clinic Info</a>
                                </nav>
                            </details>
                        </div>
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
            const activityFeedList = document.getElementById('activityFeedList');

            if (sidebarToggle && sidebarMenu) {
                sidebarToggle.addEventListener('click', function () {
                    sidebarMenu.classList.toggle('show');
                });
            }

            const activitySearch = document.getElementById('activitySearch');
            const actorFilter = document.getElementById('activityActorFilter');
            const syncStatus = document.getElementById('activitySyncStatus');
            const clearFeedButton = document.getElementById('clearActivityFeed');
            const overviewLastUpdated = document.getElementById('overviewLastUpdated');
            const clearedThroughKey = 'rhuActivityFeedClearedThrough';
            let clearedThrough = Number(sessionStorage.getItem(clearedThroughKey) || 0);
            let newestActivityId = Math.max(0, ...[...(activityFeedList?.querySelectorAll('[data-activity-id]') || [])].map(item => Number(item.dataset.activityId) || 0));

            function filterActivityFeed() {
                const query = (activitySearch?.value || '').trim().toLowerCase();
                const actor = actorFilter?.value || 'all';
                activityFeedList?.querySelectorAll('.feed-item').forEach(item => {
                    const matchesText = !query || item.textContent.toLowerCase().includes(query);
                    const matchesActor = actor === 'all' || item.dataset.actorType === actor;
                    item.hidden = !matchesText || !matchesActor;
                });
            }

            activitySearch?.addEventListener('input', filterActivityFeed);
            actorFilter?.addEventListener('change', filterActivityFeed);

            clearFeedButton?.addEventListener('click', () => {
                if (activitySearch) activitySearch.value = '';
                if (actorFilter) actorFilter.value = 'all';
                clearedThrough = newestActivityId;
                sessionStorage.setItem(clearedThroughKey, String(clearedThrough));
                activityFeedList?.replaceChildren();
                if (activityFeedList) activityFeedList.textContent = 'Feed cleared. New activity will appear here.';
                if (syncStatus) syncStatus.textContent = 'Waiting for new activity';
            });

            function updateOverviewTime() {
                const time = new Date().toLocaleTimeString([], {hour: 'numeric', minute: '2-digit'});
                if (overviewLastUpdated) overviewLastUpdated.textContent = `Updated ${time}`;
            }

            async function refreshActivityFeed() {
                if (!activityFeedList) return;
                try {
                    const response = await fetch('../api/admin_activity.php', { credentials: 'same-origin', cache: 'no-store' });
                    const result = await response.json();
                    if (!response.ok || !result.ok) return;
                    newestActivityId = Math.max(newestActivityId, ...result.activities.map(item => Number(item.id) || 0));
                    const visibleActivities = result.activities.filter(item => Number(item.id) > clearedThrough);
                    activityFeedList.replaceChildren();
                    if (!visibleActivities.length) {
                        activityFeedList.textContent = clearedThrough > 0 ? 'Feed cleared. Waiting for new activity.' : 'No activity has been recorded yet.';
                        return;
                    }
                    visibleActivities.forEach(item => {
                        const row = document.createElement('div');
                        row.className = 'feed-item';
                        row.dataset.activityId = String(item.id);
                        row.dataset.actorType = item.actor_type;
                        const iconBox = document.createElement('div');
                        iconBox.className = 'feed-icon-box';
                        iconBox.style.backgroundColor = item.icon_bg;
                        iconBox.style.color = item.icon_color;
                        const icon = document.createElement('i');
                        icon.className = `bi ${item.icon}`;
                        iconBox.appendChild(icon);
                        const body = document.createElement('div');
                        body.className = 'flex-grow-1 min-w-0';
                        const titleRow = document.createElement('div');
                        titleRow.className = 'feed-title-row';
                        const title = document.createElement('span');
                        title.className = 'feed-title';
                        title.textContent = item.title;
                        const time = document.createElement('span');
                        time.className = 'feed-time';
                        time.textContent = item.time;
                        titleRow.append(title, time);
                        const description = document.createElement('div');
                        description.className = 'feed-desc';
                        const actor = document.createElement('strong');
                        actor.textContent = `${item.actor}: `;
                        description.append(actor, document.createTextNode(item.description));
                        body.append(titleRow, description);
                        row.append(iconBox, body);
                        activityFeedList.appendChild(row);
                    });
                    filterActivityFeed();
                    const time = new Date().toLocaleTimeString([], {hour:'numeric',minute:'2-digit'});
                    if (syncStatus) syncStatus.textContent = `Live | Updated ${time}`;
                    updateOverviewTime();
                } catch (_) {
                    if (syncStatus) syncStatus.textContent = 'Unable to refresh activity';
                }
            }

            refreshActivityFeed();
            window.setInterval(refreshActivityFeed, 15000);

            document.querySelectorAll('.overview-clickable[data-href]').forEach(function (panel) {
                panel.addEventListener('click', function (event) {
                    if (event.target.closest('a, button, input, select, summary, details')) return;
                    window.location.href = panel.dataset.href;
                });

                panel.setAttribute('role', 'link');
                panel.setAttribute('tabindex', '0');
                panel.addEventListener('keydown', function (event) {
                    if (event.target.closest('input, select, button, a, summary, details')) return;
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        window.location.href = panel.dataset.href;
                    }
                });
            });

        })();
    </script>
</body>
</html>


