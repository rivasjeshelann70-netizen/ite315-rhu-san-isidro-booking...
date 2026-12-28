<?php require_once __DIR__ . '/../includes/db.php'; log_activity('page_view', 'Viewed clinic information page'); ?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Information and resources for RHU San Isidro">

    <title>Information | RHU San Isidro</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="../css/information.css">

</head>

<body>

    <header class="site-header sticky-top">

        <nav class="navbar navbar-expand-lg">

            <div class="container-fluid px-3 px-lg-4">

                <a
                    class="navbar-brand d-flex align-items-center gap-2"
                    href="../index.php"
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
                            <a class="nav-link" href="Health_Resources.php">
                                Health Resources
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="contact.php">
                                Contact
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" href="information.php">
                                Info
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


    <main class="info-page">

        <div class="container py-4">

            <section class="info-intro text-center">

                <div class="info-symbol">
                    <i class="bi bi-info-lg"></i>
                </div>

                <h1>
                    Information
                </h1>

                <p>
                    Get important details, guides, and resources for your pregnancy journey at RHU San Isidro.
                </p>

            </section>


            <section class="row g-4 info-cards">

                <div class="col-md-4">

                    <article class="info-card h-100">

                        <div class="circle">
                            <i class="bi bi-journal-medical"></i>
                        </div>

                        <h2>
                            Pregnancy Guides
                        </h2>

                        <p>
                            Learn about prenatal care, what to expect, and how to prepare for each stage.
                        </p>

                        <button
                            class="btn info-btn"
                            data-message="Explore pregnancy guides and learn about prenatal care, preparation, nutrition, and wellness."
                        >
                            Learn More
                        </button>

                    </article>

                </div>


                <div class="col-md-4">

                    <article class="info-card h-100">

                        <div class="circle">
                            <i class="bi bi-heart-pulse"></i>
                        </div>

                        <h2>
                            Health Resources
                        </h2>

                        <p>
                            Access helpful tips, articles, and basic health information for a safe pregnancy.
                        </p>

                        <button
                            class="btn info-btn"
                            data-message="Our health resources provide practical pregnancy information and reminders for healthy habits."
                        >
                            Learn More
                        </button>

                    </article>

                </div>


                <div class="col-md-4">

                    <article class="info-card h-100">

                        <div class="circle">
                            <i class="bi bi-geo-alt"></i>
                        </div>

                        <h2>
                            RHU San Isidro
                        </h2>

                        <p>
                            Find our address, contact details, and operating hours for your convenience.
                        </p>

                        <button
                            class="btn info-btn"
                            data-message="RHU San Isidro provides accessible maternal and prenatal healthcare support for the community."
                        >
                            Learn More
                        </button>

                    </article>

                </div>

            </section>

        </div>

    </main>


    <footer class="site-footer">

        <div class="container-fluid px-4 py-4">

            <div class="row g-4">

                <div class="col-lg-5">

                    <h2>
                        ABOUT US
                    </h2>

                    <p>
                        RHU San Isidro, we are committed to providing quality maternal and prenatal healthcare services to support expectant mothers in our community. We take pride in ensuring safe pregnancies and healthy deliveries through compassionate, accessible care.
                    </p>

                </div>


                <div class="col-sm-6 col-lg-3">

                    <h2>
                        NAVIGATION
                    </h2>

                     <a href="home.php">
                        Home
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
                           <img src="../assets/icons/log-inFacebook.png" alt="Google" style="width: 32px; height: 32px; object-fit: contain;">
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


    <div
        class="modal fade"
        id="infoModal"
        tabindex="-1"
        aria-labelledby="infoModalLabel"
        aria-hidden="true"
    >

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h2 class="modal-title fs-5" id="infoModalLabel">
                        Information
                    </h2>

                    <button
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>

                </div>

                <div
                    class="modal-body"
                    id="infoModalBody"
                ></div>

            </div>

        </div>

    </div>


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="../js/information.js"></script>

</body>

</html>
