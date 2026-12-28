<?php
require_once __DIR__ . '/database.php';
api_require_admin();

try {
    $db = db_connect();
    $rows = $db->query("SELECT al.id,al.actor_type,al.action,al.details,al.created_at,CONCAT(u.first_name,' ',u.last_name) AS user_name FROM activity_logs al LEFT JOIN users u ON u.id=al.user_id WHERE al.action IN ('booking_created','contact_message_sent','account_created') OR (al.action='appointment_status_changed' AND (al.details LIKE '%changed to Confirmed%' OR al.details LIKE 'Booking confirmed BK-%')) ORDER BY al.created_at DESC,al.id DESC LIMIT 100");
    $activities = [];

    while ($row = $rows->fetch_assoc()) {
        $action = strtolower($row['action']);
        $description = $row['details'] ?: 'Recorded system activity.';
        if (in_array($action, ['booking_created', 'appointment_status_changed'], true) && preg_match('/Appointment #(\d+)/', $description, $match)) {
            $appointmentId = (int)$match[1];
            $dateStmt = $db->prepare('SELECT appointment_date FROM appointments WHERE id=? LIMIT 1');
            $dateStmt->bind_param('i', $appointmentId);
            $dateStmt->execute();
            $appointment = $dateStmt->get_result()->fetch_assoc();
            if ($appointment) {
                $reference = 'BK-' . date('Y', strtotime($appointment['appointment_date'])) . '-' . str_pad((string)$appointmentId, 3, '0', STR_PAD_LEFT);
                $description = str_replace('Appointment #' . $appointmentId, $reference, $description);
            }
        }
        $icon = 'bi-clock-history'; $iconBg = '#f3e8ff'; $iconColor = '#7c3aed';
        if (strpos($action, 'booking') !== false || strpos($action, 'appointment') !== false) { $icon='bi-calendar-plus'; $iconBg='#fce7f3'; $iconColor='#be185d'; }
        elseif (strpos($action, 'account') !== false || strpos($action, 'login') !== false) { $icon='bi-person-plus'; $iconBg='#dcfce7'; $iconColor='#16a34a'; }
        elseif (strpos($action, 'contact') !== false || strpos($action, 'message') !== false) { $icon='bi-chat-left-text'; $iconBg='#e0f2fe'; $iconColor='#0284c7'; }
        elseif (strpos($action, 'confirm') !== false || strpos($action, 'complete') !== false) { $icon='bi-check2-circle'; $iconBg='#ede9fe'; $iconColor='#7c3aed'; }

        $seconds = max(0, time() - strtotime($row['created_at']));
        if ($seconds < 60) $time = 'Just now';
        elseif ($seconds < 3600) $time = floor($seconds / 60) . ' mins ago';
        elseif ($seconds < 86400) $time = floor($seconds / 3600) . ' hours ago';
        else $time = floor($seconds / 86400) . ' days ago';

        $activities[] = [
            'id' => (int)$row['id'],
            'actor_type' => $row['actor_type'],
            'actor' => $row['actor_type'] === 'user' ? ($row['user_name'] ?: 'Registered user') : ($row['actor_type'] === 'admin' ? 'Administrator' : 'Guest'),
            'title' => [
                'booking_created' => 'New Booking Request',
                'contact_message_sent' => 'New Contact Us Inquiry',
                'account_created' => 'New Patient Account Created',
                'appointment_status_changed' => 'Booking Confirmed',
            ][$row['action']] ?? ucwords(str_replace('_', ' ', $row['action'])),
            'description' => $description,
            'time' => $time,
            'icon' => $icon,
            'icon_bg' => $iconBg,
            'icon_color' => $iconColor,
        ];
    }

    api_json(['ok' => true, 'activities' => $activities]);
} catch (Throwable $e) {
    api_json(['ok' => false, 'message' => 'Unable to load recent activity.'], 500);
}
