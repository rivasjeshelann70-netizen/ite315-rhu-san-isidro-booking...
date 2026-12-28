<?php require_once __DIR__ . '/../includes/db.php'; log_activity('page_view', 'Viewed home page'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="RHU San Isidro Pregnant Healthcare Booking">

    <title>RHU San Isidro | Pregnancy Healthcare Booking</title>

    <!-- Bootstrap 5.3.3 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/home.css">
</head>

<body>

    <!-- HEADER AND NAVIGATION -->
    <header class="site-header sticky-top">
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid px-3 px-lg-4">

                <a class="navbar-brand d-flex align-items-center gap-2"
                   href="../index.php">

                    <img
                        src="../assets/icons/logo (2).png"
                        class="brand-logo"
                        alt="RHU San Isidro logo">

                    <span>
                        <strong>RHU San Isidro</strong>
                        <small>Pregnant Healthcare Booking</small>
                    </span>

                </a>

                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNav"
                    aria-controls="mainNav"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNav">

                    <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-1">

                        <li class="nav-item">
                            <a class="nav-link active" href="../index.php">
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
                            <a class="nav-link" href="information.php">
                                info
                            </a>
                        </li>

                    </ul>

                    <div class="d-flex align-items-center gap-3">

                        <a href="Booking.php" class="btn btn-book">
                            Book Now
                        </a>

                        <span class="profile-text">Profile</span>

                        <img
                            src="../assets/icons/logo (2).png"
                            class="profile-logo"
                            alt="Profile">

                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- MAIN CONTENT -->
    <main>

        <!-- HERO SECTION -->
        <section class="hero-section">

            <div class="container-fluid px-3 px-lg-4">

                <div class="row align-items-center g-4">

                    <div class="col-lg-8">

                        <span class="trust-badge">
                            <i class="bi bi-heart-fill"></i>
                            Trusted by 10,000+ expectant mothers
                        </span>

                        <h1>
                            Pregnancy<br>
                            Healthcare Booking
                        </h1>

                        <p class="hero-lead">
                            Expert prenatal care with easy online scheduling.<br
                                class="d-none d-md-block">
                            Book your appointment today and experience compassionate,
                            comprehensive pregnancy support.
                        </p>

                        <div class="d-flex flex-wrap gap-3">

                            <a href="Booking.php" class="btn btn-primary-custom">
                                Book Your Appointment
                                <i class="bi bi-arrow-right ms-3"></i>
                            </a>

                            <a href="#about" class="btn btn-primary-custom">
                                Learn More
                            </a>

                        </div>

                        <div class="stats-row">

                            <div>
                                <strong>24/7</strong>
                                <span>Support Available</span>
                            </div>

                            <div>
                                <strong>10k+</strong>
                                <span>Happy Mothers</span>
                            </div>

                            <div>
                                <strong>15+</strong>
                                <span>Years Experience</span>
                            </div>

                        </div>

                    </div>

                    <div class="col-lg-4 hero-photo-wrap">

                        <div class="hero-photo-card">

                            <img
                                src="../assets/images/homePAGE.png"
                                alt="Pregnant mother receiving healthcare support">

                            <div class="success-badge">

                                <i class="bi bi-check-circle"></i>

                                <span>
                                    <strong>98% Success Rate</strong>
                                    Patient Satisfaction
                                </span>

                            </div>

                        </div>
                    </div>
                </div>

                <!-- PREVIEW CARDS -->
                <div class="row g-4 preview-row mt-1">

                    <div class="col-md-4">
                        <div class="preview-card">

                            <img
                                src="../assets/images/homepage123.png"
                                alt="Pregnancy consultation">

                            <div>
                                <strong>Expert Consultations</strong>
                                <small>Personalized care from specialists</small>
                            </div>

                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="preview-card">

                            <img
                                src="../assets/images/ultrasound technology.png"
                                alt="Advanced pregnancy imaging">

                            <div>
                                <strong>Advanced Imaging</strong>
                                <small>4D ultrasound technology</small>
                            </div>

                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="preview-card">

                            <img
                                src="../assets/images/Modern healthcare facility.png"
                                alt="Modern healthcare facility">

                            <div>
                                <strong>Modern Facilities</strong>
                                <small>State-of-the-art clinics</small>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ABOUT SECTION -->
        <section id="about" class="about-section section-space">

            <div class="container">

                <div class="row align-items-center g-5">

                    <div class="col-lg-5">

                        <h2>ABOUT US</h2>

                        <p>
                            <strong>RHU San Isidro</strong> we are committed to providing
                            accessible and quality prenatal and maternal healthcare to
                            the woman of San Isidro. We take pride in guiding expectant
                            mothers through safe pregnancies with regular checkups,
                            health education, and nutritional counseling. Our dedicated
                            team of healthcare workers ensures every mother receives
                            the care and attention she deserves.
                        </p>

                    </div>

                    <div class="col-lg-7">

                        <img
                            src="../assets/images/Medical stethoscope ,about us.png"
                            class="about-image"
                            alt="Medical stethoscope representing maternal healthcare">

                    </div>

                </div>

                <div class="mission text-center">

                    <h2>Our Mission</h2>

                    <p>
                        To empower expectant mothers with comprehensive, personalized
                        healthcare throughout their pregnancy journey. We combine
                        medical excellence with compassionate care to ensure the
                        health and well-being of both mother and baby.
                    </p>

                </div>
            </div>
        </section>

        <!-- SERVICES SECTION -->
        <section class="services-section section-space">

            <div class="container">

                <div class="text-center mb-5">

                    <h2>Our services</h2>

                    <p class="section-subtitle">
                        Comprehensive pregnancy care<br>
                        tailored to your unique needs
                    </p>

                </div>

                <div class="row g-4">

                    <div class="col-sm-6 col-lg-3">

                        <article class="service-card">

                            <div class="service-icon">
                                <i class="bi bi-activity"></i>
                            </div>

                            <h3>Prenatal Checkups</h3>

                            <p>
                                Regular monitoring throughout your pregnancy with
                                experienced healthcare professionals.
                            </p>

                        </article>

                    </div>

                    <div class="col-sm-6 col-lg-3">

                        <article class="service-card">

                            <div class="service-icon">
                                <i class="bi bi-heart-pulse"></i>
                            </div>

                            <h3>Flexible Scheduling</h3>

                            <p>
                                Advanced imaging technology to see your baby's
                                development and ensure healthy growth.
                            </p>

                        </article>

                    </div>

                    <div class="col-sm-6 col-lg-3">

                        <article class="service-card">

                            <div class="service-icon">
                                <i class="bi bi-heart"></i>
                            </div>

                            <h3>Wellness Support</h3>

                            <p>
                                Comprehensive care including nutrition counseling,
                                exercise guidance, and emotional support.
                            </p>

                        </article>

                    </div>

                    <div class="col-sm-6 col-lg-3">

                        <article class="service-card">

                            <div class="service-icon">
                                <i class="bi bi-calendar2-check"></i>
                            </div>

                            <h3>Online Booking</h3>

                            <p>
                                Easy online booking with convenient appointment times
                                that fit your busy schedule.
                            </p>

                        </article>

                    </div>

                </div>
            </div>
        </section>

        <!-- TESTIMONIALS SECTION -->
        <section class="testimonials-section section-space">

            <div class="container">

                <div class="text-center mb-5">

                    <h2>What Our Patients Say</h2>

                    <p>Real experiences from real mothers</p>

                </div>

                <div
                    id="patientCarousel"
                    class="carousel slide"
                    data-bs-ride="carousel">

                    <div class="carousel-indicators">

                        <button
                            type="button"
                            data-bs-target="#patientCarousel"
                            data-bs-slide-to="0"
                            class="active"
                            aria-label="Sarah Johnson">
                        </button>

                        <button
                            type="button"
                            data-bs-target="#patientCarousel"
                            data-bs-slide-to="1"
                            aria-label="Emily Chen">
                        </button>

                        <button
                            type="button"
                            data-bs-target="#patientCarousel"
                            data-bs-slide-to="2"
                            aria-label="Maria Rodriguez">
                        </button>

                    </div>

                    <div class="carousel-inner">

                        <div class="carousel-item active">

                            <article class="testimonial-card mx-auto">

                                <div class="patient-avatar">
                                    <img
                                        src="../assets/images/Sarah Johnson,patients1.png"
                                        alt="Sarah Johnson">
                                </div>

                                <div>
                                    <h3>Sarah Johnson</h3>
                                    <small>32 weeks</small>
                                </div>

                                <p>
                                    "The care I received was exceptional. The staff
                                    made me feel comfortable and supported throughout
                                    my entire pregnancy."
                                </p>

                            </article>

                        </div>

                        <div class="carousel-item">

                            <article class="testimonial-card mx-auto">

                                <div class="patient-avatar">
                                    <img
                                        src="../assets/images/Emily Chen,patients2.png"
                                        alt="Emily Chen">
                                </div>

                                <div>
                                    <h3>Emily Chen</h3>
                                    <small>28 weeks</small>
                                </div>

                                <p>
                                    "Booking appointments online was so easy! The
                                    team is professional, caring, and always available
                                    to answer questions."
                                </p>

                            </article>

                        </div>

                        <div class="carousel-item">

                            <article class="testimonial-card mx-auto">

                                <div class="patient-avatar">
                                    <img
                                        src="../assets/images/Maria Rodriguez,patients3.png"
                                        alt="Maria Rodriguez">
                                </div>

                                <div>
                                    <h3>Maria Rodriguez</h3>
                                    <small>36 weeks</small>
                                </div>

                                <p>
                                    "I'm so grateful for the personalized attention
                                    and expert care. They truly care about mom and baby."
                                </p>

                            </article>

                        </div>

                    </div>

                    <button
                        class="carousel-control-prev"
                        type="button"
                        data-bs-target="#patientCarousel"
                        data-bs-slide="prev">

                        <span class="carousel-control-prev-icon"></span>
                        <span class="visually-hidden">Previous</span>

                    </button>

                    <button
                        class="carousel-control-next"
                        type="button"
                        data-bs-target="#patientCarousel"
                        data-bs-slide="next">

                        <span class="carousel-control-next-icon"></span>
                        <span class="visually-hidden">Next</span>

                    </button>

                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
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

                    <h2>NAVITION</h2>
                    <a href="home.php">HOME</a>
                    <a href="Health_Resources.php">HEALTH RESOURCES</a>
                    <a href="contact.php">CONTACT</a>
                    <a href="information.php">INFORMATION</a>

                </div>

                <div class="col-sm-6 col-lg-4">

                    <h2>OUR SOCIAL MEDIA</h2>

                    <div class="social-links">

                        <a
                            href="https://www.google.com"
                            target="_blank"
                            rel="noopener"
                            aria-label="Google">
                    
                            <img src="../assets/icons/log-inGoogle.png" alt="Google" style="width: 32px; height: 32px; object-fit: contain;">

                        </a>

                        <a
                            href="https://www.facebook.com"
                            target="_blank"
                            rel="noopener"
                            aria-label="Facebook">

                            <img src="../assets/icons/log-inFacebook.png" alt="Google" style="width: 32px; height: 32px; object-fit: contain;">

                        </a>

                    </div>

                    <h2 class="contact-heading">CONTACT US</h2>

                    <p class="phone">+639 0476 - 4979 - 77</p>

                </div>

            </div>

            <hr>

            <p class="copyright">
                Copyright Â© 2025 All rights reserved |
                RHU San Isidro Pregnancy Healthcare System
            </p>

        </div>
    </footer>

    <!-- BACK TO TOP -->
    <button
        id="backToTop"
        class="back-to-top"
        aria-label="Back to top">

        <i class="bi bi-arrow-up"></i>

    </button>

    <!-- JQUERY -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- BOOTSTRAP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- CUSTOM JAVASCRIPT -->
    <script src="../js/home.js"></script>

</body>
</html>
