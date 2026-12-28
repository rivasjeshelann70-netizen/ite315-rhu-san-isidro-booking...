<?php
require_once __DIR__ . '/../includes/db.php';
log_activity('page_view', 'Viewed contact and FAQ page');
$contactSettings=['hotline'=>'09564218661','emergency'=>'0947-634-9797','email'=>'info@pregnancyhealthcare.com','address'=>'San Isidro, Surigao del Norte 8440','hours'=>'Monday-Friday, 8:00 AM-5:00 PM'];
$settingRows=db_connect()->query('SELECT setting_key,setting_value FROM clinic_settings');
while($setting=$settingRows->fetch_assoc()){if(array_key_exists($setting['setting_key'],$contactSettings))$contactSettings[$setting['setting_key']]=$setting['setting_value'];}
$faqs=db_connect()->query('SELECT id,question,answer FROM faqs WHERE is_published=1 ORDER BY sort_order,id')->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Contact RHU San Isidro">

    <title>Contact | RHU San Isidro</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="../css/contact.css">

</head>

<body>

    <header class="site-header sticky-top">

        <nav class="navbar navbar-expand-lg">

            <div class="container-fluid px-3 px-lg-4">

                <a
                    class="navbar-brand d-flex align-items-center gap-2"
                    href="home.php"
                >

                    <img
                        src="../assets/icons/logo (2).png"
                        class="brand-logo"
                        alt="RHU San Isidro logo"
                    >

                    <span>
                        <strong>RHU San Isidro</strong>
                        <small>Pregnant Healthcare Booking</small>
                    </span>

                </a>

                <button
                    class="navbar-toggler"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNav"
                    aria-label="Toggle navigation"
                >

                    <span class="navbar-toggler-icon"></span>

                </button>

                <div class="collapse navbar-collapse" id="mainNav">

                    <ul class="navbar-nav mx-auto">

                        <li class="nav-item">
                            <a class="nav-link" href="home.php">
                                Home
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link"
                                href="Health_Resources.php"
                            >
                                Health Resources
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link active"
                                href="contact.php"
                            >
                                Contact
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link"
                                href="information.php"
                            >
                                info
                            </a>
                        </li>

                    </ul>

                    <div class="d-flex align-items-center gap-3">

                        <a href="Booking.php" class="btn btn-book">
                            Book Now
                        </a>

                    </div>

                </div>

            </div>

        </nav>

    </header>


    <main class="contact-page container py-5">

        <section class="row g-4 align-items-start">

            <div class="col-lg-6">

                <h1>
                    Contact us
                </h1>

                <div class="contact-info">

                    <div>

                        <i class="bi bi-telephone"></i>

                        <span>
                            <strong>Call us</strong>
                            Main: <?php echo htmlspecialchars($contactSettings['hotline']); ?><br>
                            Emergency: <?php echo htmlspecialchars($contactSettings['emergency']); ?>
                        </span>

                    </div>

                    <div>

                        <i class="bi bi-envelope"></i>

                        <span>
                            <strong>Email Us</strong>
                            <?php echo htmlspecialchars($contactSettings['email']); ?>
                        </span>

                    </div>

                    <div>

                        <i class="bi bi-geo-alt"></i>

                        <span>
                            <strong>Visit Us</strong>
                            <?php echo htmlspecialchars($contactSettings['address']); ?>
                        </span>

                    </div>

                    <div>

                        <i class="bi bi-clock"></i>

                        <span>
                            <strong>Hours</strong>
                            <?php echo htmlspecialchars($contactSettings['hours']); ?>
                        </span>

                    </div>

                </div>

            </div>


            <div class="col-lg-6">

                <img
                    src="../assets/images/SAN Isidro Rhu.jpg"
                    class="contact-photo"
                    alt="Healthcare professional caring for a patient"
                >

            </div>

        </section>


        <section class="row g-4 mt-1">

            <div class="col-lg-6">

                <form
                    id="contactForm"
                    class="contact-form"
                    novalidate
                >

                    <h2>
                        Send us a message
                    </h2>

                    <p>
                        We typically reply within 1â€“2 business days.
                    </p>


                    <label for="fullName">
                        Full Name
                    </label>

                    <input
                        id="fullName"
                        name="fullName"
                        class="form-control"
                        type="text"
                        placeholder="Enter your full name"
                    >

                    <div class="error" id="nameError"></div>


                    <label for="email">
                        Email
                    </label>

                    <input
                        id="email"
                        name="email"
                        class="form-control"
                        type="email"
                        placeholder="Email.com"
                    >

                    <div class="error" id="emailError"></div>


                    <label for="phone">
                        Phone Number
                    </label>

                    <input
                        id="phone"
                        name="phone"
                        class="form-control"
                        type="tel"
                        placeholder="63+"
                    >


                    <label for="subject">
                        Subject
                    </label>

                    <select id="subject" class="form-select">
                        <option value="">Select a subject</option>
                        <option value="General Inquiry">General Inquiry</option>
                        <option value="Appointment">Appointment</option>
                        <option value="Pregnancy Support">Pregnancy Support</option>
                        <option value="Health Resource">Health Resource</option>
                    </select>

                    <div class="error" id="subjectError"></div>

                    <label for="message">Message</label>
                    <textarea id="message" class="form-control" rows="4" placeholder="Write your message here..."></textarea>
                    <div class="error" id="messageError"></div>

                    <button type="submit" class="btn send-btn mt-3">Send Message</button>

                </form>

            </div>


            <div class="col-lg-6">

                <div class="find-card">
                    <h2>Find Us</h2>
                    <p>We are located in San Isidro, supporting maternal health with accessible care.</p>
                    <div class="map-placeholder">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <img
                        src="../assets/images/RHU location.jpg"
                        class="contact-photo mt-3"
                        alt="RHU San Isidro location"
                    >
                </div>

            </div>

        </section>


        <section class="faq-section">

            <h2 class="text-center">
                Frequently Asked Questions
            </h2>

            <p class="text-center">
                Quick answers to common questions
            </p>


            <div class="accordion" id="faqAccordion">

                <?php foreach($faqs as $index=>$faq): $faqId='faq'.(int)$faq['id']; ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?php echo $index?'collapsed':''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo $faqId; ?>" aria-expanded="<?php echo $index?'false':'true'; ?>">
                                <?php echo htmlspecialchars($faq['question']); ?>
                            </button>
                        </h2>
                        <div id="<?php echo $faqId; ?>" class="accordion-collapse collapse <?php echo $index?'':'show'; ?>" data-bs-parent="#faqAccordion">
                            <div class="accordion-body"><?php echo nl2br(htmlspecialchars($faq['answer'])); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>

        </section>

    </main>


    <footer class="site-footer">

        <div class="container-fluid px-4 py-4">

            <div class="row g-4">

                <div class="col-lg-5">

                    <h2>
                        ABOUT US
                    </h2>

                    <p> RHU San Isidro, we are committed to providing quality maternal
                        and prenatal healthcare services to support expectant mothers
                        in our community. We take pride in ensuring safe pregnancies
                        and healthy deliveries through compassionate, accessible care.</p>

                </div>


                <div class="col-sm-6 col-lg-3">

                    <h2>
                        NAVIGATION
                    </h2>

                    <a href="home.php">
                        HOME
                    </a>

                    <a href="Health_Resources.php">
                        HEALTH RESOURCES
                    </a>

                    <a href="contact.php">
                        CONTACT
                    </a>

                    <a href="information.php">
                        INFORMATION
                    </a>

                </div>


                <div class="col-sm-6 col-lg-4">

                    <h2>
                        OUR SOCIAL MEDIA
                    </h2>

                    <div class="social-links">

                        <a
                            href="https://www.google.com"
                            target="_blank"
                            rel="noopener"
                            aria-label="Google"
                        >
                            <img src="../assets/icons/log-inGoogle.png" alt="Google" style="width: 32px; height: 32px; object-fit: contain;">
                        </a>

                        <a
                            href="https://www.facebook.com"
                            target="_blank"
                            rel="noopener"
                            aria-label="Facebook"
                        >
                           <img src="../assets/icons/log-inFacebook.png" alt="Facebook" style="width: 32px; height: 32px; object-fit: contain;">
                        </a>

                    </div>

                    <h2 class="contact-heading">
                        CONTACT US
                    </h2>

                    <p class="phone">
                        +639 0476 - 4979 - 77
                    </p>

                </div>

            </div>

            <hr>

            <p class="copyright">
                Copyright Â© 2025 All rights reserved | RHU San Isidro Pregnancy Healthcare System
            </p>

        </div>

    </footer>


    <button
        id="backToTop"
        class="back-to-top"
        aria-label="Back to top"
    >
        <i class="bi bi-arrow-up"></i>
    </button>


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="../js/contact.js"></script>

</body>

</html>
