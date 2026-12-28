<?php require_once __DIR__ . '/../includes/db.php'; log_activity('page_view', 'Opened account registration page'); ?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="RHU San Isidro Pregnant Healthcare Booking - Create Account">

    <title>RHU San Isidro | Create Account</title>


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
        href="../css/Sign-in.css">

</head>


<body>


<!-- =====================================================
     MAIN SIGN-UP CONTAINER
===================================================== -->

<main class="signup-container">


    <!-- =================================================
         LEFT IMAGE
    ================================================== -->

    <section class="left-panel d-none d-md-flex">

        <img
            src="../assets/images/log-in.png"
            alt="Pregnant woman receiving healthcare assistance"
            class="hero-img">

    </section>



    <!-- =================================================
         RIGHT FORM
    ================================================== -->

    <section class="right-panel">

        <div class="container-fluid">

            <div class="row justify-content-center">

                <div class="col-12 col-md-10 col-lg-9 col-xl-8">

                    <div class="form-wrapper mx-auto">


                        <!-- =================================
                             BRAND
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
                                Create an account to manage your health journey
                            </p>

                        </div>



                        <!-- =================================
                             SIGN UP FORM
                        ================================== -->

                        <form id="signupForm" novalidate method="post" action="../api/signup.php">


                            <!-- First Name + Last Name -->

                            <div class="row g-3">

                                <div class="col-12 col-sm-6">

                                    <div class="input-group-custom">

                                        <label for="firstName">
                                            First name
                                        </label>

                                        <input
                                            type="text"
                                            id="firstName"
                                            name="firstName"
                                            class="form-control"
                                            placeholder="Enter first name"
                                            required>

                                        <div
                                            class="invalid-feedback">
                                            Please enter your first name.
                                        </div>

                                    </div>

                                </div>


                                <div class="col-12 col-sm-6">

                                    <div class="input-group-custom">

                                        <label for="lastName">
                                            Last name
                                        </label>

                                        <input
                                            type="text"
                                            id="lastName"
                                            name="lastName"
                                            class="form-control"
                                            placeholder="Enter last name"
                                            required>

                                        <div
                                            class="invalid-feedback">
                                            Please enter your last name.
                                        </div>

                                    </div>

                                </div>

                            </div>



                            <!-- Email -->

                            <div class="input-group-custom">

                                <label for="email">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter your email"
                                    required>

                                <div class="invalid-feedback">
                                    Please enter a valid email address.
                                </div>

                            </div>



                            <!-- =================================
                                 PASSWORD
                            ================================== -->

                            <div class="input-group-custom">

                                <label for="password">
                                    Password
                                </label>

                                <div class="password-wrapper">

                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control"
                                        placeholder="Create a password"
                                        minlength="8"
                                        required>


                                    <!-- Eye Button -->

                                    <button
                                        type="button"
                                        class="password-toggle"
                                        data-target="password"
                                        aria-label="Show password">

                                        <i class="bi bi-eye"></i>

                                    </button>

                                </div>


                                <div class="password-help">
                                    Password must contain at least 8 characters.
                                </div>

                                <div
                                    id="passwordError"
                                    class="invalid-feedback">

                                    Password must contain at least 8 characters.

                                </div>

                            </div>



                            <!-- =================================
                                 CONFIRM PASSWORD
                            ================================== -->

                            <div class="input-group-custom">

                                <label for="confirmPassword">
                                    Confirm Password
                                </label>

                                <div class="password-wrapper">

                                    <input
                                        type="password"
                                        id="confirmPassword"
                                        class="form-control"
                                        placeholder="Confirm your password"
                                        required>


                                    <!-- Eye Button -->

                                    <button
                                        type="button"
                                        class="password-toggle"
                                        data-target="confirmPassword"
                                        aria-label="Show confirm password">

                                        <i class="bi bi-eye"></i>

                                    </button>

                                </div>


                                <div
                                    id="confirmPasswordError"
                                    class="invalid-feedback">

                                    Passwords do not match.

                                </div>

                            </div>



                            <!-- =================================
                                 TERMS
                            ================================== -->

                            <div class="form-check terms-group">

                                <input
                                    type="checkbox"
                                    id="terms"
                                    class="form-check-input"
                                    required>

                                <label
                                    for="terms"
                                    class="form-check-label">

                                    I accept the
                                    <a href="#"
                                       data-bs-toggle="modal"
                                       data-bs-target="#termsModal">
                                        Terms of Use
                                    </a>

                                    &amp;

                                    <a href="#"
                                       data-bs-toggle="modal"
                                       data-bs-target="#privacyModal">
                                        Privacy Policy
                                    </a>

                                </label>

                                <div class="invalid-feedback">
                                    You must accept the Terms of Use and Privacy Policy.
                                </div>

                            </div>



                            <!-- =================================
                                 SUBMIT
                            ================================== -->

                            <button type="submit" class="Signup-btn">
                                <i class="bi bi-person-plus"></i>
                                CREATE ACCOUNT
                            </button>

                        </form>


                   <!-- =================================
                            GOOGLE BUTTON
                        ================================== -->

                        <div class="google-btn-container">

                            <a
                                href="#"
                                class="google-btn"
                                aria-label="Continue with Google">

                                <img
                                    src="../assets/icons/log-inGoogle.png"
                                    alt="Google">

                                <span>Continue with Google</span>

                            </a>

                        </div>
                             
                       <!-- Login -->

                        <p class="login-text">

                            Already have an account?

                            <a href="Log-in.php">
                                Login here
                            </a>

                        </p>


                    </div>

                </div>

            </div>

        </div>

    </section>

</main>



<!-- =====================================================
     SUCCESS MODAL
===================================================== -->

<div
    class="modal fade"
    id="successModal"
    tabindex="-1"
    aria-labelledby="successModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="successModalLabel">

                    Account Created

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

                <p>
                    Your account has been created successfully.
                    You can now continue to the homepage.
                </p>

            </div>


            <div class="modal-footer">

                <a
                    href="home.php"
                    class="btn modal-home-btn">

                    Continue

                </a>

            </div>

        </div>

    </div>

</div>



<!-- =====================================================
     TERMS MODAL
===================================================== -->

<div
    class="modal fade"
    id="termsModal"
    tabindex="-1"
    aria-labelledby="termsModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="termsModalLabel">

                    Terms of Use

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <p>
                    By creating an account, you agree to use the
                    RHU San Isidro Pregnancy Healthcare Booking
                    system responsibly and provide accurate information.
                </p>

            </div>

        </div>

    </div>

</div>



<!-- =====================================================
     PRIVACY MODAL
===================================================== -->

<div
    class="modal fade"
    id="privacyModal"
    tabindex="-1"
    aria-labelledby="privacyModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="privacyModalLabel">

                    Privacy Policy

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <p>
                    Your information is intended for use within the
                    RHU San Isidro Pregnancy Healthcare Booking
                    system and should be kept secure.
                </p>

            </div>

        </div>

    </div>

</div>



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
     CUSTOM JS
===================================================== -->

<script
    src="../js/Sign-in.js">
</script>


</body>
</html>
