<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RHU San Isidro</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #bfaea9; /* Outer background shade */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin: 0;
        }

        .main-card {
            width: 880px;
            max-width: 95%;
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
            overflow: hidden;
            display: flex;
        }

        /* Left Column Styling */
        .left-pane {
            background-color: #c97c88; /* Dusty rose / mauve brand color */
            position: relative;
            flex: 1;
            padding: 40px 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            text-align: center;
            overflow: hidden;
        }

        /* Decorative background waves/circles on the left panel */
        .left-pane::before {
            content: '';
            position: absolute;
            top: -50px;
            left: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
        }

        .left-pane::after {
            content: '';
            position: absolute;
            bottom: -60px;
            right: -60px;
            width: 250px;
            height: 250px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .graphic-circle {
            width: 180px;
            height: 180px;
            background-color: #b56372;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
            box-shadow: inset 0 4px 8px rgba(0,0,0,0.1), 0 8px 16px rgba(0,0,0,0.1);
            position: relative;
            z-index: 2;
        }

        .graphic-circle img {
            width: 130px;
            height: 130px;
            object-fit: contain;
        }

        .badge-location {
            background-color: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1px;
            padding: 5px 14px;
            border-radius: 20px;
            margin-bottom: 15px;
            text-transform: uppercase;
            z-index: 2;
        }

        .left-pane h2 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
            z-index: 2;
        }

        .left-pane p {
            font-size: 11px;
            line-height: 1.5;
            color: #f7e6e8;
            max-width: 240px;
            margin: 0 auto;
            z-index: 2;
        }

        /* Right Column Styling */
        .right-pane {
            flex: 1;
            padding: 45px 40px;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .portal-header {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }

        .portal-logo-icon {
            width: 36px;
            height: 36px;
            border: 1px solid #dcdcdc;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            color: #b56372;
            font-size: 15px;
            overflow: hidden;
            background: #fff;
        }

        .portal-logo-icon img {
            width: 24px;
            height: 24px;
            object-fit: contain;
        }

        .portal-title-group h4 {
            font-size: 13px;
            font-weight: 700;
            color: #b56372;
            margin: 0;
            line-height: 1.2;
        }

        .portal-title-group p {
            font-size: 9.5px;
            color: #666;
            margin: 0;
        }

        .welcome-heading {
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #222;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .welcome-subtext {
            text-align: center;
            font-size: 10px;
            color: #777;
            margin-bottom: 25px;
        }

        .form-label {
            font-size: 9.5px;
            font-weight: 700;
            color: #444;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .form-control, .form-select {
            font-size: 11px;
            padding: 9px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            background-color: #fcfcfc;
            color: #333;
        }

        .form-control:focus, .form-select:focus {
            border-color: #c97c88;
            box-shadow: 0 0 0 0.2rem rgba(201, 124, 136, 0.15);
            background-color: #fff;
        }

        .form-check-label {
            font-size: 11px;
            color: #555;
        }

        .form-check-input {
            width: 15px;
            height: 15px;
            border-color: #ccc;
        }

        .form-check-input:checked {
            background-color: #c97c88;
            border-color: #c97c88;
        }

        .forgot-link {
            font-size: 11px;
            color: #666;
            text-decoration: none;
        }

        .forgot-link:hover {
            color: #c97c88;
        }

        .btn-login {
            background-color: #c97c88;
            border: none;
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            padding: 10px;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            width: 100%;
            transition: background-color 0.2s;
            margin-top: 10px;
        }

        .btn-login:hover {
            background-color: #b56372;
            color: #fff;
        }

        .return-link {
            display: block;
            text-align: center;
            font-size: 10px;
            color: #777;
            text-decoration: none;
            margin-top: 18px;
        }

        .return-link:hover {
            color: #333;
        }

        .left-pane,
        .graphic-circle,
        .portal-logo-icon,
        .portal-title-group h4,
        .form-control:focus,
        .form-select:focus,
        .form-check-input:checked,
        .forgot-link:hover,
        .btn-login,
        .btn-login:hover {
            background-color: #b85f70;
        }

        .portal-logo-icon,
        .portal-title-group h4,
        .forgot-link:hover,
        .form-control:focus,
        .form-select:focus {
            color: #b85f70;
            border-color: #b85f70;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .main-card {
                flex-direction: column;
                height: auto;
                max-height: 95vh;
                overflow-y: auto;
            }
            .left-pane {
                padding: 30px 20px;
            }
            .right-pane {
                padding: 30px 20px;
            }
        }
    </style>
    <link rel="stylesheet" href="admin-theme.css">
</head>
<body>

    <div class="main-card">
        <!-- LEFT COLUMN (Visual Brand Panel) -->
        <div class="left-pane">
            <div class="badge-location">
                Rural Health Unit &bull; Surigao del Norte
            </div>
            
            <div class="graphic-circle">
                <img src="../assets/icons/logo (2).png" alt="RHU San Isidro logo">
            </div>
            
            <h2>RHU San Isidro</h2>
            <p>Admin Portal</p>
        </div>

        <!-- RIGHT COLUMN (Admin Login Form) -->
        <div class="right-pane">
            <!-- Portal Header Branding -->
            <div class="portal-header">
                <div class="portal-logo-icon">
                    <img src="../assets/icons/logo (2).png" alt="RHU San Isidro">
                </div>
                <div class="portal-title-group">
                    <h4>RHU San Isidro</h4>
                    <p>Admin Portal</p>
                </div>
            </div>

            <div class="welcome-heading">Welcome to RHU San Isidro</div>
            <div class="welcome-subtext">Enter your authorized staff credentials to manage prenatal bookings</div>

            <!-- Login Form -->
            <form action="../api/admin_login.php" method="POST" id="adminLoginForm">
                <div class="mb-3">
                    <label for="email" class="form-label">Admin / Midwife Email or Username</label>
                    <input type="text" class="form-control" id="email" name="email" value="admin" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" value="admin123" required>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Staff Role</label>
                    <select class="form-select" id="role" name="role">
                        <option selected>Head Rural Health Midwife (RHM)</option>
                        <option value="nurse">Nurse Coordinator</option>
                        <option value="admin">System Administrator</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="remember" checked>
                        <label class="form-check-label" for="remember">
                            Keep session active
                        </label>
                    </div>
                    <a href="#" class="forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-btn-login btn-login">Log In to Admin Portal</button>
            </form>

            <a href="../index.php" class="return-link">&#9642; Return to public website</a>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
document.getElementById('adminLoginForm').addEventListener('submit', async event => {
    event.preventDefault();
    const submitButton = event.currentTarget.querySelector('button[type="submit"]');
    submitButton.disabled = true;
    submitButton.textContent = 'LOGGING IN...';

    try {
        const form = new URLSearchParams(new FormData(event.currentTarget));
        const response = await fetch('../api/admin_login.php', {
            method: 'POST',
            body: form,
            credentials: 'same-origin'
        });
        const data = await response.json();

        if (data.ok) {
            window.location.assign(data.redirect || 'Actvity_Overview.php');
        } else {
            alert(data.message || 'Login failed.');
            submitButton.disabled = false;
            submitButton.textContent = 'Log In to Admin Portal';
        }
    } catch (error) {
        alert('Unable to connect to the login server.');
        submitButton.disabled = false;
        submitButton.textContent = 'Log In to Admin Portal';
    }
});
</script>
</body>
</html>


