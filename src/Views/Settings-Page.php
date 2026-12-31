
<?php
session_start();

// PREVENT BROWSER CACHE
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// ADMIN LOGIN PROTECTION
if (!isset($_SESSION['admin_id'])) {
    header("Location: /LankaSchoolExplorer/src/Views/admin-ui.php");
    exit;
}

// DATABASE CONNECTION
require_once __DIR__ . '/../../Config/DBConnection.php';

$adminId = (int) $_SESSION['admin_id'];

$adminEmail = htmlspecialchars(
    $_SESSION['admin_email'] ?? 'Admin',
    ENT_QUOTES,
    'UTF-8'
);

$message = "";
$messageType = "";

// CSRF TOKEN
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// CHANGE PASSWORD
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["change_password"])) {

    $csrfToken = $_POST["csrf_token"] ?? "";

    $currentPassword = $_POST["current_password"] ?? "";
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (!hash_equals($_SESSION['csrf_token'], $csrfToken)) {

        $message = "Invalid request. Please refresh the page.";
        $messageType = "error";

    } elseif (
        $currentPassword === "" ||
        $newPassword === "" ||
        $confirmPassword === ""
    ) {

        $message = "Please fill in all password fields.";
        $messageType = "error";

    } elseif (strlen($newPassword) < 5) {

        $message = "New password must contain at least 5 characters.";
        $messageType = "error";

    } elseif ($newPassword !== $confirmPassword) {

        $message = "New password and confirmation password do not match.";
        $messageType = "error";

    } else {

        // GET CURRENT PASSWORD
        $stmt = $conn->prepare(
            "SELECT password FROM admins WHERE id = ? LIMIT 1"
        );

        $stmt->bind_param("i", $adminId);
        $stmt->execute();

        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        $stmt->close();

        if (!$admin) {

            $message = "Administrator account not found.";
            $messageType = "error";

        } elseif (!password_verify($currentPassword, $admin["password"])) {

            $message = "Current password is incorrect.";
            $messageType = "error";

        } else {

            // HASH NEW PASSWORD
            $hashedPassword = password_hash(
                $newPassword,
                PASSWORD_DEFAULT
            );

            // UPDATE DATABASE
            $update = $conn->prepare(
                "UPDATE admins SET password = ? WHERE id = ?"
            );

            $update->bind_param("si", $hashedPassword, $adminId);

            if ($update->execute()) {

                $message = "Password changed successfully!";
                $messageType = "success";

                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            } else {

                $message = "Password update failed. Please try again.";
                $messageType = "error";

            }

            $update->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Settings | LankaSchoolExplorer</title>

    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- SAME ADMIN DASHBOARD CSS -->
    <link rel="stylesheet" href="/LankaSchoolExplorer/public/assets/css/admin-dashboard.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- SETTINGS PAGE CSS -->
    <style>

        /* SETTINGS PAGE HEADING */

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 24px;
            font-weight: 800;
            color: #172b4d;
            margin-bottom: 8px;
        }

        .page-heading p {
            font-size: 13px;
            color: #829ab1;
        }


        /* SETTINGS GRID */

        .settings-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }


        /* SETTINGS CARD */

        .settings-card {
            background: #ffffff;
            padding: 25px;
            border-radius: 15px;
            border: 1px solid #edf2f7;
            box-shadow: 0 5px 20px rgba(0,0,0,.035);
            min-width: 0;
        }


        /* CARD HEADING */

        .card-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 23px;
            padding-bottom: 18px;
            border-bottom: 1px solid #edf2f7;
        }

        .card-icon {
            width: 43px;
            height: 43px;
            min-width: 43px;
            background: #ccfbf1;
            color: #0f766e;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .card-heading h3 {
            font-size: 16px;
            font-weight: 700;
            color: #172b4d;
        }

        .card-heading p {
            color: #829ab1;
            font-size: 11px;
            margin-top: 5px;
        }


        /* FORM */

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #334e68;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            height: 45px;
            padding: 0 43px 0 13px;
            border: 1px solid #d9e2ec;
            border-radius: 9px;
            outline: none;
            font-size: 12px;
            color: #334e68;
            background: #ffffff;
            transition: .3s;
        }

        .input-wrapper input:focus {
            border-color: #14b8a6;
            box-shadow: 0 0 0 3px rgba(20,184,166,.10);
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #829ab1;
            cursor: pointer;
        }

        .password-note {
            font-size: 11px;
            color: #829ab1;
            margin-top: 7px;
        }


        /* BUTTON */

        .btn {
            border: none;
            padding: 12px 18px;
            border-radius: 9px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 13px;
            transition: .3s;
        }

        .btn-primary {
            background: #14b8a6;
            color: #ffffff;
        }

        .btn-primary:hover {
            background: #0f766e;
            transform: translateY(-1px);
        }


        /* ALERT MESSAGE */

        .alert {
            padding: 14px 17px;
            border-radius: 9px;
            margin-bottom: 22px;
            font-size: 12px;
            font-weight: 600;
        }

        .alert.success {
            background: #e7f8ef;
            color: #167447;
            border: 1px solid #c6ecd5;
        }

        .alert.error {
            background: #fff0f0;
            color: #c53030;
            border: 1px solid #f4cccc;
        }


        /* PROFILE INFORMATION */

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 16px 0;
            border-bottom: 1px solid #edf2f7;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-item span {
            color: #829ab1;
            font-size: 12px;
        }

        .info-item strong {
            color: #334e68;
            font-size: 12px;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .info-item .status {
            color: #0f766e;
        }


        /* SECURITY NOTE */

        .security-note {
            background: #f0fdfa;
            border-left: 3px solid #14b8a6;
            border-radius: 7px;
            padding: 14px;
            margin-top: 20px;
            color: #45616c;
            font-size: 11px;
            line-height: 1.7;
        }


        /* RESPONSIVE */

        @media(max-width: 1100px) {

            .settings-grid {
                grid-template-columns: 1fr;
            }

        }

        @media(max-width: 750px) {

            .settings-card {
                padding: 20px;
            }

        }

        @media(max-width: 450px) {

            .settings-card {
                padding: 16px;
            }

            .info-item {
                align-items: flex-start;
            }

        }

    </style>

</head>

<body>

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">

            <div class="logo-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>

            <span>LankaSchoolExplorer</span>

        </div>

        <p class="menu-title">MAIN MENU</p>

        <a href="/LankaSchoolExplorer/src/Views/admin-dashboard.php"
           class="nav-link">

            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>

        </a>

        <a href="/LankaSchoolExplorer/src/Views/manage-schools.php"
           class="nav-link">

            <i class="fa-solid fa-school"></i>
            <span>Manage Schools</span>

        </a>

        <a href="/LankaSchoolExplorer/src/Views/manage-districts.php"
           class="nav-link">

            <i class="fa-solid fa-map-location-dot"></i>
            <span>Manage Districts</span>

        </a>

        <p class="menu-title">MANAGEMENT</p>

        <a href="/LankaSchoolExplorer/src/Views/Settings-Page.php"
           class="nav-link active">

            <i class="fa-solid fa-gear"></i>
            <span>Settings</span>

        </a>

        <p class="menu-title">ACCOUNT</p>

        <a href="/LankaSchoolExplorer/src/Controllers/logout.php"
           class="nav-link">

            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>

        </a>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="main">

        <!-- TOPBAR -->

        <header class="topbar">

            <div>

                <h2>System Settings</h2>

                <p>Welcome to LankaSchoolExplorer Administration</p>

            </div>

            <div class="admin-profile">

                <div class="avatar">
                    <i class="fa-solid fa-user"></i>
                </div>

                <div class="profile-info">

                    <h4>Administrator</h4>

                    <span>Super Admin</span>

                </div>

            </div>

        </header>


        <!-- PAGE HEADING -->

        <section class="page-heading">

            <h1>Settings</h1>

            <p>Manage your administrator account and system preferences.</p>

        </section>


        <!-- ALERT MESSAGE -->

        <?php if ($message !== ""): ?>

            <div class="alert <?= htmlspecialchars($messageType) ?>">

                <i class="fa-solid <?= $messageType === 'success'
                    ? 'fa-circle-check'
                    : 'fa-circle-exclamation' ?>"></i>

                <?= htmlspecialchars($message) ?>

            </div>

        <?php endif; ?>


        <!-- SETTINGS GRID -->

        <section class="settings-grid">


            <!-- CHANGE PASSWORD -->

            <div class="settings-card">

                <div class="card-heading">

                    <div class="card-icon">
                        <i class="fa-solid fa-lock"></i>
                    </div>

                    <div>

                        <h3>Change Password</h3>

                        <p>Update your administrator account password</p>

                    </div>

                </div>


                <form method="POST" action="Settings-Page.php">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">


                    <div class="form-group">

                        <label>Current Password</label>

                        <div class="input-wrapper">

                            <input type="password"
                                   name="current_password"
                                   id="currentPassword"
                                   placeholder="Enter current password"
                                   required>

                            <i class="fa-solid fa-eye toggle-password"
                               onclick="togglePassword('currentPassword', this)"></i>

                        </div>

                    </div>


                    <div class="form-group">

                        <label>New Password</label>

                        <div class="input-wrapper">

                            <input type="password"
                                   name="new_password"
                                   id="newPassword"
                                   placeholder="Enter new password"
                                   minlength="5"
                                   required>

                            <i class="fa-solid fa-eye toggle-password"
                               onclick="togglePassword('newPassword', this)"></i>

                        </div>

                        <p class="password-note">
                            Minimum 5 characters required.
                        </p>

                    </div>


                    <div class="form-group">

                        <label>Confirm New Password</label>

                        <div class="input-wrapper">

                            <input type="password"
                                   name="confirm_password"
                                   id="confirmPassword"
                                   placeholder="Confirm new password"
                                   minlength="5"
                                   required>

                            <i class="fa-solid fa-eye toggle-password"
                               onclick="togglePassword('confirmPassword', this)"></i>

                        </div>

                    </div>


                    <button type="submit"
                            name="change_password"
                            class="btn btn-primary">

                        <i class="fa-solid fa-shield-halved"></i>

                        Update Password

                    </button>

                </form>

            </div>


            <!-- ADMIN PROFILE -->

            <div class="settings-card">

                <div class="card-heading">

                    <div class="card-icon">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>

                    <div>

                        <h3>Admin Profile</h3>

                        <p>Your administrator account information</p>

                    </div>

                </div>


                <div class="info-item">

                    <span>Account Type</span>

                    <strong>Administrator</strong>

                </div>


                <div class="info-item">

                    <span>Email Address</span>

                    <strong><?= $adminEmail ?></strong>

                </div>


                <div class="info-item">

                    <span>Account Status</span>

                    <strong class="status">

                        <i class="fa-solid fa-circle-check"></i>
                        Active

                    </strong>

                </div>


                <div class="info-item">

                    <span>Security</span>

                    <strong>Password Protected</strong>

                </div>


                <div class="security-note">

                    <i class="fa-solid fa-circle-info"></i>

                    Keep your administrator password private.
                    Never share your login credentials with anyone.

                </div>

            </div>


            <!-- WEBSITE SETTINGS -->

            <div class="settings-card">

                <div class="card-heading">

                    <div class="card-icon">
                        <i class="fa-solid fa-globe"></i>
                    </div>

                    <div>

                        <h3>Website Settings</h3>

                        <p>Website information</p>

                    </div>

                </div>


                <div class="info-item">

                    <span>Website Name</span>

                    <strong>LankaSchoolExplorer</strong>

                </div>


                <div class="info-item">

                    <span>Country</span>

                    <strong>Sri Lanka</strong>

                </div>


                <div class="info-item">

                    <span>Platform</span>

                    <strong>School Management</strong>

                </div>


                <div class="info-item">

                    <span>Total Districts</span>

                    <strong>25 Districts</strong>

                </div>

            </div>


            <!-- SYSTEM INFORMATION -->

            <div class="settings-card">

                <div class="card-heading">

                    <div class="card-icon">
                        <i class="fa-solid fa-server"></i>
                    </div>

                    <div>

                        <h3>System Information</h3>

                        <p>Application technical information</p>

                    </div>

                </div>


                <div class="info-item">

                    <span>Application</span>

                    <strong>LankaSchoolExplorer</strong>

                </div>


                <div class="info-item">

                    <span>Backend</span>

                    <strong>PHP</strong>

                </div>


                <div class="info-item">

                    <span>Database</span>

                    <strong>MySQL / MariaDB</strong>

                </div>


                <div class="info-item">

                    <span>Server</span>

                    <strong>Localhost (XAMPP)</strong>

                </div>

            </div>


        </section>

    </main>


    <!-- JAVASCRIPT -->

    <script>

        function togglePassword(inputId, icon) {

            const input = document.getElementById(inputId);

            if (input.type === "password") {

                input.type = "text";

                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");

            } else {

                input.type = "password";

                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");

            }

        }

    </script>

</body>
</html>
