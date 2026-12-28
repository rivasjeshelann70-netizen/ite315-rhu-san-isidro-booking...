<?php
require_once __DIR__ . '/database.php';
api_require_post();

$first = api_post('firstName', api_post('first_name'));
$last = api_post('lastName', api_post('last_name'));
$email = strtolower(api_post('email'));
$phone = api_post('phone');
$type = api_post('appointmentType', api_post('appointment_type'));
$date = api_post('appointmentDate', api_post('preferred_date'));
$slot = api_post('timeSlot', api_post('time_slot'));
$notes = api_post('notes');

if (
    $first === '' || $last === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $phone === '' || $type === '' || $slot === '' ||
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || strtotime($date) < strtotime(date('Y-m-d'))
) {
    api_json(['ok' => false, 'message' => 'Complete all required fields and choose a valid appointment date.'], 422);
}

if (!in_array($slot, ['Morning (8:00 AM - 12:00 PM)', 'Afternoon (1:00 PM - 4:00 PM)'], true)) {
    api_json(['ok' => false, 'message' => 'Choose a valid morning or afternoon time slot.'], 422);
}

try {
    $db = db_connect();
    $db->begin_transaction();

    $slotStmt = $db->prepare('SELECT morning_slots,afternoon_slots,schedule_status,assigned_nurse FROM clinic_date_slots WHERE slot_date=? LIMIT 1');
    $slotStmt->bind_param('s', $date);
    $slotStmt->execute();
    $slotRecord = $slotStmt->get_result()->fetch_assoc();

    $morningCapacity = $slotRecord ? (int)$slotRecord['morning_slots'] : 5;
    $afternoonCapacity = $slotRecord ? (int)$slotRecord['afternoon_slots'] : 5;
    $scheduleStatus = $slotRecord ? $slotRecord['schedule_status'] : 'Open';

    if ($slotRecord && in_array($scheduleStatus, ['Full', 'Closed'], true)) {
        $db->rollback();
        api_json(['ok' => false, 'message' => 'This date is no longer available for booking.'], 409);
    }

    $countStmt = $db->prepare("SELECT COUNT(*) AS total FROM appointments WHERE appointment_date=? AND time_slot LIKE CONCAT(?, '%') AND status IN ('Pending','Confirmed')");
    $countSlot = str_starts_with($slot, 'Morning') ? 'Morning' : 'Afternoon';
    $countStmt->bind_param('ss', $date, $countSlot);
    $countStmt->execute();
    $booked = (int)$countStmt->get_result()->fetch_assoc()['total'];

    $remaining = str_starts_with($slot, 'Morning') ? $morningCapacity - $booked : $afternoonCapacity - $booked;
    if ($remaining < 1) {
        $db->rollback();
        api_json(['ok' => false, 'message' => 'That time slot is full. Please select another date or shift.'], 409);
    }

    $duplicateStmt = $db->prepare("SELECT id FROM appointments WHERE email=? AND appointment_date=? AND time_slot=? AND status IN ('Pending','Confirmed') LIMIT 1");
    $duplicateStmt->bind_param('sss', $email, $date, $slot);
    $duplicateStmt->execute();
    if ($duplicateStmt->get_result()->num_rows > 0) {
        $db->rollback();
        api_json(['ok' => false, 'message' => 'You already have a pending or confirmed booking for this date and time.'], 409);
    }

    $uid = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    $patientId = null;

    if ($uid) {
        $patientStmt = $db->prepare('SELECT id FROM patients WHERE user_id=? LIMIT 1');
        $patientStmt->bind_param('i', $uid);
        $patientStmt->execute();
        $patient = $patientStmt->get_result()->fetch_assoc();
        if ($patient) {
            $patientId = (int)$patient['id'];
        } else {
            $code = 'PT-' . str_pad((string)$uid, 7, '0', STR_PAD_LEFT);
            $patientInsert = $db->prepare("INSERT INTO patients(user_id,patient_code,first_name,last_name,email,phone,risk_status) VALUES(?,?,?,?,?,?,'Low Risk')");
            $patientInsert->bind_param('isssss', $uid, $code, $first, $last, $email, $phone);
            $patientInsert->execute();
            $patientId = (int)$patientInsert->insert_id;
        }
    } else {
        $patientLookup = $db->prepare('SELECT id FROM patients WHERE email=? LIMIT 1');
        $patientLookup->bind_param('s', $email);
        $patientLookup->execute();
        $patient = $patientLookup->get_result()->fetch_assoc();
        if ($patient) {
            $patientId = (int)$patient['id'];
        } else {
            $code = 'PT-' . date('ymdHis') . random_int(10, 99);
            $patientInsert = $db->prepare("INSERT INTO patients(patient_code,first_name,last_name,email,phone,risk_status) VALUES(?,?,?,?,?,'Low Risk')");
            $patientInsert->bind_param('sssss', $code, $first, $last, $email, $phone);
            $patientInsert->execute();
            $patientId = (int)$patientInsert->insert_id;
        }
    }

    if ($patientId) {
        $insert = $db->prepare("INSERT INTO appointments(user_id,patient_id,first_name,last_name,email,phone,appointment_type,appointment_date,time_slot,notes,status) VALUES(?,?,?,?,?,?,?,?,?,?,'Pending')");
        $insert->bind_param('iissssssss', $uid, $patientId, $first, $last, $email, $phone, $type, $date, $slot, $notes);
    } else {
        $insert = $db->prepare("INSERT INTO appointments(user_id,first_name,last_name,email,phone,appointment_type,appointment_date,time_slot,notes,status) VALUES(?,?,?,?,?,?,?,?,?,'Pending')");
        $insert->bind_param('issssssss', $uid, $first, $last, $email, $phone, $type, $date, $slot, $notes);
    }
    $insert->execute();
    $id = (int)$insert->insert_id;

    $db->commit();
    $bookingReference = 'BK-' . date('Y', strtotime($date)) . '-' . str_pad((string)$id, 3, '0', STR_PAD_LEFT);
    log_activity('booking_created', 'New booking request ' . $bookingReference . ' by ' . $first . ' ' . $last . ' on ' . $date . ' (' . $countSlot . ')', $uid);
    api_json(['ok' => true, 'message' => 'Appointment request submitted successfully.', 'booking_id' => $id]);
} catch (Throwable $e) {
    if (isset($db)) {
        $db->rollback();
    }
    api_json(['ok' => false, 'message' => 'Unable to save appointment.'], 500);
}
