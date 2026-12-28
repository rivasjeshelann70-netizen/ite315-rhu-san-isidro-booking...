<?php
require_once __DIR__ . '/../includes/config.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $server = new mysqli(DB_HOST, DB_USER, DB_PASS);
    if ($server->connect_error) throw new RuntimeException($server->connect_error);
    $server->set_charset('utf8mb4');
    $server->query('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $server->select_db(DB_NAME);
    $schema = [
        "CREATE TABLE IF NOT EXISTS users (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, email VARCHAR(190) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)",
        "CREATE TABLE IF NOT EXISTS activity_logs (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NULL, actor_type ENUM('user','admin','guest') NOT NULL DEFAULT 'guest', action VARCHAR(100) NOT NULL, details VARCHAR(255) NULL, ip_address VARCHAR(45) NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX idx_activity_created (created_at), INDEX idx_activity_user (user_id), CONSTRAINT fk_activity_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL)",
        "CREATE TABLE IF NOT EXISTS admin_users (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, username VARCHAR(100) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, full_name VARCHAR(150) NOT NULL, role VARCHAR(100) NOT NULL DEFAULT 'Administrator', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)",
        "CREATE TABLE IF NOT EXISTS patients (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NULL, patient_code VARCHAR(20) NULL UNIQUE, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, email VARCHAR(190) NULL, phone VARCHAR(30) NULL, address VARCHAR(255) NULL, gestational_weeks INT UNSIGNED NULL, edd DATE NULL, risk_status VARCHAR(100) NULL DEFAULT 'Low Risk', immunization_status VARCHAR(255) NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX idx_patient_name (last_name,first_name), CONSTRAINT fk_patients_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL)",
        "CREATE TABLE IF NOT EXISTS appointments (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NULL, patient_id INT UNSIGNED NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, email VARCHAR(190) NULL, phone VARCHAR(30) NULL, appointment_type VARCHAR(100) NOT NULL, appointment_date DATE NOT NULL, time_slot VARCHAR(100) NOT NULL, notes TEXT NULL, status ENUM('Pending','Confirmed','Completed','Cancelled') NOT NULL DEFAULT 'Pending', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX idx_appointment_date (appointment_date), INDEX idx_appointment_status (status), CONSTRAINT fk_appointments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL, CONSTRAINT fk_appointments_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE SET NULL)",
        "CREATE TABLE IF NOT EXISTS checkup_schedules (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, day_name VARCHAR(20) NOT NULL UNIQUE, time_window VARCHAR(100) NOT NULL, booked INT UNSIGNED NOT NULL DEFAULT 0, max_capacity INT UNSIGNED NOT NULL DEFAULT 15, slots_left INT UNSIGNED NOT NULL DEFAULT 15, status VARCHAR(50) NOT NULL DEFAULT 'Open for Booking', updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)",
        "CREATE TABLE IF NOT EXISTS messages (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(150) NOT NULL, email VARCHAR(190) NOT NULL, phone VARCHAR(30) NULL, subject VARCHAR(150) NOT NULL, message TEXT NOT NULL, status ENUM('Unread','Resolved') NOT NULL DEFAULT 'Unread', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)",
        "CREATE TABLE IF NOT EXISTS health_resources (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, title VARCHAR(180) NOT NULL, description TEXT NOT NULL, content TEXT NOT NULL, category VARCHAR(100) NOT NULL DEFAULT 'General', is_published TINYINT(1) NOT NULL DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)",
        "CREATE TABLE IF NOT EXISTS health_tips (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, title VARCHAR(120) NOT NULL, content TEXT NOT NULL, is_active TINYINT(1) NOT NULL DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)",
        "CREATE TABLE IF NOT EXISTS health_immunizations (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, vaccine VARCHAR(150) NOT NULL, recommended_week VARCHAR(120) NOT NULL, purpose TEXT NOT NULL, is_active TINYINT(1) NOT NULL DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)",
        "CREATE TABLE IF NOT EXISTS faqs (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, question VARCHAR(255) NOT NULL, answer TEXT NOT NULL, is_published TINYINT(1) NOT NULL DEFAULT 1, sort_order INT NOT NULL DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)",
        "CREATE TABLE IF NOT EXISTS clinic_settings (setting_key VARCHAR(100) PRIMARY KEY, setting_value TEXT NOT NULL, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)",
        "CREATE TABLE IF NOT EXISTS clinic_date_slots (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, slot_date DATE NOT NULL UNIQUE, morning_slots INT UNSIGNED NOT NULL DEFAULT 0, afternoon_slots INT UNSIGNED NOT NULL DEFAULT 0, schedule_status ENUM('Open','Full','Closed') NOT NULL DEFAULT 'Open', assigned_nurse VARCHAR(255) NULL, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP)",
        "CREATE TABLE IF NOT EXISTS clinic_nurses (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, nurse_name VARCHAR(255) NOT NULL UNIQUE, is_active TINYINT(1) NOT NULL DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)"
    ];
    foreach ($schema as $sql) if (!$server->query($sql)) throw new RuntimeException($server->error);

    $adminHash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $server->prepare("INSERT IGNORE INTO admin_users (username,password_hash,full_name,role) VALUES ('admin',?,'RHU Administrator','Administrator')");
    $stmt->bind_param('s', $adminHash); $stmt->execute();

    $seed = [
        "INSERT IGNORE INTO checkup_schedules(day_name,time_window,booked,max_capacity,slots_left) VALUES ('Monday','8:00 AM - 12:00 PM',0,15,15),('Tuesday','8:00 AM - 12:00 PM',0,15,15),('Wednesday','8:00 AM - 12:00 PM',0,15,15),('Thursday','8:00 AM - 12:00 PM',0,15,15),('Friday','8:00 AM - 12:00 PM',0,15,15)",
        "INSERT INTO health_resources(title,description,content,category) SELECT 'Pregnancy Nutrition Guide','Nutrition guidance during pregnancy','Choose balanced meals, drink enough water, and discuss vitamins with your healthcare provider.','Nutrition' WHERE NOT EXISTS (SELECT 1 FROM health_resources)",
        "INSERT INTO health_resources(title,description,content,category) SELECT 'Prenatal Immunization Schedule','Recommended maternal vaccines','Ask RHU San Isidro which vaccines are recommended for your pregnancy and when to receive them.','Immunization' WHERE NOT EXISTS (SELECT 1 FROM health_resources WHERE title='Prenatal Immunization Schedule')",
        "INSERT INTO health_resources(title,description,content,category) SELECT 'Safe Exercise During Pregnancy','Gentle activity and pregnancy safety','Walking and gentle stretching may support wellness. Follow advice from your healthcare provider.','Exercise' WHERE NOT EXISTS (SELECT 1 FROM health_resources WHERE title='Safe Exercise During Pregnancy')",
        "INSERT INTO health_tips(title,content) SELECT 'Regular Checkups','Attend prenatal visits to monitor your health and your baby.' WHERE NOT EXISTS (SELECT 1 FROM health_tips)",
        "INSERT INTO health_tips(title,content) SELECT 'Hydration','Drink water regularly and ask your healthcare provider about your personal needs.' WHERE NOT EXISTS (SELECT 1 FROM health_tips WHERE title='Hydration')",
        "INSERT INTO health_tips(title,content) SELECT 'Rest','Prioritize sleep and rest, and discuss concerns with your care team.' WHERE NOT EXISTS (SELECT 1 FROM health_tips WHERE title='Rest')",
        "INSERT INTO health_immunizations(vaccine,recommended_week,purpose) SELECT 'Tetanus Toxoid','As recommended by your healthcare provider','Helps prevent maternal and neonatal tetanus.' WHERE NOT EXISTS (SELECT 1 FROM health_immunizations)",
        "INSERT INTO health_immunizations(vaccine,recommended_week,purpose) SELECT 'Influenza Vaccine','As recommended by your healthcare provider','Helps reduce the risk of influenza complications.' WHERE NOT EXISTS (SELECT 1 FROM health_immunizations WHERE vaccine='Influenza Vaccine')",
        "INSERT INTO health_immunizations(vaccine,recommended_week,purpose) SELECT 'COVID-19 Vaccine','As recommended by your healthcare provider','Ask your provider about current recommendations during pregnancy.' WHERE NOT EXISTS (SELECT 1 FROM health_immunizations WHERE vaccine='COVID-19 Vaccine')",
        "INSERT INTO faqs(question,answer,sort_order) SELECT 'Do I need a referral for an appointment?','No referral is required for standard prenatal checkups and consultations.',1 WHERE NOT EXISTS (SELECT 1 FROM faqs)",
        "INSERT INTO faqs(question,answer,sort_order) SELECT 'Can I reschedule my booking?','Contact the clinic as early as possible before your appointment to request a new time.',2 WHERE NOT EXISTS (SELECT 1 FROM faqs WHERE question='Can I reschedule my booking?')",
        "INSERT INTO faqs(question,answer,sort_order) SELECT 'Are your services free or discounted?','Please contact RHU San Isidro to confirm the cost and eligibility for each service.',3 WHERE NOT EXISTS (SELECT 1 FROM faqs WHERE question='Are your services free or discounted?')",
        "INSERT IGNORE INTO clinic_settings(setting_key,setting_value) VALUES ('hotline','09564218661'),('emergency','0947-634-9797'),('email','info@pregnancyhealthcare.com'),('address','San Isidro, Surigao del Norte 8440'),('hours','Monday-Friday, 8:00 AM-5:00 PM')",
        "INSERT IGNORE INTO clinic_nurses(nurse_name,is_active) VALUES ('Nurse Maria Clara Santos, RN - Maternal Care Specialist',1),('Nurse Angela Reyes, RN - Prenatal & Immunization Nurse',1),('Midwife Elena Cruz, RM - Maternal Health Midwife',1)"
    ];
    foreach ($seed as $sql) if (!$server->query($sql)) throw new RuntimeException($server->error);
    echo json_encode(['ok'=>true,'message'=>'Database tables and starter content are ready.','admin_username'=>'admin','admin_password'=>'admin123']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok'=>false,'message'=>'Database installation failed. Check MySQL and the configured database credentials.']);
}
