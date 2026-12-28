<?php
require_once __DIR__ . '/database.php';

try {
    $db = db_connect();
    $month = (int)($_GET['month'] ?? 12);
    $year = (int)($_GET['year'] ?? 2026);
    if ($month < 1 || $month > 12) $month = 12;
    if ($year < 2020 || $year > 2100) $year = (int)date('Y');

    $start = sprintf('%04d-%02d-01', $year, $month);
    $end = date('Y-m-t', strtotime($start));
    $stmt = $db->prepare('SELECT slot_date,morning_slots,afternoon_slots,schedule_status,assigned_nurse FROM clinic_date_slots WHERE slot_date BETWEEN ? AND ? ORDER BY slot_date');
    $stmt->bind_param('ss', $start, $end);
    $stmt->execute();
    $records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $slots = [];
    foreach ($records as $record) {
        $date = $record['slot_date'];
        $morningCapacity = (int)$record['morning_slots'];
        $afternoonCapacity = (int)$record['afternoon_slots'];

        $morningCount = $db->prepare("SELECT COUNT(*) AS total FROM appointments WHERE appointment_date=? AND time_slot LIKE 'Morning%' AND status IN ('Pending','Confirmed')");
        $morningCount->bind_param('s', $date); $morningCount->execute();
        $morningBooked = (int)$morningCount->get_result()->fetch_assoc()['total'];

        $afternoonCount = $db->prepare("SELECT COUNT(*) AS total FROM appointments WHERE appointment_date=? AND time_slot LIKE 'Afternoon%' AND status IN ('Pending','Confirmed')");
        $afternoonCount->bind_param('s', $date); $afternoonCount->execute();
        $afternoonBooked = (int)$afternoonCount->get_result()->fetch_assoc()['total'];

        if ($record['schedule_status'] === 'Closed' || $record['schedule_status'] === 'Full') {
            $morningRemaining = 0;
            $afternoonRemaining = 0;
        } else {
            $morningRemaining = max(0, $morningCapacity - $morningBooked);
            $afternoonRemaining = max(0, $afternoonCapacity - $afternoonBooked);
        }

        $record['morning_capacity'] = $morningCapacity;
        $record['afternoon_capacity'] = $afternoonCapacity;
        $record['morning_booked'] = $morningBooked;
        $record['afternoon_booked'] = $afternoonBooked;
        $record['morning_slots'] = $morningRemaining;
        $record['afternoon_slots'] = $afternoonRemaining;
        $slots[] = $record;
    }

    api_json(['ok' => true, 'slots' => $slots]);
} catch (Throwable $e) {
    api_json(['ok' => false, 'message' => 'Unable to load clinic availability.'], 500);
}
