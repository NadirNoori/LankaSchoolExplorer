
<?php
session_start();

// Prevent browser caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: no-cache, no-store, private, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: /LankaSchoolExplorer/src/Views/admin-ui.php");
    exit;
}

$adminEmail = htmlspecialchars($_SESSION['admin_email'] ?? '');

// Database connection
require_once '../../Config/DBConnection.php';

// Get total schools count from database
$totalSchools = 0;

$result = $conn->query("SELECT COUNT(*) AS total FROM schools");

if ($result) {
    $row = $result->fetch_assoc();
    $totalSchools = (int)$row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard | LankaSchoolExplorer</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="/LankaSchoolExplorer/public/assets/css/admin-dashboard.css">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<!-- Sidebar -->

<aside class="sidebar">

    <div class="logo">

        <div class="logo-icon">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>

        <span>LankaSchoolExplorer</span>

    </div>

    <p class="menu-title">MAIN MENU</p>

    <a href="admin-dashboard.php" class="nav-link active">
        <i class="fa-solid fa-house"></i>
        <span>Dashboard</span>
    </a>

    <a href="/LankaSchoolExplorer/src/Views/manage-schools.php" class="nav-link">
        <i class="fas fa-school"></i>
        <span>Manage Schools</span>
    </a>

    <a href="/LankaSchoolExplorer/src/Views/manage-districts.php" class="nav-link">
        <i class="fas fa-map-location-dot"></i>
        <span>Manage Districts</span>
    </a>

    <p class="menu-title">MANAGEMENT</p>

   <a href="/LankaSchoolExplorer/src/Views/settings-page.php" class="nav-link">
    <i class="fa-solid fa-gear"></i>
    <span>Settings</span>
</a>

    <p class="menu-title">ACCOUNT</p>

    <a href="/LankaSchoolExplorer/src/Controllers/logout.php" class="nav-link">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span>Logout</span>
    </a>

</aside>


<!-- Main Content -->

<main class="main">

    <!-- Topbar -->

    <header class="topbar">

        <div>
            <h2>Dashboard Overview</h2>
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


    <!-- Welcome Section -->

    <section class="welcome">

        <h2>Welcome Back, Admin! 👋</h2>

        <p>
            Manage and monitor your LankaSchoolExplorer platform from one place.
        </p>

    </section>


    <!-- Statistics -->

    <section class="stats">

        <!-- Total Schools -->

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-icon teal">
                    <i class="fa-solid fa-school"></i>
                </div>

            </div>

            <h3><?= number_format($totalSchools) ?></h3>

            <p>Total Schools</p>

        </div>


        <!-- Total Districts -->

        <div class="stat-card">

            <div class="stat-top">

                <div class="stat-icon blue">
                    <i class="fa-solid fa-map"></i>
                </div>

            </div>

            <h3>25</h3>

            <p>Total Districts</p>

        </div>

    </section>


    <!-- Bottom Content -->

    <section class="content-grid">

        <!-- Recent Activity -->

        <div class="content-card">

            <h3>Recent Activity</h3>

            <div class="activity">

                <div class="activity-icon">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div>
                    <h4>Admin Login Successful</h4>
                    <p>Welcome to the admin dashboard</p>
                </div>

            </div>


            <div class="activity">

                <div class="activity-icon">
                    <i class="fa-solid fa-database"></i>
                </div>

                <div>
                    <h4>Database Connected</h4>
                    <p>LankaSchoolExplorer system</p>
                </div>

            </div>


            <div class="activity">

                <div class="activity-icon">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>

                <div>
                    <h4>Platform Ready</h4>
                    <p>School management system</p>
                </div>

            </div>

        </div>


        <!-- Quick Actions -->

        <div class="content-card">

            <h3>Quick Actions</h3>

            <a href="/LankaSchoolExplorer/src/Views/manage-schools.php" class="quick-link">

                <span>
                    <i class="fa-solid fa-plus"></i>
                    Add New School
                </span>

                <i class="fa-solid fa-arrow-right"></i>

            </a>


            <a href="/LankaSchoolExplorer/src/Views/manage-districts.php" class="quick-link">

                <span>
                    <i class="fa-solid fa-map"></i>
                    Manage Districts
                </span>

                <i class="fa-solid fa-arrow-right"></i>

            </a>


            <a href="/LankaSchoolExplorer/src/Views/Settings-Page.php" class="quick-link">

                <span>
                    <i class="fa-solid fa-gear"></i>
                    System Settings
                </span>

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

    </section>

</main>

</body>
</html>
