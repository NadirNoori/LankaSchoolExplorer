
<?php
session_start();

// ADMIN AUTHENTICATION
if (!isset($_SESSION['admin_id'])) {
    header("Location: /LankaSchoolExplorer/src/Views/admin-ui.php");
    exit;
}

// PREVENT BROWSER CACHE
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// DATABASE CONNECTION
require_once __DIR__ . '/../../Config/DBConnection.php';

$adminEmail = htmlspecialchars($_SESSION['admin_email'] ?? 'Admin', ENT_QUOTES, 'UTF-8');

$message = "";
$messageType = "success";

$schools = [];
$districts = [];

$totalSchools = 0;
$totalDistricts = 0;
$governmentCount = 0;
$privateCount = 0;
$internationalCount = 0;

$tableExists = false;
$schemaReady = false;

// REQUIRED SCHOOL TABLE COLUMNS
$requiredColumns = [
    'id',
    'district',
    'school_name',
    'school_type',
    'contact_number',
    'latitude',
    'longitude',
    'map_link'
];

$availableColumns = [];

// SAFE OUTPUT FUNCTION
function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// CHECK SCHOOLS TABLE
$tableCheck = $conn->query("SHOW TABLES LIKE 'schools'");

if ($tableCheck && $tableCheck->num_rows > 0) {

    $tableExists = true;

    $columnResult = $conn->query("SHOW COLUMNS FROM schools");

    if ($columnResult) {
        while ($column = $columnResult->fetch_assoc()) {
            $availableColumns[] = $column['Field'];
        }
    }

    $schemaReady = count(array_diff($requiredColumns, $availableColumns)) === 0;
}

// GET DISTRICTS FROM DATABASE
$districtResult = $conn->query(
    "SELECT district_name FROM districts ORDER BY district_name ASC"
);

if ($districtResult) {
    while ($row = $districtResult->fetch_assoc()) {
        $districts[] = $row['district_name'];
    }
}

// DATABASE WARNINGS
if (!$tableExists) {

    $message = "Schools table was not found. Please check your database.";
    $messageType = "error";

} elseif (!$schemaReady) {

    $missingColumns = array_diff($requiredColumns, $availableColumns);

    $message = "Missing columns: " . implode(", ", $missingColumns);
    $messageType = "error";
}

// MAIN SCHOOL FUNCTIONS
if ($schemaReady) {

    // ADD SCHOOL
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_school'])) {

        $schoolName = trim($_POST['school_name'] ?? '');
        $district = trim($_POST['district'] ?? '');
        $schoolType = trim($_POST['school_type'] ?? '');
        $contactNumber = trim($_POST['contact_number'] ?? '');
        $mapLink = trim($_POST['map_link'] ?? '');

        $allowedTypes = [
            'Government',
            'Private',
            'International'
        ];

        if (
            $schoolName === '' ||
            !in_array($district, $districts, true) ||
            !in_array($schoolType, $allowedTypes, true)
        ) {

            $message = "Please enter valid school details.";
            $messageType = "error";

        } elseif ($mapLink !== '' && !filter_var($mapLink, FILTER_VALIDATE_URL)) {

            $message = "Please enter a valid Google Maps link.";
            $messageType = "error";

        } elseif ($mapLink !== '') {

            // VALIDATE GOOGLE MAPS URL
            $parsedUrl = parse_url($mapLink);

            $host = strtolower($parsedUrl['host'] ?? '');
            $scheme = strtolower($parsedUrl['scheme'] ?? '');

            $allowedHosts = [
                'maps.app.goo.gl',
                'goo.gl',
                'google.com',
                'www.google.com',
                'maps.google.com',
                'google.lk',
                'www.google.lk',
                'maps.google.lk'
            ];

            if (
                $scheme !== 'https' ||
                !in_array($host, $allowedHosts, true)
            ) {

                $message = "Please enter a valid Google Maps link.";
                $messageType = "error";

            }
        }

        // SAVE SCHOOL
        if ($messageType !== "error") {

            $stmt = $conn->prepare(
                "INSERT INTO schools
                (district, school_name, school_type, contact_number, latitude, longitude, map_link)
                VALUES (?, ?, ?, ?, NULL, NULL, ?)"
            );

            if ($stmt) {

                $stmt->bind_param(
                    "sssss",
                    $district,
                    $schoolName,
                    $schoolType,
                    $contactNumber,
                    $mapLink
                );

                if ($stmt->execute()) {

                    header("Location: manage-schools.php?success=added");
                    exit;

                } else {

                    $message = "Unable to add school: " . $stmt->error;
                    $messageType = "error";
                }

                $stmt->close();

            } else {

                $message = "Database query error: " . $conn->error;
                $messageType = "error";
            }
        }
    }

    // DELETE SCHOOL
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_school'])) {

        $schoolId = (int)($_POST['school_id'] ?? 0);

        if ($schoolId > 0) {

            $stmt = $conn->prepare("DELETE FROM schools WHERE id = ?");

            if ($stmt) {

                $stmt->bind_param("i", $schoolId);

                if ($stmt->execute()) {

                    header("Location: manage-schools.php?success=deleted");
                    exit;

                } else {

                    $message = "Unable to delete school: " . $stmt->error;
                    $messageType = "error";
                }

                $stmt->close();
            }
        }
    }

    // FILTER SCHOOLS
    $selectedDistrict = trim($_GET['district'] ?? '');
    $search = trim($_GET['search'] ?? '');

    $sql = "SELECT * FROM schools WHERE 1=1";

    $params = [];
    $types = "";

    if (
        $selectedDistrict !== '' &&
        in_array($selectedDistrict, $districts, true)
    ) {

        $sql .= " AND district = ?";
        $params[] = $selectedDistrict;
        $types .= "s";
    }

    if ($search !== '') {

        $sql .= " AND school_name LIKE ?";
        $params[] = "%" . $search . "%";
        $types .= "s";
    }

    $sql .= " ORDER BY school_name ASC";

    $stmt = $conn->prepare($sql);

    if ($stmt) {

        if (!empty($params)) {

            $bindValues = [$types];

            foreach ($params as $key => $value) {
                $bindValues[] = &$params[$key];
            }

            call_user_func_array(
                [$stmt, 'bind_param'],
                $bindValues
            );
        }

        $stmt->execute();

        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $schools[] = $row;
        }

        $stmt->close();
    }

    // TOTAL SCHOOLS
    $result = $conn->query("SELECT COUNT(*) AS total FROM schools");

    if ($result) {
        $totalSchools = (int)$result->fetch_assoc()['total'];
    }

    // DISTRICTS COVERED
    $result = $conn->query(
        "SELECT COUNT(DISTINCT district) AS total FROM schools"
    );

    if ($result) {
        $totalDistricts = (int)$result->fetch_assoc()['total'];
    }

    // GOVERNMENT SCHOOLS
    $result = $conn->query(
        "SELECT COUNT(*) AS total FROM schools WHERE school_type = 'Government'"
    );

    if ($result) {
        $governmentCount = (int)$result->fetch_assoc()['total'];
    }

    // PRIVATE SCHOOLS
    $result = $conn->query(
        "SELECT COUNT(*) AS total FROM schools WHERE school_type = 'Private'"
    );

    if ($result) {
        $privateCount = (int)$result->fetch_assoc()['total'];
    }

    // INTERNATIONAL SCHOOLS
    $result = $conn->query(
        "SELECT COUNT(*) AS total FROM schools WHERE school_type = 'International'"
    );

    if ($result) {
        $internationalCount = (int)$result->fetch_assoc()['total'];
    }
}

// SUCCESS MESSAGES
if (isset($_GET['success'])) {

    if ($_GET['success'] === 'added') {
        $message = "School added successfully!";
    } elseif ($_GET['success'] === 'deleted') {
        $message = "School deleted successfully!";
    }

    $messageType = "success";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Schools | LankaSchoolExplorer</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/LankaSchoolExplorer/public/assets/css/admin.css">
    <link rel="stylesheet" href="/LankaSchoolExplorer/public/assets/css/admin-dashboard.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>

        .page-heading {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:15px;
            margin-bottom:25px;
        }

        .page-heading h1 {
            color:#123b4a;
            font-size:25px;
        }

        .page-heading p {
            color:#718096;
            font-size:13px;
            margin-top:7px;
        }

        .stats-grid {
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:18px;
            margin-bottom:22px;
        }

        .stat-box {
            background:#fff;
            border:1px solid #edf0f2;
            border-radius:14px;
            padding:21px;
            box-shadow:0 3px 15px rgba(18,59,74,.05);
        }

        .stat-box .stat-top {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:14px;
        }

        .stat-box p {
            color:#718096;
            font-size:13px;
        }

        .stat-box h2 {
            color:#123b4a;
            font-size:27px;
        }

        .stat-icon {
            width:43px;
            height:43px;
            border-radius:11px;
            display:flex;
            align-items:center;
            justify-content:center;
            background:#e5f4f5;
            color:#087f8c;
            font-size:18px;
        }

        .panel {
            background:#fff;
            border:1px solid #edf0f2;
            border-radius:14px;
            padding:23px;
            margin-bottom:22px;
            box-shadow:0 3px 15px rgba(18,59,74,.04);
        }

        .panel-heading {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:15px;
            margin-bottom:20px;
        }

        .panel-heading h3 {
            color:#123b4a;
            font-size:16px;
        }

        .btn {
            border:none;
            border-radius:9px;
            padding:11px 17px;
            cursor:pointer;
            font-size:13px;
            font-weight:600;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            text-decoration:none;
        }

        .btn-primary {
            background:#087f8c;
            color:#fff;
        }

        .btn-primary:hover {
            background:#066773;
        }

        .btn-secondary {
            background:#e7eff2;
            color:#123b4a;
        }

        .btn-danger {
            background:#fff0f0;
            color:#d33b3b;
        }

        .filter-row {
            display:grid;
            grid-template-columns:1fr 1fr auto auto;
            gap:12px;
            margin-bottom:20px;
        }

        .form-group {
            margin-bottom:17px;
        }

        .form-group label {
            display:block;
            color:#344b55;
            font-size:13px;
            font-weight:600;
            margin-bottom:8px;
        }

        .form-control {
            width:100%;
            padding:12px 13px;
            border:1px solid #dce4e8;
            border-radius:9px;
            outline:none;
            font-size:13px;
            background:#fff;
            color:#263b44;
            font-family:inherit;
        }

        .form-control:focus {
            border-color:#087f8c;
            box-shadow:0 0 0 3px rgba(8,127,140,.10);
        }

        .table-wrapper {
            width:100%;
            overflow-x:auto;
        }

        table {
            width:100%;
            border-collapse:collapse;
            min-width:850px;
        }

        th,td {
            text-align:left;
            padding:15px 13px;
            border-bottom:1px solid #edf0f2;
            font-size:13px;
        }

        th {
            background:#f4f7fa;
            color:#607780;
            font-weight:700;
        }

        td {
            color:#344b55;
        }

        .type {
            display:inline-block;
            padding:6px 10px;
            border-radius:20px;
            background:#e5f4f5;
            color:#087f8c;
            font-size:11px;
            font-weight:700;
        }

        .action-buttons {
            display:flex;
            gap:7px;
        }

        .action-buttons button {
            border:0;
            cursor:pointer;
            padding:8px 10px;
            border-radius:7px;
        }

        .empty-state {
            text-align:center;
            padding:35px 15px;
            color:#718096;
        }

        .empty-state i {
            font-size:35px;
            color:#9aafb7;
            margin-bottom:12px;
        }

        .alert {
            padding:13px 16px;
            border-radius:9px;
            margin-bottom:20px;
            font-size:13px;
        }

        .alert.success {
            background:#e5f4ed;
            color:#168653;
        }

        .alert.error {
            background:#fff0f0;
            color:#c03939;
        }

        .modal {
            display:none;
            position:fixed;
            inset:0;
            background:rgba(10,30,40,.55);
            z-index:9999;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .modal.show {
            display:flex;
        }

        .modal-content {
            width:100%;
            max-width:650px;
            max-height:90vh;
            overflow-y:auto;
            background:#fff;
            border-radius:15px;
            padding:25px;
        }

        .modal-header {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:22px;
        }

        .modal-header h2 {
            color:#123b4a;
            font-size:19px;
        }

        .close-modal {
            border:none;
            background:#f4f7fa;
            color:#123b4a;
            width:35px;
            height:35px;
            border-radius:8px;
            cursor:pointer;
        }

        .form-grid {
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:0 15px;
        }

        .map-help {
            display:block;
            margin-top:8px;
            color:#718096;
            font-size:12px;
            line-height:1.6;
        }

        .map-link {
            color:#087f8c;
            text-decoration:none;
            font-weight:600;
        }

        .map-link:hover {
            text-decoration:underline;
        }

        .alert-warning {
            background:#fff8e5;
            color:#8a6200;
            border:1px solid #f5e2a9;
            padding:15px;
            border-radius:9px;
            font-size:13px;
            line-height:1.6;
            margin-bottom:20px;
        }

        @media(max-width:1000px) {
            .stats-grid {
                grid-template-columns:repeat(2,1fr);
            }
        }

        @media(max-width:700px) {
            .stats-grid,
            .filter-row,
            .form-grid {
                grid-template-columns:1fr;
            }

            .page-heading,
            .panel-heading {
                align-items:flex-start;
                flex-direction:column;
            }

            .main {
                padding:18px;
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

    <a href="/LankaSchoolExplorer/src/Views/admin-dashboard.php" class="nav-link">
        <i class="fa-solid fa-house"></i>
        <span>Dashboard</span>
    </a>

    <a href="/LankaSchoolExplorer/src/Views/manage-schools.php" class="nav-link active">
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

<!-- MAIN CONTENT -->

<main class="main">

    <header class="topbar">

        <div>
            <h2>Manage Schools</h2>
            <p>Manage schools across Sri Lanka</p>
        </div>

        <div class="admin-profile">

            <div class="avatar">
                <i class="fa-solid fa-user"></i>
            </div>

            <div class="profile-info">
                <h4>Administrator</h4>
                <span><?= $adminEmail ?></span>
            </div>

        </div>

    </header>

    <!-- PAGE HEADING -->

    <section class="page-heading">

        <div>
            <h1>School Management</h1>
            <p>Add, view and manage schools in all districts.</p>
        </div>

        <button
            class="btn btn-primary"
            type="button"
            onclick="openModal()"
            <?= (!$schemaReady || empty($districts)) ? 'disabled title="Check database and districts first"' : '' ?>
        >
            <i class="fa-solid fa-plus"></i>
            Add New School
        </button>

    </section>

    <!-- ALERT MESSAGE -->

    <?php if ($message !== ''): ?>

        <div class="alert <?= e($messageType) ?>">
            <?= e($message) ?>
        </div>

    <?php endif; ?>

    <?php if (!$schemaReady): ?>

        <div class="alert-warning">

            <strong>
                <i class="fa-solid fa-triangle-exclamation"></i>
                Database structure needs attention.
            </strong>

            <br>

            Check your schools table columns using:

            <br><br>

            <code>DESCRIBE schools;</code>

            <br><br>

            Do not delete your existing schools table.

        </div>

    <?php endif; ?>

    <?php if (empty($districts)): ?>

        <div class="alert-warning">
            No districts found in the districts table.
            Please add districts using the Manage Districts page first.
        </div>

    <?php endif; ?>

    <!-- STATISTICS -->

    <section class="stats-grid">

        <div class="stat-box">
            <div class="stat-top">
                <div>
                    <p>Total Schools</p>
                    <h2><?= number_format($totalSchools) ?></h2>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-school"></i>
                </div>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-top">
                <div>
                    <p>Districts Covered</p>
                    <h2><?= number_format($totalDistricts) ?></h2>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-top">
                <div>
                    <p>Government Schools</p>
                    <h2><?= number_format($governmentCount) ?></h2>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-building-columns"></i>
                </div>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-top">
                <div>
                    <p>Private Schools</p>
                    <h2><?= number_format($privateCount) ?></h2>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-building"></i>
                </div>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-top">
                <div>
                    <p>International Schools</p>
                    <h2><?= number_format($internationalCount) ?></h2>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-globe"></i>
                </div>
            </div>
        </div>

    </section>

    <!-- SCHOOL LIST -->

    <section class="panel">

        <div class="panel-heading">
            <h3>
                <i class="fa-solid fa-list"></i>
                All Schools
            </h3>
        </div>

        <!-- SEARCH AND DISTRICT FILTER -->

        <form method="GET" action="" class="filter-row">

            <input
                type="search"
                name="search"
                class="form-control"
                placeholder="Search school name..."
                value="<?= e($search ?? '') ?>"
                autocomplete="off"
                <?= !$schemaReady ? 'disabled' : '' ?>
            >

            <select
                name="district"
                class="form-control"
                <?= !$schemaReady ? 'disabled' : '' ?>
            >

                <option value="">All Districts</option>

                <?php foreach ($districts as $district): ?>

                    <option
                        value="<?= e($district) ?>"
                        <?= (($selectedDistrict ?? '') === $district) ? 'selected' : '' ?>
                    >
                        <?= e($district) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button
                type="submit"
                class="btn btn-primary"
                <?= !$schemaReady ? 'disabled' : '' ?>
            >
                <i class="fa-solid fa-magnifying-glass"></i>
                Search
            </button>

            <a
                href="manage-schools.php"
                class="btn btn-secondary"
                style="<?= !$schemaReady ? 'pointer-events:none;opacity:.5;' : '' ?>"
            >
                <i class="fa-solid fa-rotate-left"></i>
                Clear
            </a>

        </form>

        <!-- SCHOOLS TABLE -->

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>#</th>
                        <th>School Name</th>
                        <th>District</th>
                        <th>School Type</th>
                        <th>Contact Number</th>
                        <th>Location</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($schools)): ?>

                        <?php foreach ($schools as $index => $school): ?>

                            <tr>

                                <td><?= $index + 1 ?></td>

                                <td>
                                    <strong><?= e($school['school_name']) ?></strong>
                                </td>

                                <td><?= e($school['district']) ?></td>

                                <td>
                                    <span class="type">
                                        <?= e($school['school_type']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= e($school['contact_number'] ?? '') ?>
                                </td>

                                <td>

                                    <?php if (!empty($school['map_link'])): ?>

                                        <a
                                            href="<?= e($school['map_link']) ?>"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="map-link"
                                        >
                                            <i class="fa-solid fa-location-dot"></i>
                                            View Map
                                        </a>

                                    <?php elseif (
                                        $school['latitude'] !== null &&
                                        $school['longitude'] !== null &&
                                        $school['latitude'] !== '' &&
                                        $school['longitude'] !== ''
                                    ): ?>

                                        <a
                                            href="https://www.google.com/maps?q=<?= urlencode($school['latitude'] . ',' . $school['longitude']) ?>"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="map-link"
                                        >
                                            <i class="fa-solid fa-location-dot"></i>
                                            View Map
                                        </a>

                                    <?php else: ?>

                                        <span style="color:#9aaab0;">
                                            Not Added
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <div class="action-buttons">

                                        <form
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this school?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="school_id"
                                                value="<?= (int)$school['id'] ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="delete_school"
                                                class="btn-danger"
                                                title="Delete School"
                                            >
                                                <i class="fa-solid fa-trash"></i>
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="fa-solid fa-school"></i>
                                    <p>No schools found.</p>
                                </div>
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

<!-- ADD SCHOOL MODAL -->

<div class="modal" id="schoolModal">

    <div class="modal-content">

        <div class="modal-header">

            <h2>
                <i class="fa-solid fa-school"></i>
                Add New School
            </h2>

            <button
                type="button"
                class="close-modal"
                onclick="closeModal()"
            >
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <form method="POST" action="">

            <div class="form-grid">

                <!-- SCHOOL NAME -->

                <div class="form-group">

                    <label>School Name *</label>

                    <input
                        type="text"
                        name="school_name"
                        class="form-control"
                        placeholder="Enter school name"
                        required
                    >

                </div>

                <!-- DISTRICT -->

                <div class="form-group">

                    <label>District *</label>

                    <select
                        name="district"
                        class="form-control"
                        required
                    >

                        <option value="">Select District</option>

                        <?php foreach ($districts as $district): ?>

                            <option value="<?= e($district) ?>">
                                <?= e($district) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <!-- SCHOOL TYPE -->

                <div class="form-group">

                    <label>School Type *</label>

                    <select
                        name="school_type"
                        class="form-control"
                        required
                    >

                        <option value="">Select School Type</option>
                        <option value="Government">Government</option>
                        <option value="Private">Private</option>
                        <option value="International">International</option>

                    </select>

                </div>

                <!-- CONTACT NUMBER -->

                <div class="form-group">

                    <label>Contact Number</label>

                    <input
                        type="text"
                        name="contact_number"
                        class="form-control"
                        placeholder="Enter contact number"
                    >

                </div>

            </div>

            <!-- GOOGLE MAPS LINK -->

            <div class="form-group">

                <label>Google Maps Link</label>

                <input
                    type="url"
                    name="map_link"
                    id="map_link"
                    class="form-control"
                    placeholder="Paste Google Maps link here"
                >

                <small class="map-help">
                    Open Google Maps, select the school's location,
                    click Share → Copy Link, and paste it here.
                    Google Maps short links are also supported.
                </small>

            </div>

            <!-- OPEN GOOGLE MAPS -->

            <div class="form-group">

                <a
                    href="https://www.google.com/maps"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-secondary"
                >
                    <i class="fa-solid fa-map"></i>
                    Open Google Maps
                </a>

            </div>

            <!-- MODAL BUTTONS -->

            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">

                <button
                    type="button"
                    class="btn btn-secondary"
                    onclick="closeModal()"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    name="add_school"
                    class="btn btn-primary"
                >
                    <i class="fa-solid fa-plus"></i>
                    Add School
                </button>

            </div>

        </form>

    </div>

</div>

<!-- JAVASCRIPT -->

<script>

// OPEN MODAL
function openModal() {
    document.getElementById("schoolModal").classList.add("show");
}

// CLOSE MODAL
function closeModal() {
    document.getElementById("schoolModal").classList.remove("show");
}

// CLOSE MODAL WHEN CLICKING OUTSIDE
document.getElementById("schoolModal").addEventListener("click", function(event) {

    if (event.target === this) {
        closeModal();
    }

});

// CLOSE MODAL USING ESCAPE KEY
document.addEventListener("keydown", function(event) {

    if (event.key === "Escape") {
        closeModal();
    }

});

</script>

</body>
</html>
