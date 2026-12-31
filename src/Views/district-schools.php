
<?php

require_once __DIR__ . '/../../Config/DBConnection.php';

$districtId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$district = null;
$schools = [];
$error = "";

// GET SELECTED DISTRICT
if ($districtId > 0) {

    $stmt = $conn->prepare(
        "SELECT id, district_name, province
         FROM districts
         WHERE id = ?"
    );

    $stmt->bind_param("i", $districtId);
    $stmt->execute();

    $result = $stmt->get_result();
    $district = $result->fetch_assoc();

    $stmt->close();

} else {
    $error = "Invalid district selected.";
}

// GET SCHOOLS IN SELECTED DISTRICT
if ($district) {

    $districtName = $district['district_name'];

    $stmt = $conn->prepare(
        "SELECT id, district, school_name, school_type,
                contact_number, map_link
         FROM schools
         WHERE LOWER(TRIM(district)) = LOWER(TRIM(?))
         ORDER BY school_name ASC"
    );

    $stmt->bind_param("s", $districtName);
    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $schools[] = $row;
    }

    $stmt->close();
}

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
    <?= $district ? e($district['district_name']) . ' Schools' : 'District Schools' ?>
    | LankaSchoolExplorer
</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="stylesheet" href="/LankaSchoolExplorer/public/assets/css/navbar.css">

<style>

* {
    box-sizing:border-box;
}

body {
    margin:0;
    background:#f5f8fa;
    font-family:'Inter',sans-serif;
    color:#263b44;
}

.school-hero {
    background:linear-gradient(135deg,#123b4a,#087f8c);
    padding:65px 20px;
    text-align:center;
    color:#fff;
}

.school-hero h1 {
    font-size:34px;
    font-weight:800;
    margin-bottom:12px;
}

.school-hero p {
    color:#e1f2f3;
    font-size:14px;
    margin:0;
}

.school-container {
    max-width:1150px;
    margin:40px auto;
    padding:0 20px;
}

.school-summary {
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:15px;
    margin-bottom:25px;
}

.school-summary h2 {
    font-size:22px;
    font-weight:700;
    color:#123b4a;
}

.school-count {
    background:#e5f4f5;
    color:#087f8c;
    padding:9px 15px;
    border-radius:25px;
    font-size:13px;
    font-weight:700;
}

.school-grid {
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:20px;
}

.school-card {
    background:#fff;
    border:1px solid #e8eef0;
    border-radius:15px;
    padding:23px;
    box-shadow:0 4px 18px rgba(18,59,74,.05);
    transition:.2s;
}

.school-card:hover {
    transform:translateY(-3px);
    box-shadow:0 8px 25px rgba(18,59,74,.10);
}

.school-card h3 {
    color:#123b4a;
    font-size:18px;
    font-weight:700;
    margin-bottom:14px;
}

.school-info {
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:11px;
    color:#637780;
    font-size:13px;
}

.school-info i {
    color:#087f8c;
    width:17px;
}

.school-type {
    display:inline-block;
    background:#e5f4f5;
    color:#087f8c;
    padding:6px 11px;
    border-radius:20px;
    font-size:11px;
    font-weight:700;
}

.map-button {
    display:inline-flex;
    align-items:center;
    gap:8px;
    margin-top:13px;
    background:#087f8c;
    color:#fff;
    text-decoration:none;
    padding:11px 16px;
    border-radius:8px;
    font-size:12px;
    font-weight:700;
    transition:.2s;
}

.map-button:hover {
    background:#066773;
    color:#fff;
}

.no-schools {
    background:#fff;
    border:1px solid #e8eef0;
    border-radius:15px;
    padding:55px 20px;
    text-align:center;
}

.no-schools i {
    color:#9aafb7;
    font-size:42px;
    margin-bottom:17px;
}

.no-schools h3 {
    color:#123b4a;
    font-size:19px;
    font-weight:700;
}

.no-schools p {
    color:#718096;
    font-size:13px;
}

.back-button {
    display:inline-flex;
    align-items:center;
    gap:8px;
    color:#087f8c;
    text-decoration:none;
    font-size:13px;
    font-weight:700;
    margin-bottom:22px;
}

.back-button:hover {
    color:#123b4a;
}

@media(max-width:700px) {

    .school-grid {
        grid-template-columns:1fr;
    }

    .school-hero h1 {
        font-size:26px;
    }

    .school-summary {
        align-items:flex-start;
        flex-direction:column;
    }

}

</style>

</head>

<body>

<?php
$navbarFile = __DIR__ . '/../Includes/navbar.php';

if (file_exists($navbarFile)) {
    require_once $navbarFile;
}
?>

<?php if ($district): ?>

<section class="school-hero">

    <h1><?= e($district['district_name']) ?> Schools</h1>

    <p>
        Discover schools in <?= e($district['district_name']) ?> District
        <?php if (!empty($district['province'])): ?>
            | <?= e($district['province']) ?> Province
        <?php endif; ?>
    </p>

</section>

<main class="school-container">

    <a href="/LankaSchoolExplorer/src/Views/District.php" class="back-button">
        <i class="fa-solid fa-arrow-left"></i>
        Back to Districts
    </a>

    <div class="school-summary">

        <h2>
            <i class="fa-solid fa-school"></i>
            Schools in <?= e($district['district_name']) ?>
        </h2>

        <span class="school-count">
            <?= count($schools) ?> Schools Found
        </span>

    </div>

    <?php if (!empty($schools)): ?>

        <div class="school-grid">

            <?php foreach ($schools as $school): ?>

                <article class="school-card">

                    <h3><?= e($school['school_name']) ?></h3>

                    <div class="school-info">
                        <i class="fa-solid fa-location-dot"></i>
                        <?= e($school['district']) ?> District
                    </div>

                    <div class="school-info">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <span class="school-type">
                            <?= e($school['school_type']) ?>
                        </span>
                    </div>

                    <?php if (!empty($school['contact_number'])): ?>

                        <div class="school-info">
                            <i class="fa-solid fa-phone"></i>
                            <?= e($school['contact_number']) ?>
                        </div>

                    <?php endif; ?>

                    <?php if (!empty($school['map_link'])): ?>

                        <a
                            href="<?= e($school['map_link']) ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="map-button">

                            <i class="fa-solid fa-map-location-dot"></i>
                            View School Location

                        </a>

                    <?php endif; ?>

                </article>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="no-schools">

            <i class="fa-solid fa-school"></i>

            <h3>No Schools Available</h3>

            <p>
                No schools have been added for this district yet.
                Please check again later.
            </p>

        </div>

    <?php endif; ?>

</main>

<?php else: ?>

<section class="school-container">

    <div class="no-schools">

        <i class="fa-solid fa-circle-exclamation"></i>

        <h3>District Not Found</h3>

        <p>Please select a valid district.</p>

        <a href="/LankaSchoolExplorer/src/Views/District.php"
           class="map-button">
            Back to Districts
        </a>

    </div>

</section>

<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
