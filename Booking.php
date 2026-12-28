<?php
// RHU San Isidro - Pregnant Healthcare Booking
// Save as: C:\xampp\htdocs\rhu-booking\booking.php
require_once __DIR__ . '/../includes/db.php';
log_activity('page_view', 'Viewed appointment booking page');

$bookingUser = null;
if (!empty($_SESSION['user_id'])) {
    $db = db_connect();
    $userId = (int)$_SESSION['user_id'];
    $userQuery = $db->prepare('SELECT first_name,last_name,email FROM users WHERE id=?');
    $userQuery->bind_param('i', $userId); $userQuery->execute(); $bookingUser = $userQuery->get_result()->fetch_assoc();
}

$pageTitle = "RHU San Isidro - Pregnant Healthcare Booking";
$defaultDateLabel = "Wed, Dec 2, 2026 — 10 total slots available";
$connectedDate = "Wed, Dec 2, 2026";
$assignedNurse = "Nurse Maria Clara Santos, RN — Maternal Care Specialist";

$calendarWeeks = [
    [
        ["day" => "1", "label" => "10 left", "cls" => "cal-selected"],
        ["day" => "2", "label" => "10 left", "cls" => "cal-avail"],
        ["day" => "3", "label" => "Full", "cls" => "cal-full"],
        ["day" => "4", "label" => "10 left", "cls" => "cal-avail"],
        ["day" => "5", "label" => "10 left", "cls" => "cal-avail"],
        ["day" => "6", "label" => "2 left", "cls" => "cal-limited"],
        ["day" => "", "label" => "Closed", "cls" => "cal-closed"],
    ],
    [
        ["day" => "7", "label" => "Full", "cls" => "cal-full"],
        ["day" => "8", "label" => "2 left", "cls" => "cal-limited"],
        ["day" => "9", "label" => "10 left", "cls" => "cal-avail"],
        ["day" => "10", "label" => "Full", "cls" => "cal-full"],
        ["day" => "11", "label" => "10 left", "cls" => "cal-avail"],
        ["day" => "12", "label" => "10 left", "cls" => "cal-avail"],
        ["day" => "", "label" => "Closed", "cls" => "cal-closed"],
    ],
    [
        ["day" => "14", "label" => "Full", "cls" => "cal-full"],
        ["day" => "15", "label" => "2 left", "cls" => "cal-limited"],
        ["day" => "16", "label" => "10 left", "cls" => "cal-avail"],
        ["day" => "17", "label" => "10 left", "cls" => "cal-avail"],
        ["day" => "18", "label" => "10 left", "cls" => "cal-avail"],
        ["day" => "19", "label" => "10 left", "cls" => "cal-avail"],
        ["day" => "", "label" => "Closed", "cls" => "cal-closed"],
    ],
    [
        ["day" => "21", "label" => "Full", "cls" => "cal-full"],
        ["day" => "22", "label" => "10 left", "cls" => "cal-avail"],
        ["day" => "23", "label" => "10 left", "cls" => "cal-avail"],
        ["day" => "24", "label" => "10 left", "cls" => "cal-avail"],
        ["day" => "25", "label" => "2 left", "cls" => "cal-limited"],
        ["day" => "26", "label" => "2 left", "cls" => "cal-limited"],
        ["day" => "", "label" => "Closed", "cls" => "cal-closed"],
    ],
    [
        ["day" => "28", "label" => "Full", "cls" => "cal-full"],
        ["day" => "29", "label" => "10 left", "cls" => "cal-avail"],
        ["day" => "30", "label" => "2 left", "cls" => "cal-limited"],
        ["day" => "31", "label" => "Full", "cls" => "cal-full"],
        ["day" => "", "label" => "", "cls" => "cal-empty"],
        ["day" => "", "label" => "", "cls" => "cal-empty"],
        ["day" => "", "label" => "", "cls" => "cal-empty"],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- External custom CSS -->
    <link rel="stylesheet" href="../css/Booking.css?v=20261201">

    <style>
        :root {
            --header-bg: #D98C9F;
            --page-bg: #F6F2F3;
            --card-bg: #FFFFFF;
            --footer-bg: #B46A7A;
            --accent-mauve: #A45C6C;
            --accent-mauve-hover: #8F4B5A;
            --badge-bg: #F8DCE2;
            --text-dark: #222222;
            --text-muted: #6C757D;
            --border-light: #E3D9DC;

            --avail-bg: #DCF6EC;
            --avail-dot: #19A974;
            --avail-text: #147A54;

            --limited-bg: #FFF2C6;
            --limited-dot: #F59F00;
            --limited-text: #A86800;

            --full-bg: #FFE2E2;
            --full-dot: #E03131;
            --full-text: #C92A2A;

            --selected-bg: #6C47B6;
            --selected-text: #FFFFFF;

            --closed-bg: #F1F3F5;
            --closed-text: #868E96;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: var(--page-bg);
            color: var(--text-dark);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 14px;
        }

        /* Header Bar */
        .rhu-navbar {
            background-color: var(--header-bg);
            padding: 10px 28px;
            border-bottom: 1px solid #DEC2C7;
        }

        .brand-lockup {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-dark);
        }

        .brand-icon-img {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #C99FA8;
            background-color: #FFFFFF;
        }

        .brand-title {
            font-size: 14px;
            font-weight: 600;
            line-height: 1.2;
            color: #1F1F1F;
        }

        .brand-subtitle {
            font-size: 12px;
            font-weight: 400;
            line-height: 1.2;
            color: #2D2D2D;
        }

        .rhu-nav-link {
            color: #222222;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            padding: 6px 12px;
        }

        .rhu-nav-link:hover {
            color: var(--accent-mauve-hover);
        }

        .btn-book-now {
            background-color: var(--accent-mauve);
            color: #FFFFFF;
            border: none;
            border-radius: 6px;
            padding: 7px 18px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
        }

        .btn-book-now:hover {
            background-color: var(--accent-mauve-hover);
            color: #FFFFFF;
        }

        .profile-link {
            color: #222222;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        /* Main Container */
        .booking-main-wrapper {
            padding: 28px 15px 44px 15px;
        }

        .booking-card {
            max-width: 700px;
            margin: 0 auto;
            background-color: var(--card-bg);
            border: 1px solid var(--border-light);
            border-radius: 8px;
            padding: 24px 26px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        }

        .card-top-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
        }

        .card-top-brand img {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            object-fit: cover;
        }

        .card-top-brand .title {
            font-size: 11px;
            font-weight: 600;
            color: #222222;
            line-height: 1.15;
        }

        .card-top-brand .subtitle {
            font-size: 10.5px;
            color: #333333;
            line-height: 1.15;
        }

        .section-heading {
            font-size: 14px;
            font-weight: 600;
            color: #222222;
            margin-top: 14px;
            margin-bottom: 10px;
        }

        .form-label-custom {
            font-size: 12px;
            font-weight: 500;
            color: #2B2B2B;
            margin-bottom: 4px;
        }

        .form-control-custom,
        .form-select-custom {
            font-size: 12.5px;
            padding: 7px 10px;
            border: 1px solid #D5D9DD;
            border-radius: 5px;
            color: #333333;
            background-color: #FFFFFF;
        }

        .form-control-custom::placeholder {
            color: #8C939A;
            font-size: 12px;
        }

        .form-control-custom:focus,
        .form-select-custom:focus {
            border-color: var(--accent-mauve);
            box-shadow: 0 0 0 0.15rem rgba(164, 92, 108, 0.18);
        }

        .slots-pill {
            background-color: var(--badge-bg);
            color: var(--accent-mauve-hover);
            font-size: 11px;
            font-weight: 600;
            padding: 2px 9px;
            border-radius: 999px;
        }

        .date-selector-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid #C9CFD4;
            border-radius: 5px;
            padding: 7px 11px;
            font-size: 12.5px;
            color: #222222;
            background-color: #FFFFFF;
        }

        /* Calendar Matrix */
        .calendar-box {
            border: 1px solid #E2E5E9;
            border-radius: 6px;
            padding: 12px;
            margin-top: 10px;
            margin-bottom: 16px;
            background-color: #FFFFFF;
        }

        .calendar-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
        }

        .calendar-nav-btn {
            width: 24px;
            height: 24px;
            border: 1px solid #DCE0E5;
            background: #FFFFFF;
            border-radius: 4px;
            font-size: 12px;
            line-height: 1;
            color: #495057;
            padding: 0;
        }

        .calendar-select {
            font-size: 11.5px;
            padding: 3px 8px;
            border: 1px solid #DCE0E5;
            border-radius: 4px;
            background-color: #FFFFFF;
            color: #212529;
        }

        .calendar-legend {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 11px;
            color: #495057;
            padding: 6px 0 10px 0;
        }

        .legend-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            margin-right: 4px;
        }

        .cal-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 5px;
            text-align: center;
        }

        .cal-day-header {
            font-size: 11px;
            font-weight: 600;
            color: #495057;
            padding-bottom: 4px;
        }

        .cal-cell {
            border-radius: 5px;
            padding: 5px 3px;
            min-height: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            line-height: 1.15;
            border: 1px solid transparent;
        }

        .cal-cell .day-num {
            font-size: 11.5px;
            font-weight: 600;
        }

        .cal-cell .day-sub {
            font-size: 9.5px;
            font-weight: 500;
            margin-top: 2px;
        }

        .cal-avail {
            background-color: var(--avail-bg);
            color: var(--avail-text);
            border-color: #BDEBD9;
        }

        .cal-limited {
            background-color: var(--limited-bg);
            color: var(--limited-text);
            border-color: #FDE39E;
        }

        .cal-full {
            background-color: var(--full-bg);
            color: var(--full-text);
            border-color: #FFC9C9;
        }

        .cal-selected {
            background-color: var(--selected-bg);
            color: var(--selected-text);
            border-color: #563599;
        }

        .cal-closed {
            background-color: var(--closed-bg);
            color: var(--closed-text);
            border-color: #E9ECEF;
        }

        /* Session Cards */
        .session-card {
            border: 1px solid #E2E5E9;
            border-radius: 6px;
            padding: 10px 12px;
            background-color: #FFFFFF;
        }

        .session-label {
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.4px;
            color: #343A40;
            text-transform: uppercase;
            margin-bottom: 6px;
            display: block;
        }

        .slot-left-badge {
            background-color: #E6F8F0;
            color: #158057;
            font-size: 10.5px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 4px;
            white-space: nowrap;
        }

        .readonly-info-box {
            background-color: #F8F9FA;
            border: 1px solid #DEE2E6;
            border-radius: 5px;
            padding: 7px 11px;
            font-size: 12.5px;
            color: #343A40;
        }

        .btn-submit-booking {
            background-color: var(--accent-mauve);
            color: #FFFFFF;
            border: none;
            border-radius: 5px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 500;
            width: 100%;
            margin-top: 14px;
        }

        .btn-submit-booking:hover {
            background-color: var(--accent-mauve-hover);
            color: #FFFFFF;
        }

        /* Footer */
        .site-footer {
            background-color: var(--footer-bg);
            color: #FFFFFF;
        }

        .site-footer h2 {
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.3px;
            margin-bottom: 12px;
        }

        .site-footer p,
        .site-footer a {
            color: #FFFFFF;
        }

        .site-footer a {
            display: block;
            margin-bottom: 6px;
            text-decoration: none;
        }

        .social-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .social-links a {
            display: inline-flex;
            margin: 0;
        }

        .social-links img {
            width: 32px;
            height: 32px;
            object-fit: contain;
        }

        .site-footer hr {
            border-color: rgba(255, 255, 255, 0.55);
            opacity: 1;
            margin-top: 24px;
        }

        .site-footer .copyright {
            text-align: center;
            font-size: 11px;
            margin: 12px 0 0;
        }

        @media (max-width: 767.98px) {
            .rhu-navbar {
                padding: 10px 14px;
            }

            .booking-card {
                padding: 18px 16px;
            }

            .rhu-footer {
                padding: 28px 18px 16px 18px;
            }
        }

        .brand-lockup,
        .brand-title,
        .brand-subtitle,
        .rhu-nav-link,
        .profile-link {
            color: #FFFFFF !important;
        }
    </style>
</head>
<body>

    <header>
        <nav class="navbar navbar-expand-lg rhu-navbar">
            <div class="container-fluid px-0">
                <a class="brand-lockup" href="home.php">
                    <img src="../assets/icons/logo%20(2).png" alt="RHU San Isidro Logo" class="brand-icon-img">
                    <div>
                        <div class="brand-title">RHU San Isidro</div>
                        <div class="brand-subtitle">Pregnant Healthcare Booking</div>
                    </div>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#rhuNavCollapse" aria-controls="rhuNavCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="rhuNavCollapse">
                    <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-1">
                        <li class="nav-item">
                            <a class="rhu-nav-link" href="home.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="rhu-nav-link" href="Health_Resources.php">Health Resorces</a>
                        </li>
                        <li class="nav-item">
                            <a class="rhu-nav-link" href="contact.php">Contact</a>
                        </li>
                         <li class="nav-item">
                            <a class="rhu-nav-link" href="information.php">info</a>
                        </li>
                    </ul>

                    <div class="d-flex align-items-center gap-3 mt-2 mt-lg-0">
                        <a href="Booking.php" class="btn-book-now">Book Now</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main id="booking-form" class="booking-main-wrapper">
        <div class="booking-card">
            <div class="card-top-brand">
                <img src="../assets/icons/logo%20(2).png" alt="RHU Badge">
                <div>
                    <div class="title">RHU San Isidro</div>
                    <div class="subtitle">Pregnancy Healthcare Booking</div>
                </div>
            </div>

            <form id="bookingForm" method="POST" action="../api/booking.php">
                <div id="bookingFeedback" class="alert d-none py-2 px-3 small mb-3" role="status"></div>
                <div class="section-heading mt-0">Personal Information</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="first_name" class="form-label-custom">First Name *</label>
                        <input type="text" class="form-control form-control-custom" id="first_name" name="first_name" placeholder="Enter first name" value="<?php echo htmlspecialchars($bookingUser['first_name'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="last_name" class="form-label-custom">Last Name *</label>
                        <input type="text" class="form-control form-control-custom" id="last_name" name="last_name" placeholder="Enter last name" value="<?php echo htmlspecialchars($bookingUser['last_name'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label-custom">Email Address *</label>
                        <input type="email" class="form-control form-control-custom" id="email" name="email" placeholder="Email.com" value="<?php echo htmlspecialchars($bookingUser['email'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label-custom">Phone Number *</label>
                        <input type="text" class="form-control form-control-custom" id="phone" name="phone" placeholder="63+" required>
                    </div>
                </div>

                <div class="section-heading">Appointment Details</div>
                <div class="mb-3">
                    <label for="appointment_type" class="form-label-custom">Appointment Type *</label>
                    <select class="form-select form-select-custom" id="appointment_type" name="appointment_type">
                        <option value="" selected>Select appointment type</option>
                        <option value="Prenatal Check-up">Prenatal Check-up</option>
                        <option value="Ultrasound Referral">Ultrasound Referral</option>
                        <option value="Maternal Counseling">Maternal Counseling</option>
                    </select>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-1">
                    <label class="form-label-custom mb-0">Preferred Appointment Date *</label>
                    <span class="slots-pill">10 / 10 open</span>
                </div>

                <div class="date-selector-box">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-calendar3 text-secondary"></i>
                        <span><?php echo htmlspecialchars($defaultDateLabel); ?></span>
                    </div>
                    <i class="bi bi-chevron-up text-secondary small"></i>
                </div>

                <div class="calendar-box">
                    <div class="calendar-toolbar">
                        <div class="d-flex align-items-center gap-1">
                            <button type="button" class="calendar-nav-btn" aria-label="Previous">&lt;</button>
                            <button type="button" class="calendar-nav-btn" aria-label="Next">&gt;</button>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <select class="calendar-select" id="calendarMonth" aria-label="Month">
                                <option value="January">January</option>
                                <option value="February">February</option>
                                <option value="March">March</option>
                                <option value="April">April</option>
                                <option value="May">May</option>
                                <option value="June">June</option>
                                <option value="July">July</option>
                                <option value="August">August</option>
                                <option value="September">September</option>
                                <option value="October">October</option>
                                <option value="November">November</option>
                                <option value="December" selected>December</option>
                            </select>
                            <select class="calendar-select" id="calendarYear" aria-label="Year">
                                <option value="2026" selected>2026</option>
                                <option value="2027">2027</option>
                                <option value="2028">2028</option>
                                <option value="2029">2029</option>
                                <option value="2030">2030</option>
                                <option value="2031">2031</option>
                                <option value="2032">2032</option>
                                <option value="2033">2033</option>
                                <option value="2034">2034</option>
                                <option value="2035">2035</option>
                            </select>
                        </div>

                        <span class="text-muted small">Dec 2026</span>
                    </div>

                    <div class="calendar-legend">
                        <span><span class="legend-dot" style="background-color: var(--avail-dot);"></span>Available</span>
                        <span><span class="legend-dot" style="background-color: var(--limited-dot);"></span>Limited</span>
                        <span><span class="legend-dot" style="background-color: var(--full-dot);"></span>Full</span>
                        <span><span class="legend-dot" style="background-color: var(--selected-bg);"></span>Selected</span>
                    </div>

                    <div class="cal-grid">
                        <div class="cal-day-header">Mon</div>
                        <div class="cal-day-header">Tue</div>
                        <div class="cal-day-header">Wed</div>
                        <div class="cal-day-header">Thu</div>
                        <div class="cal-day-header">Fri</div>
                        <div class="cal-day-header">Sat</div>
                        <div class="cal-day-header">Sun</div>

                        <?php foreach ($calendarWeeks as $week): ?>
                            <?php foreach ($week as $cell): ?>
                                <?php if ($cell["cls"] === "cal-empty"): ?>
                                    <div class="cal-cell"></div>
                                <?php else: ?>
                                    <div class="cal-cell <?php echo $cell["cls"]; ?>">
                                        <?php if ($cell["day"] !== ""): ?>
                                            <span class="day-num"><?php echo htmlspecialchars($cell["day"]); ?></span>
                                        <?php endif; ?>
                                        <span class="day-sub"><?php echo htmlspecialchars($cell["label"]); ?></span>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between flex-wrap gap-1 mb-1">
                    <label for="time_slot" class="form-label-custom mb-0">Preferred Time Slot (Morning &amp; Afternoon) *</label>
                    <span class="text-muted" style="font-size: 11px;">Connected to <?php echo htmlspecialchars($connectedDate); ?></span>
                </div>

                <select class="form-select form-select-custom mb-3" id="time_slot" name="time_slot">
                    <option value="" selected>Select Morning or Afternoon slot for <?php echo htmlspecialchars($connectedDate); ?></option>
                    <option value="Morning (8:00 AM - 12:00 PM)">Morning (8:00 AM - 12:00 PM)</option>
                    <option value="Afternoon (1:00 PM - 4:00 PM)">Afternoon (1:00 PM - 4:00 PM)</option>
                </select>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="session-card">
                            <span class="session-label">MORNING</span>
                            <div class="d-flex align-items-center gap-2">
                                <select class="form-select form-select-custom py-1" aria-label="Morning Slot">
                                    <option selected>8:00 AM - 12:00 PM</option>
                                </select>
                                <span class="slot-left-badge">5 left</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="session-card">
                            <span class="session-label">AFTERNOON</span>
                            <div class="d-flex align-items-center gap-2">
                                <select class="form-select form-select-custom py-1" aria-label="Afternoon Slot">
                                    <option selected>1:00 PM - 4:00 PM</option>
                                </select>
                                <span class="slot-left-badge">5 left</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-1">
                    <label class="form-label-custom mb-0">Assigned Nurse *</label>
                    <span class="text-muted" style="font-size: 11px;">Auto-assigned by schedule</span>
                </div>
                <div class="readonly-info-box mb-3">
                    <?php echo htmlspecialchars($assignedNurse); ?>
                </div>

                <div class="mb-2">
                    <label for="notes" class="form-label-custom">Additional Notes (Optional)</label>
                    <input type="text" class="form-control form-control-custom" id="notes" name="notes" placeholder="Any additional information...">
                </div>

                <input type="hidden" id="preferred_date" name="preferred_date" value="2026-12-02">

                <button type="submit" class="btn-submit-booking">Book Appointment</button>
            </form>
        </div>
    </main>

    <footer class="site-footer">

        <div class="container-fluid px-4 py-4">

            <div class="row g-4">

                <div class="col-lg-5">

                    <h2>ABOUT US</h2>

                    <p>
                        RHU San Isidro, we are committed to providing quality maternal
                        and prenatal healthcare services to support expectant mothers
                        in our community. We take pride in ensuring safe pregnancies
                        and healthy deliveries through compassionate, accessible care.
                    </p>

                </div>

                <div class="col-sm-6 col-lg-3">

                    <h2>NAVIGATION</h2>

                    <a href="home.php">HOME</a>
                    <a href="Health_Resources.php">HEALTH RESOURCES</a>
                    <a href="contact.php">CONTACT</a>
                    <a href="information.php">INFORMATION</a>

                </div>

                <div class="col-sm-6 col-lg-4">

                    <h2>OUR SOCIAL MEDIA</h2>

                    <div class="social-links">

                        <a href="https://www.google.com" target="_blank" rel="noopener" aria-label="Google">
                            <img src="../assets/icons/log-inGoogle.png" alt="Google">
                        </a>

                        <a href="https://www.facebook.com" target="_blank" rel="noopener" aria-label="Facebook">
                            <img src="../assets/icons/log-inFacebook.png" alt="Facebook">
                        </a>

                    </div>

                    <h2 class="contact-heading">CONTACT US</h2>

                    <p class="phone">+639 0476 - 4979 - 77</p>

                </div>

            </div>

            <hr>

            <p class="copyright">
                Copyright © 2025 All rights reserved |
                RHU San Isidro Pregnancy Healthcare System
            </p>

        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="../js/Booking.js?v=20261201"></script>
</body>
</html>
