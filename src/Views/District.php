
<?php
require_once __DIR__ . '/../../Config/DBConnection.php';

// Get districts and provinces from database
$districts = [];

$sql = "SELECT id, district_name, province
        FROM districts
        ORDER BY district_name ASC";

$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $districts[] = $row;
    }
}

// Total district count
$totalDistricts = count($districts);

// Safe output
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Format province name without duplicate "Province"
function formatProvince($province) {

    $province = trim((string)$province);

    if ($province === '') {
        return 'Province not assigned';
    }

    // Remove Province if already included
    $province = preg_replace('/\s+Province$/i', '', $province);

    return $province . ' Province';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Districts | LankaSchoolExplorer</title>

    <link rel="stylesheet" href="/LankaSchoolExplorer/public/assets/css/navbar.css">
    <link rel="stylesheet" href="/LankaSchoolExplorer/public/assets/css/district.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f8fa;
            font-family: 'Inter', sans-serif;
            color: #183b46;
        }

        /* PAGE */

        .district-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 65px 25px 80px;
        }

        /* HERO SECTION */

        .district-hero {
            text-align: center;
            margin-bottom: 42px;
        }

        .district-hero .eyebrow {
            display: inline-block;
            background: #dff7f3;
            color: #087f78;
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 18px;
        }

        .district-hero h1 {
            font-size: clamp(30px, 5vw, 44px);
            font-weight: 800;
            color: #123b4a;
            margin: 0 0 15px;
        }

        .district-hero h1 span {
            color: #079b91;
        }

        .district-hero p {
            color: #71838d;
            font-size: 15px;
            line-height: 1.8;
            max-width: 650px;
            margin: 0 auto;
        }

        /* DISTRICT COUNT */

        .district-info {
            display: flex;
            justify-content: center;
            margin-bottom: 35px;
        }

        .district-count {
            display: flex;
            align-items: center;
            gap: 13px;
            background: #ffffff;
            border: 1px solid #e5eeee;
            border-radius: 13px;
            padding: 15px 24px;
            box-shadow: 0 5px 20px rgba(15, 55, 65, .04);
        }

        .district-count i {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dff7f3;
            color: #07877e;
            border-radius: 11px;
            font-size: 18px;
        }

        .district-count strong {
            display: block;
            font-size: 21px;
            color: #123b4a;
        }

        .district-count small {
            color: #82949c;
            font-size: 12px;
        }

        /* MAIN CONTENT */

        .district-content {
            background: #ffffff;
            padding: 28px;
            border-radius: 18px;
            border: 1px solid #e8eeee;
            box-shadow: 0 8px 30px rgba(15, 55, 65, .045);
        }

        .district-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .district-toolbar h2 {
            font-size: 19px;
            color: #173e49;
            margin: 0 0 7px;
        }

        .district-toolbar p {
            font-size: 13px;
            color: #82949c;
            margin: 0;
        }

        /* PREMIUM SEARCH BAR */

        .district-search {
            width: 360px;
            max-width: 100%;
            height: 54px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 16px;
            background: #ffffff;
            border: 1.5px solid #e1ebeb;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(15, 55, 65, 0.04);
            transition: all .3s ease;
        }

        .district-search:focus-within {
            border-color: #079b91;
            box-shadow:
                0 0 0 4px rgba(7, 155, 145, 0.10),
                0 8px 22px rgba(7, 155, 145, 0.08);
            transform: translateY(-2px);
        }

        .district-search > i {
            color: #079b91;
            font-size: 16px;
            transition: transform .3s ease;
        }

        .district-search:focus-within > i {
            transform: scale(1.15);
        }

        .district-search input {
            width: 100%;
            min-width: 0;
            height: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: #183b46;
            font-size: 13px;
            font-family: inherit;
            font-weight: 500;
        }

        .district-search input::placeholder {
            color: #9aabb0;
            font-weight: 400;
        }

        .district-search .clear-search {
            width: 28px;
            height: 28px;
            flex-shrink: 0;
            border: none;
            border-radius: 8px;
            background: #f0f6f6;
            color: #789096;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            transition: .25s ease;
        }

        .district-search .clear-search:hover {
            background: #dff7f3;
            color: #07877e;
        }

        .district-search .clear-search.show {
            display: flex;
        }

        /* SEARCH RESULT */

        .search-result {
            color: #82949c;
            font-size: 12px;
            margin-bottom: 18px;
            display: none;
        }

        .search-result strong {
            color: #07877e;
        }

        /* DISTRICT GRID */

        .district-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
        }

        .district-card {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 19px 16px;
            background: #ffffff;
            border: 1px solid #e6eeee;
            border-radius: 13px;
            text-decoration: none;
            color: inherit;
            transition: .25s ease;
        }

        .district-card:hover {
            border-color: #079b91;
            transform: translateY(-4px);
            box-shadow: 0 9px 22px rgba(7, 155, 145, .10);
        }

        .district-icon {
            flex-shrink: 0;
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: #e2f7f4;
            color: #07877e;
            font-size: 17px;
        }

        .district-details {
            min-width: 0;
            flex: 1;
        }

        .district-details h3 {
            color: #234550;
            font-size: 13px;
            font-weight: 700;
            margin: 0;
        }

        .district-details span {
            display: block;
            color: #91a2a8;
            font-size: 11px;
            margin-top: 5px;
        }

        .district-arrow {
            color: #9aafb2;
            font-size: 12px;
        }

        /* NO RESULTS */

        .no-districts {
            display: none;
            text-align: center;
            padding: 40px 15px;
            color: #82949c;
        }

        .no-districts i {
            font-size: 30px;
            color: #9aafb2;
            margin-bottom: 13px;
        }

        .no-districts h3 {
            color: #234550;
            font-size: 17px;
        }

        .empty-database {
            text-align: center;
            padding: 45px 15px;
            color: #82949c;
        }

        .empty-database i {
            font-size: 35px;
            color: #079b91;
            margin-bottom: 15px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {

            .district-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

        }

        @media (max-width: 650px) {

            .district-page {
                padding: 40px 15px 60px;
            }

            .district-content {
                padding: 20px 15px;
            }

            .district-toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .district-search {
                width: 100%;
            }

            .district-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 11px;
            }

            .district-card {
                padding: 13px 10px;
                gap: 9px;
            }

            .district-icon {
                width: 36px;
                height: 36px;
                font-size: 14px;
            }

            .district-details h3 {
                font-size: 11px;
            }

            .district-arrow {
                display: none;
            }

        }

        @media (max-width: 380px) {

            .district-grid {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>

<body>

<?php require_once __DIR__ . '/../Includes/navbar.php'; ?>

<main class="district-page">

    <!-- HERO SECTION -->

    <section class="district-hero">

        <span class="eyebrow">EXPLORE SRI LANKA</span>

        <h1>
            Find Your School By <span>District</span>
        </h1>

        <p>
            Explore districts across Sri Lanka and discover schools
            that help you find the right place for your education.
        </p>

    </section>

    <!-- DISTRICT COUNT -->

    <section class="district-info">

        <div class="district-count">

            <i class="fa-solid fa-map-location-dot"></i>

            <div>
                <strong><?php echo $totalDistricts; ?></strong>
                <small>Available Districts</small>
            </div>

        </div>

    </section>

    <!-- DISTRICT CONTENT -->

    <section class="district-content">

        <div class="district-toolbar">

            <div>
                <h2>Explore All Districts</h2>
                <p>Select a district to explore its schools.</p>
            </div>

            <!-- PREMIUM SEARCH BAR -->

            <div class="district-search">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    id="districtSearch"
                    placeholder="Search district name..."
                    autocomplete="off"
                >

                <button
                    type="button"
                    class="clear-search"
                    id="clearSearch"
                    aria-label="Clear search"
                    title="Clear search"
                >
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

        </div>

        <?php if ($totalDistricts > 0): ?>

            <div class="search-result" id="searchResult">
                Found <strong id="resultCount">0</strong> districts
            </div>

            <div class="district-grid" id="districtGrid">

                <?php foreach ($districts as $district): ?>

                    <a
                        class="district-card"
                        href="district-schools.php?id=<?php echo (int)$district['id']; ?>"
                        data-district="<?php echo e(strtolower($district['district_name'])); ?>"
                    >

                        <div class="district-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>

                        <div class="district-details">

                            <h3>
                                <?php echo e($district['district_name']); ?>
                            </h3>

                            <span>
                                <?php echo e(formatProvince($district['province'])); ?>
                            </span>

                        </div>

                        <i class="fa-solid fa-chevron-right district-arrow"></i>

                    </a>

                <?php endforeach; ?>

            </div>

            <!-- NO SEARCH RESULTS -->

            <div class="no-districts" id="noDistricts">

                <i class="fa-solid fa-magnifying-glass"></i>

                <h3>No districts found</h3>

                <p>Try searching with another district name.</p>

            </div>

        <?php else: ?>

            <div class="empty-database">

                <i class="fa-solid fa-map-location-dot"></i>

                <h3>No districts available</h3>

                <p>Please add districts from the Admin Dashboard.</p>

            </div>

        <?php endif; ?>

    </section>

</main>

<!-- SEARCH JAVASCRIPT -->

<script>

const searchInput = document.getElementById("districtSearch");
const districtCards = document.querySelectorAll(".district-card");
const noDistricts = document.getElementById("noDistricts");
const clearSearch = document.getElementById("clearSearch");
const searchResult = document.getElementById("searchResult");
const resultCount = document.getElementById("resultCount");

function filterDistricts() {

    const searchValue = searchInput.value.toLowerCase().trim();

    let visibleCount = 0;

    districtCards.forEach(function(card) {

        const districtName = card.dataset.district;

        if (districtName.includes(searchValue)) {

            card.style.display = "flex";
            visibleCount++;

        } else {

            card.style.display = "none";

        }

    });

    // No results message
    if (noDistricts) {

        noDistricts.style.display =
            visibleCount === 0 ? "block" : "none";

    }

    // Clear button
    if (clearSearch) {

        clearSearch.classList.toggle(
            "show",
            searchInput.value.length > 0
        );

    }

    // Search result count
    if (searchResult && resultCount) {

        if (searchValue.length > 0) {

            searchResult.style.display = "block";
            resultCount.textContent = visibleCount;

        } else {

            searchResult.style.display = "none";

        }

    }

}

// Live search
if (searchInput) {

    searchInput.addEventListener("input", filterDistricts);

}

// Clear search
if (clearSearch) {

    clearSearch.addEventListener("click", function() {

        searchInput.value = "";

        filterDistricts();

        searchInput.focus();

    });

}

</script>

</body>
</html>
