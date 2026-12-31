
<?php
session_start();

// Admin authentication
if (!isset($_SESSION['admin_id'])) {
    header("Location: /LankaSchoolExplorer/src/Views/admin-ui.php");
    exit;
}

// Prevent browser caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Database connection
require_once __DIR__ . '/../../Config/DBConnection.php';

$adminEmail = htmlspecialchars($_SESSION['admin_email'] ?? 'Admin');

$message = "";
$messageType = "";

// ADD NEW DISTRICT
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_district"])) {

    $districtName = trim($_POST["district_name"] ?? "");
    $province = trim($_POST["province"] ?? "");

    if ($districtName === "" || $province === "") {
        $message = "Please enter both district name and province.";
        $messageType = "error";
    } else {

        // Check duplicate district
        $check = $conn->prepare(
            "SELECT id FROM districts WHERE LOWER(district_name) = LOWER(?) LIMIT 1"
        );

        if ($check) {
            $check->bind_param("s", $districtName);
            $check->execute();
            $checkResult = $check->get_result();

            if ($checkResult->num_rows > 0) {
                $message = "This district already exists!";
                $messageType = "error";
            } else {

                // Insert into existing districts table
                $stmt = $conn->prepare(
                    "INSERT INTO districts (district_name, province) VALUES (?, ?)"
                );

                if ($stmt) {
                    $stmt->bind_param("ss", $districtName, $province);

                    if ($stmt->execute()) {
                        header("Location: manage-districts.php?added=1");
                        exit;
                    } else {
                        $message = "Failed to add district. " . $stmt->error;
                        $messageType = "error";
                    }

                    $stmt->close();
                } else {
                    $message = "Database query failed.";
                    $messageType = "error";
                }
            }

            $check->close();
        } else {
            $message = "Unable to check district.";
            $messageType = "error";
        }
    }
}

// Success message
if (isset($_GET["added"])) {
    $message = "District added successfully!";
    $messageType = "success";
}

// GET DISTRICTS FROM DATABASE
$districts = [];

$result = $conn->query(
    "SELECT id, district_name, province
     FROM districts
     ORDER BY district_name ASC"
);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $districts[] = $row;
    }
}

// TOTAL DISTRICTS
$totalDistricts = count($districts);

// TOTAL PROVINCES
$provinceResult = $conn->query(
    "SELECT COUNT(DISTINCT province) AS total FROM districts"
);

$totalProvinces = 0;

if ($provinceResult) {
    $provinceRow = $provinceResult->fetch_assoc();
    $totalProvinces = (int) $provinceRow["total"];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Districts | LankaSchoolExplorer</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/LankaSchoolExplorer/public/assets/css/admin.css">
    <link rel="stylesheet" href="/LankaSchoolExplorer/public/assets/css/admin-dashboard.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            color: #123b4a;
            font-size: 25px;
        }

        .page-heading p {
            color: #718096;
            font-size: 13px;
            margin-top: 7px;
        }

        .add-district-btn {
            border: none;
            background: #0d9488;
            color: white;
            padding: 13px 19px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
        }

        .add-district-btn:hover {
            background: #0f766e;
            transform: translateY(-2px);
        }

        .district-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-box {
            background: #fff;
            border: 1px solid #edf0f2;
            border-radius: 14px;
            padding: 23px;
            box-shadow: 0 3px 15px rgba(18,59,74,.05);
        }

        .stat-box p {
            color: #718096;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .stat-box h2 {
            color: #123b4a;
            font-size: 28px;
        }

        .district-panel {
            background: #fff;
            border: 1px solid #edf0f2;
            border-radius: 14px;
            padding: 24px;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .panel-heading h3 {
            color: #123b4a;
            font-size: 16px;
        }

        .search-box {
            position: relative;
            width: 320px;
        }

        .search-box input {
            width: 100%;
            height: 44px;
            padding: 0 16px;
            border: 1px solid #dce5e9;
            border-radius: 10px;
            outline: none;
            background: #fff;
            color: #123b4a;
            font-size: 14px;
            font-family: inherit;
        }

        .search-box input:focus {
            border-color: #1595a8;
            box-shadow: 0 0 0 4px rgba(21,149,168,.12);
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        th, td {
            text-align: left;
            padding: 15px;
            border-bottom: 1px solid #edf0f2;
            font-size: 13px;
        }

        th {
            background: #f4f7fa;
            color: #607780;
            font-weight: 700;
        }

        td {
            color: #344b55;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            background: #e5f4ed;
            color: #168653;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .alert-message {
            padding: 14px 18px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .alert-message.success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-message.error {
            background: #fee2e2;
            color: #991b1b;
        }

        /* MODAL */

        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,23,42,.55);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .district-modal {
            background: #fff;
            width: 100%;
            max-width: 480px;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 20px 60px rgba(0,0,0,.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .modal-header h2 {
            color: #123b4a;
            font-size: 20px;
        }

        .close-modal {
            border: none;
            background: #f1f5f9;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 17px;
            color: #475569;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            height: 46px;
            padding: 0 13px;
            border: 1px solid #dce5e9;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            color: #123b4a;
            background: #fff;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #0d9488;
            box-shadow: 0 0 0 3px rgba(13,148,136,.1);
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        .cancel-btn {
            background: #e2e8f0;
            color: #334155;
            border: none;
            padding: 12px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }

        .save-btn {
            background: #0d9488;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
        }

        .save-btn:hover {
            background: #0f766e;
        }

        .empty-row {
            text-align: center;
            padding: 30px;
            color: #94a3b8;
        }

        @media(max-width: 800px) {
            .district-stats {
                grid-template-columns: 1fr;
            }

            .panel-heading {
                align-items: stretch;
                flex-direction: column;
            }

            .search-box {
                width: 100%;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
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

    <a href="/LankaSchoolExplorer/src/Views/manage-schools.php" class="nav-link">
        <i class="fas fa-school"></i>
        <span>Manage Schools</span>
    </a>

    <a href="/LankaSchoolExplorer/src/Views/manage-districts.php" class="nav-link active">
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
            <h2>Manage Districts</h2>
            <p>Manage Sri Lankan districts</p>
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
            <h1>District Management</h1>
            <p>Add and manage districts across Sri Lanka.</p>
        </div>

        <button class="add-district-btn" type="button" onclick="openModal()">
            <i class="fa-solid fa-plus"></i>
            Add New District
        </button>

    </section>

    <!-- ALERT MESSAGE -->

    <?php if ($message !== ""): ?>
        <div class="alert-message <?= htmlspecialchars($messageType) ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- STATISTICS -->

    <section class="district-stats">

        <div class="stat-box">
            <p>Total Districts</p>
            <h2><?= $totalDistricts ?></h2>
        </div>

        <div class="stat-box">
            <p>Total Provinces</p>
            <h2><?= $totalProvinces ?></h2>
        </div>

        <div class="stat-box">
            <p>Listed Districts</p>
            <h2 id="districtCount"><?= $totalDistricts ?></h2>
        </div>

    </section>

    <!-- DISTRICT TABLE -->

    <section class="district-panel">

        <div class="panel-heading">

            <h3>All Districts</h3>

            <div class="search-box">
                <input
                    type="text"
                    id="districtSearch"
                    placeholder="Search district or province..."
                >
            </div>

        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>#</th>
                        <th>District Name</th>
                        <th>Province</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody id="districtTable">

                    <?php if (count($districts) > 0): ?>

                        <?php foreach ($districts as $index => $district): ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($district["district_name"]) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= htmlspecialchars($district["province"]) ?>
                                </td>

                                <td>
                                    <span class="status">Active</span>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="empty-row">
                                No districts found in database.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p id="noResults" style="display:none; text-align:center; padding:20px; color:#94a3b8;">
            No matching districts found.
        </p>

    </section>

</main>

<!-- ADD DISTRICT MODAL -->

<div class="modal-overlay" id="districtModal">

    <div class="district-modal">

        <div class="modal-header">

            <h2>
                <i class="fa-solid fa-map-location-dot"></i>
                Add New District
            </h2>

            <button type="button" class="close-modal" onclick="closeModal()">
                &times;
            </button>

        </div>

        <form method="POST" action="">

            <div class="form-group">

                <label for="district_name">District Name</label>

                <input
                    type="text"
                    id="district_name"
                    name="district_name"
                    placeholder="Enter district name"
                    required
                >

            </div>

            <div class="form-group">

                <label for="province">Province</label>

                <select id="province" name="province" required>

                    <option value="">Select Province</option>

                    <option value="Western Province">Western Province</option>
                    <option value="Central Province">Central Province</option>
                    <option value="Southern Province">Southern Province</option>
                    <option value="Northern Province">Northern Province</option>
                    <option value="Eastern Province">Eastern Province</option>
                    <option value="North Western Province">North Western Province</option>
                    <option value="North Central Province">North Central Province</option>
                    <option value="Uva Province">Uva Province</option>
                    <option value="Sabaragamuwa Province">Sabaragamuwa Province</option>

                </select>

            </div>

            <div class="modal-actions">

                <button type="button" class="cancel-btn" onclick="closeModal()">
                    Cancel
                </button>

                <button type="submit" name="add_district" class="save-btn">
                    <i class="fa-solid fa-check"></i>
                    Save District
                </button>

            </div>

        </form>

    </div>

</div>

<script>

// OPEN MODAL
function openModal() {
    document.getElementById("districtModal").classList.add("active");
}

// CLOSE MODAL
function closeModal() {
    document.getElementById("districtModal").classList.remove("active");
}

// CLOSE WHEN CLICK OUTSIDE
document.getElementById("districtModal").addEventListener("click", function(event) {
    if (event.target === this) {
        closeModal();
    }
});

// SEARCH DISTRICTS
const searchInput = document.getElementById("districtSearch");
const rows = document.querySelectorAll("#districtTable tr");
const countDisplay = document.getElementById("districtCount");
const noResults = document.getElementById("noResults");

searchInput.addEventListener("input", function() {

    const value = this.value.toLowerCase().trim();
    let count = 0;

    rows.forEach(row => {

        const match = row.textContent.toLowerCase().includes(value);

        row.style.display = match ? "" : "none";

        if (match) {
            count++;
        }

    });

    countDisplay.textContent = count;

    noResults.style.display = count === 0 ? "block" : "none";

});

</script>

</body>
</html>
 