<?php
require_once __DIR__ . '/database.php';
api_require_admin();

try {
    $db = db_connect();

    $fetchAll = function ($sql) use ($db) {
        $result = $db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    };

    $count = function ($table) use ($db) {
        $table = preg_replace('/[^a-z_]/', '', strtolower($table));
        $row = $db->query("SELECT COUNT(*) AS total FROM `{$table}`")->fetch_assoc();
        return (int)($row['total'] ?? 0);
    };

    $settings = [];
    $result = $db->query('SELECT setting_key, setting_value FROM clinic_settings');
    if ($result) {
        while ($row = $result->fetch_assoc()) $settings[$row['setting_key']] = $row['setting_value'];
    }

    api_json([
        'ok' => true,
        'stats' => [
            'bookings_today' => (int)$db->query("SELECT COUNT(*) total FROM appointments WHERE appointment_date=CURDATE()")->fetch_assoc()['total'],
            'pending_approvals' => (int)$db->query("SELECT COUNT(*) total FROM appointments WHERE status='Pending'")->fetch_assoc()['total'],
            'patients' => $count('patients'),
            'unread_inquiries' => (int)$db->query("SELECT COUNT(*) total FROM messages WHERE status='Unread'")->fetch_assoc()['total'],
            'users' => $count('users'),
            'appointments' => $count('appointments')
        ],
        'appointments' => $fetchAll("SELECT id,first_name,last_name,email,phone,appointment_type,appointment_date,time_slot,notes,status,created_at FROM appointments ORDER BY appointment_date DESC,id DESC LIMIT 200"),
        'users' => $fetchAll("SELECT id,first_name,last_name,email,created_at FROM users ORDER BY id DESC"),
        'patients' => $fetchAll("SELECT id,user_id,patient_code,first_name,last_name,email,phone,address,gestational_weeks,risk_status,created_at FROM patients ORDER BY id DESC"),
        'messages' => $fetchAll("SELECT id,full_name,email,phone,subject,message,status,created_at FROM messages ORDER BY id DESC"),
        'resources' => $fetchAll("SELECT id,title,description,content,category,is_published,created_at,updated_at FROM health_resources ORDER BY id DESC"),
        'tips' => $fetchAll("SELECT id,title,content,is_active,created_at FROM health_tips ORDER BY id DESC"),
        'immunizations' => $fetchAll("SELECT id,vaccine,recommended_week,purpose,is_active,created_at FROM health_immunizations ORDER BY id DESC"),
        'faqs' => $fetchAll("SELECT id,question,answer,is_published,sort_order FROM faqs ORDER BY sort_order,id"),
        'settings' => $settings,
        'activities' => $fetchAll("SELECT id,actor_type,action,details,ip_address,created_at FROM activity_logs ORDER BY id DESC LIMIT 100")
    ]);
} catch (Throwable $e) {
    api_json(['ok' => false, 'message' => 'Unable to load database information. Run api/install.php first.'], 500);
}
