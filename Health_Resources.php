<?php require_once __DIR__ . '/../includes/db.php'; log_activity('page_view', 'Viewed health resources page'); ?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Pregnancy health resources from RHU San Isidro">

    <title>Health Resources | RHU San Isidro</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="../css/Health_Resources.css">

</head>

<body>

    <header class="site-header sticky-top">

        <nav class="navbar navbar-expand-lg">

            <div class="container-fluid px-3 px-lg-4">

                <a class="navbar-brand d-flex align-items-center gap-2" href="../index.php">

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
                    type="button"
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
                            <a class="nav-link active" href="Health_Resources.php">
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

                    </div>

                </div>

            </div>

        </nav>

    </header>


    <main class="resources-page">

        <div class="container py-5">

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3 resource-grid">

                <div class="col">

                    <article class="resource-card h-100">

                        <h2>
                            Pregnancy<br>
                            Nutrition<br>
                            Guide
                            <i class="bi bi-chevron-right float-end"></i>
                        </h2>

                        <img
                            src="../assets/images/health resources.png"
                            alt="Pregnancy nutrition consultation"
                        >

                        <p>
                            Pregnancy and nutrients, foods and supplementation
                            for a healthy pregnancy.
                        </p>

                        <button
                            class="btn resource-btn guide-btn"
                            data-title="Pregnancy Nutrition Guide"
                            data-content="Choose balanced meals, drink enough water, and discuss prenatal vitamins and nutrition needs with your healthcare provider."
                        >
                            Read Guide
                        </button>

                    </article>

                </div>

                <div class="col">

                    <article class="resource-card h-100">

                        <h2>
                            Prenatal<br>
                            Immunization<br>
                            Schedule
                            <i class="bi bi-chevron-right float-end"></i>
                        </h2>

                        <img
                            src="../assets/images/health resources 1.png"
                            alt="Prenatal immunization"
                        >

                        <p>
                            The immunization schedule for a healthy pregnancy.
                        </p>

                        <button
                            class="btn resource-btn guide-btn"
                            data-title="Prenatal Immunization Schedule"
                            data-content="Vaccines such as tetanus, influenza, and other recommended immunizations may be advised during pregnancy. Confirm the correct schedule with RHU San Isidro."
                        >
                            Read Guide
                        </button>

                    </article>

                </div>


                <div class="col">

                    <article class="resource-card h-100">

                        <h2>
                            Safe Exercise<br>
                            During<br>
                            Pregnancy
                            <i class="bi bi-chevron-right float-end"></i>
                        </h2>

                        <img
                            src="../assets/images/health resources 2.png"
                            alt="Safe exercise during pregnancy"
                        >

                        <p>
                            Precautions and recommended activities during a
                            healthy pregnancy.
                        </p>

                        <button
                            class="btn resource-btn guide-btn"
                            data-title="Safe Exercise During Pregnancy"
                            data-content="Walking, gentle stretching, and pregnancy-appropriate exercises can support wellness. Always follow your healthcare provider's advice, especially when complications are present."
                        >
                            Read Guide
                        </button>

                    </article>

                </div>


                <div class="col">

                    <aside class="tips-card h-100">

                        <h2>
                            Health Tips of the Week
                        </h2>

                        <p>
                            For a healthy mom and baby, here are some important
                            tips to help you feel your best throughout your
                            pregnancy.
                        </p>

                        <div class="tip">

                            <i class="bi bi-check"></i>

                            <div>

                                <h3>
                                    Hydration
                                </h3>

                                <p>
                                    Drink plenty of water to support circulation,
                                    prevent dehydration, and help your baby grow.
                                </p>

                            </div>

                        </div>


                        <div class="tip">

                            <i class="bi bi-check"></i>

                            <div>

                                <h3>
                                    Sleep
                                </h3>

                                <p>
                                    Aim for 7â€“9 hours of quality sleep each night
                                    to support your health and mood.
                                </p>

                            </div>

                        </div>


                        <div class="tip">

                            <i class="bi bi-check"></i>

                            <div>

                                <h3>
                                    Regular Checkups
                                </h3>

                                <p>
                                    Attend prenatal visits to monitor your health
                                    and baby's development.
                                </p>

                            </div>

                        </div>

                    </aside>

                </div>

            </div>


            <section class="row mt-3 g-3">

                <div class="col-lg-9">

                    <div class="immunization-card">

                        <h2>
                            Required Prenatal Immunizations
                            <i class="bi bi-chevron-right float-end"></i>
                        </h2>

                        <div class="table-responsive">

                            <table class="table table-bordered mb-0">

                                <thead>

                                    <tr>
                                        <th>Vaccine</th>
                                        <th>Recommended Week</th>
                                        <th>Purpose</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <tr>
                                        <td>Tetanus Toxoid</td>
                                        <td>Flu Vaccine</td>
                                        <td>COVID-19 Vaccine</td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>
            </section>

        </div>

    </main>


    <!-- Modal -->

    <div
        class="modal fade"
        id="guideModal"
        tabindex="-1"
        aria-labelledby="guideModalLabel"
        aria-hidden="true"
    >

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h2 class="modal-title fs-5" id="guideModalLabel">
                        Guide
                    </h2>

                    <button
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>

                </div>

                <div
                    class="modal-body"
                    id="guideModalBody"
                ></div>

                <div class="modal-footer">

                    <button
                        class="btn resource-btn"
                        data-bs-dismiss="modal"
                    >
                        Close
                    </button>

                </div>

            </div>

        </div>

    </div>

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

                    <h2>NAVIGATION</h2>

                    <a href="../index.php">HOME</a>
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
        
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="../js/Health_Resources.js"></script>

</body>

</html>
