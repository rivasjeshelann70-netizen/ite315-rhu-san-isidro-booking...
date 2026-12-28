<?php require_once __DIR__ . '/../includes/db.php'; log_activity('page_view', 'Opened user sign-in page'); ?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="RHU San Isidro Pregnant Healthcare Booking Login">

    <title>RHU San Isidro | Log In</title>


    <!-- =========================================
         BOOTSTRAP 5
    ========================================== -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- Bootstrap Icons -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    <!-- =========================================
         CUSTOM CSS
    ========================================== -->

    <link
        rel="stylesheet"
        href="../css/Log-in.css">

</head>


<body>


<!-- =====================================================
     LOGIN CONTAINER
===================================================== -->

<main class="login-container">


    <!-- =================================================
         LEFT IMAGE PANEL
    ================================================== -->

    <section class="left-panel d-none d-md-flex">

        <img
            src="../assets/images/log-in.png"
            alt="Pregnant woman receiving healthcare assistance"
            class="hero-img">

    </section>



    <!-- =================================================
         RIGHT FORM PANEL
    ================================================== -->

    <section class="right-panel">


        <div class="container-fluid">

            <div class="row justify-content-center">

                <div class="col-12 col-sm-10 col-md-9 col-lg-9 col-xl-8">

                    <div class="form-wrapper mx-auto">


                        <!-- =================================
                             BRAND HEADER
                        ================================== -->

                        <div class="brand-header">

                            <div class="logo-circle">

                                <img
                                    src="../assets/icons/logo (2).png"
                                    alt="RHU San Isidro logo"
                                    class="logo-img">

                            </div>


                            <div class="brand-title">

                                <h2>
                                    RHU San Isidro
                                </h2>

                                <p>
                                    Pregnant Healthcare Booking<br>
                                    Management System
                                </p>

                            </div>

                        </div>



                        <!-- =================================
                             WELCOME
                        ================================== -->

                        <div class="welcome-text">

                            <h3>
                                WELCOME TO RHU SAN ISIDRO
                            </h3>

                            <p>
                                Enter your credentials to manage your health journey
                            </p>

                        </div>



                        <!-- =================================
                             LOGIN FORM
                        ================================== -->

                        <form id="loginForm" novalidate method="post" action="../api/login.php">


                            <!-- USERNAME -->

                            <div class="input-group-custom">

                                <label for="username">
                                    USER NAME
                                </label>

                                <input
                                    type="email"
                                    id="username"
                                    name="email"
                                    class="form-control"
                                    placeholder="patient@example.com"
                                    required>

                                <div class="invalid-feedback">
                                    Please enter a valid email address.
                                </div>

                            </div>



                            <!-- PASSWORD -->

                            <div class="input-group-custom">

                                <label for="password">
                                    PASSWORD
                                </label>


                                <div class="password-wrapper">

                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control"
                                        placeholder="Password"
                                        minlength="8"
                                        required>


                                    <!-- Eye button -->

                                    <button
                                        type="button"
                                        class="password-toggle"
                                        data-target="password"
                                        aria-label="Show password">

                                        <i class="bi bi-eye"></i>

                                    </button>

                                </div>


                                <div class="invalid-feedback">
                                    Password must contain at least 8 characters.
                                </div>

                            </div>



                            <!-- =================================
                                 FORM OPTIONS
                            ================================== -->

                            <div class="form-options">


                                <!-- Confirm Login -->

                                <div class="form-check">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="confirmLogin"
                                        required>

                                    <label
                                        class="form-check-label"
                                        for="confirmLogin">

                                        Confirm log in

                                    </label>

                                </div>



                                <!-- Forgot Password -->

                                <a
                                    href="#"
                                    class="forgot-password"
                                    data-bs-toggle="modal"
                                    data-bs-target="#forgotPasswordModal">

                                    Forgot password?

                                </a>

                            </div>



                            <!-- =================================
                                         LOGIN BUTTON
                            ================================== -->

                            <button type="submit" class="login-btn">
                                <i class="bi bi-box-arrow-in-right"></i>
                                LOG IN
                            </button>

                        </form>


                         <!-- =================================
                            GOOGLE
                        ================================== -->

                        <div class="google-btn-container">

                            <a href="#" class="google-btn" aria-label="Continue with Google">

                                <img
                                    src="../assets/icons/log-inGoogle.png"
                                    alt="Google">

                                <span>
                                    Continue with Google
                                </span>

                            </a>

                        </div>



                        <!-- =================================
                             SIGN UP
                        ================================== -->

                        <p class="signup-text">

                            Don't have an account?

                            <a href="Sign-in.php">
                                Create an account
                            </a>

                        </p>


                    </div>

                </div>

            </div>

        </div>

    </section>

</main>



<!-- =====================================================
     FORGOT PASSWORD MODAL
===================================================== -->

<div
    class="modal fade"
    id="forgotPasswordModal"
    tabindex="-1"
    aria-labelledby="forgotPasswordModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">


            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="forgotPasswordModalLabel">

                    Reset Password

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                </button>

            </div>


            <div class="modal-body">

                <p>
                    Enter your email address and we will provide
                    instructions for resetting your password.
                </p>


                <label
                    for="resetEmail"
                    class="form-label">

                    Email Address

                </label>


                <input
                    type="email"
                    id="resetEmail"
                    class="form-control"
                    placeholder="patient@example.com">


                <div
                    id="resetMessage"
                    class="reset-message">
                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    Close

                </button>


                <button
                    type="button"
                    id="resetPasswordBtn"
                    class="reset-btn">

                    Send Reset Instructions

                </button>

            </div>

        </div>

    </div>

</div>



<!-- =====================================================
     LOGIN SUCCESS MODAL
===================================================== -->

<div
    class="modal fade"
    id="loginSuccessModal"
    tabindex="-1"
    aria-labelledby="loginSuccessModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">


            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="loginSuccessModalLabel">

                    Login Successful

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                </button>

            </div>


            <div class="modal-body text-center">

                <div class="success-icon">

                    <i class="bi bi-check-circle-fill"></i>

                </div>


                <h4>
                    Welcome to RHU San Isidro!
                </h4>


                <p id="welcomeMessage">
                    You have successfully logged in.
                </p>

            </div>


            <div class="modal-footer">

                <a
                    href="home.php"
                    class="continue-btn">

                    Continue

                </a>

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
     jQuery
===================================================== -->

<script
    src="https://code.jquery.com/jquery-3.7.1.min.js">
</script>



<!-- =====================================================
     BOOTSTRAP 5 JS
===================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>



<!-- =====================================================
     CUSTOM JAVASCRIPT
===================================================== -->

<script
    src="../js/Log-in.js">
</script>


</body>
</html>
