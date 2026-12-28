<?php require_once __DIR__ . '/includes/db.php'; log_activity('page_view', 'Viewed public landing page'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="RHU San Isidro Pregnancy Healthcare Booking">

    <title>RHU SAN ISDIDRO PREGNANT HEALTHCARE BOOKING MANAGEMENT SYSTEM</title>

    <!-- Bootstrap 5 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet"
          href="css/index.css">
</head>

<body>

<!-- =====================================================
     TOP BANNER
===================================================== -->

<header class="top-banner">

    <div class="container text-center">

        <h2 class="mb-0">
            Caring for You &amp; Your Baby
        </h2>

    </div>

</header>


<!-- =====================================================
     MAIN BACKGROUND
===================================================== -->

<main class="main-background">

    <!-- Background image -->
    <img
        src="assets/images/background,landing_Pages.jpg"
        alt="Pregnancy Healthcare Background"
        class="background-image"
    >

    <!-- Overlay -->
    <div class="background-overlay"></div>


    <!-- =================================================
         HERO SECTION
    ================================================== -->

    <section class="hero-section">

        <div class="container">

            <div class="row justify-content-center text-center">

                <div class="col-12 col-md-10 col-lg-8 hero-content">

                    <!-- Logo -->
                    <div class="logo-badge mx-auto">

                        <img
                            src="assets/icons/logo (2).png"
                            alt="RHU San Isidro Pregnancy Healthcare Logo"
                            class="logo-image"
                        >

                    </div>


                    <!-- Welcome -->
                    <h1 class="welcome-heading">
                        Welcome
                    </h1>


                    <!-- Website name -->
                    <h2 class="brand-heading">

                        <span class="pink-text">
                            Pregnancy
                        </span>

                        <span class="blue-text">
                            Healthcare
                        </span>

                    </h2>


                    <!-- Buttons -->
                    <div class="button-container
                                d-flex
                                flex-column
                                flex-sm-row
                                justify-content-center
                                align-items-center
                                gap-3">

                        <a
                            href="pages/Log-in.php"
                            class="btn"
                            id="loginBtn">

                            <i class="bi bi-box-arrow-in-right"></i>
                            Login

                        </a>


                        <a
                            href="pages/Sign-in.php"
                            class="btn"
                            id="signInBtn">

                            <i class="bi bi-person-plus"></i>
                            Sign In

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- =================================================
         FEATURES
    ================================================== -->

    <section class="features-container">

        <div class="container">

            <div class="d-flex
                        flex-column
                        flex-md-row
                        justify-content-between
                        align-items-md-center
                        gap-3
                        mb-4">

                <h3 class="section-title mb-0">
                    Why choose us?
                </h3>


                <!-- jQuery Show/Hide -->
                <button
                    type="button"
                    id="toggleFeatures"
                    class="btn feature-toggle">

                    <i class="bi bi-eye"></i>
                    Hide Features

                </button>

            </div>


            <!-- Bootstrap Grid -->
            <div
                id="featureCards"
                class="row g-4">


                <!-- CARD 1 -->
                <div class="col-12 col-md-6 col-lg-4">

                    <div
                        class="feature-card h-100"
                        data-title="Certified OB-GYN Doctors"
                        data-description="Our healthcare service provides access to experienced and licensed pregnancy specialists who support mothers throughout pregnancy.">

                        <div class="feature-icon">
                            <i class="bi bi-person-heart"></i>
                        </div>

                        <h4>
                            Certified OB-GYN Doctors
                        </h4>

                        <p>
                            Experienced and licensed pregnancy specialists.
                        </p>

                        <button
                            type="button"
                            class="btn card-details"
                            data-bs-toggle="modal"
                            data-bs-target="#featureModal">

                            Learn More

                        </button>

                    </div>

                </div>


                <!-- CARD 2 -->
                <div class="col-12 col-md-6 col-lg-4">

                    <div
                        class="feature-card h-100"
                        data-title="Easy Online Booking"
                        data-description="Schedule your prenatal visit conveniently and quickly. Our online booking system helps make appointment scheduling easier for expectant mothers.">

                        <div class="feature-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>

                        <h4>
                            Easy Online Booking
                        </h4>

                        <p>
                            Schedule your prenatal visit anytime.
                        </p>

                        <button
                            type="button"
                            class="btn card-details"
                            data-bs-toggle="modal"
                            data-bs-target="#featureModal">

                            Learn More

                        </button>

                    </div>

                </div>


                <!-- CARD 3 -->
                <div class="col-12 col-md-6 col-lg-4">

                    <div
                        class="feature-card h-100"
                        data-title="Safe & Modern Facilities"
                        data-description="Our facilities are designed to provide a safe and comfortable environment for mothers and babies, supported by appropriate healthcare equipment.">

                        <div class="feature-icon">
                            <i class="bi bi-hospital"></i>
                        </div>

                        <h4>
                            Safe &amp; Modern Facilities
                        </h4>

                        <p>
                            Complete equipment for monitoring mother and baby.
                        </p>

                        <button
                            type="button"
                            class="btn card-details"
                            data-bs-toggle="modal"
                            data-bs-target="#featureModal">

                            Learn More

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>


<!-- =====================================================
     FEATURE MODAL
===================================================== -->

<div
    class="modal fade"
    id="featureModal"
    tabindex="-1"
    aria-labelledby="featureModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="featureModalLabel">

                    Feature

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                </button>

            </div>


            <div class="modal-body">

                <p id="modalDescription">
                    Feature information.
                </p>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn modal-close-btn"
                    data-bs-dismiss="modal">

                    Close

                </button>

            </div>

        </div>

    </div>

</div>


<!-- =====================================================
     BACK TO TOP
===================================================== -->

<button
    id="backToTop"
    type="button"
    aria-label="Back to top">

    <i class="bi bi-arrow-up"></i>

</button>


<!-- =====================================================
     FOOTER
===================================================== -->

<footer class="site-footer">

    <div class="container text-center">

        <p class="mb-1">
            <strong>
                RHU San Isidro Pregnant Healthcare Booking
            </strong>
        </p>

        <p class="mb-0">
            &copy; 2026 RHU San Isidro. All Rights Reserved.
        </p>

    </div>

</footer>


<!-- =====================================================
     jQuery
===================================================== -->

<script
    src="https://code.jquery.com/jquery-3.7.1.min.js">
</script>


<!-- =====================================================
     Bootstrap 5 JS
===================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<!-- Custom JavaScript -->
<script
    src="js/index.js">
</script>

</body>
</html>




