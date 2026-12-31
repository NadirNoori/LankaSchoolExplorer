

<?php

session_start();

// Already logged in admin -> Dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: /LankaSchoolExplorer/src/Views/admin-dashboard.php");
    exit;
}

// Prevent browser cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: no-cache, no-store, private, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

$error = $_GET['error'] ?? '';

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | LankaSchoolExplorer</title>

    <link rel="stylesheet" href="/LankaSchoolExplorer/public/assets/css/admin.css">
</head>

<body>

<div class="login-container">

    <div class="login-left">

        <div class="brand-logo">
            <img src="/LankaSchoolExplorer/public/assets/images/Sri Lanka LK Lion Emblem.png"
                 alt="LankaSchoolExplorer Logo">

            <span>LankaSchoolExplorer</span>
        </div>

        <div class="left-content">

            <span class="tag">ADMINISTRATION PORTAL</span>

            <h1>
                Welcome to<br>
                <span>Admin Portal.</span>
            </h1>

            <p>
                Manage schools, explore districts and
                make educational information accessible
                across Sri Lanka.
            </p>

            <div class="left-info">
                <span>✓</span> Education Management System
            </div>

        </div>

        <div class="left-footer">
            © 2026 LankaSchoolExplorer
        </div>

    </div>


    <div class="login-right">

        <div class="login-box">

            <div class="mobile-brand">
                🎓 LankaSchoolExplorer
            </div>

            <div class="login-heading">

                <span>ADMIN ACCESS</span>

                <h2>Sign In</h2>

                <p>Enter your credentials to access the dashboard.</p>

            </div>


            <!-- Login Error Messages -->

            <?php if ($error === 'invalid'): ?>

                <p style="color: #e74c3c; margin-bottom: 15px;">
                    Invalid email or password!
                </p>

            <?php elseif ($error === 'empty'): ?>

                <p style="color: #e74c3c; margin-bottom: 15px;">
                    Please enter email and password!
                </p>

            <?php endif; ?>


            <!-- Admin Login Form -->

            <form action="/LankaSchoolExplorer/src/Controllers/login_process.php"
                  method="POST">

                <div class="input-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="admin@example.com"
                        required
                    >

                </div>


                <div class="input-group">

                    <label>Password</label>

                    <div class="password-box">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >

                        <button type="button" id="togglePassword">
                            Show
                        </button>

                    </div>

                </div>


                <div class="form-options">

                    <label class="remember">

                        <input type="checkbox" name="remember">

                        Remember me

                  

                </div>


                <button type="submit" class="login-btn">

                    Sign In to Dashboard <span>→</span>

                </button>

            </form>


            <div class="divider">

                <span>SECURE ADMIN ACCESS</span>

            </div>


            <a href="/LankaSchoolExplorer/" class="back-link">
                ← Back to Website
            </a>

        </div>

    </div>

</div>


<!-- Password Show / Hide -->

<script>

const password = document.getElementById("password");
const toggle = document.getElementById("togglePassword");

toggle.addEventListener("click", () => {

    if (password.type === "password") {

        password.type = "text";
        toggle.textContent = "Hide";

    } else {

        password.type = "password";
        toggle.textContent = "Show";

    }

});

</script>

</body>
</html>
