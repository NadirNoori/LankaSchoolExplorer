
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>LankaSchoolExplorer | Home</title>

 <link rel="stylesheet"
href="/LankaSchoolExplorer/public/assets/css/home.css?v=2">
</head>
<body>

<?php
require_once __DIR__ . '/../Includes/navbar.php';
?>

<!-- HERO SECTION -->
<section class="hero">

    <div class="hero-content">

        <span class="hero-tag">
            DISCOVER EDUCATION IN SRI LANKA
        </span>

        <h1>
            Find The Right School<br>
            For Your <span>Future.</span>
        </h1>

        <p>
            Explore schools across Sri Lanka.
            Discover school information, contact details,
            locations and more with LankaSchoolExplorer.
        </p>

        <div class="hero-buttons">
            <a href="src/Views/District.php" class="primary-btn">
                Explore Schools →
            </a>

            <a href="src/Views/about.php" class="secondary-btn">
                Learn More
            </a>
        </div>

        <div class="hero-features">
            <div>
                <strong>25</strong>
                <span>Districts</span>
            </div>

            <div>
                <strong>Islandwide</strong>
                <span>School Discovery</span>
            </div>

            <div>
                <strong>Easy</strong>
                <span>School Search</span>
            </div>
        </div>

    </div>

    <div class="hero-image">

        <img
            src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=900"
            alt="Students learning in classroom">

        <div class="image-card">
            <div class="card-icon">🎓</div>
            <div>
                <strong>Explore Education</strong>
                <span>Across Sri Lanka</span>
            </div>
        </div>

    </div>

</section>

<!-- INTRO SECTION -->
<section class="intro">

    <span class="section-tag">WELCOME TO OUR PLATFORM</span>

    <h2>
        Explore Schools Across
        <span>Sri Lanka</span>
    </h2>

    <p>
        LankaSchoolExplorer helps you discover schools
        from all 25 districts in Sri Lanka.
        Find school information and locations in one place.
    </p>

</section>

<!-- FEATURES SECTION -->
<section class="features">

    <div class="feature-card">
        <div class="feature-icon">📍</div>
        <h3>District Search</h3>
        <p>
            Explore schools by selecting your preferred
            district from Sri Lanka.
        </p>
    </div>

    <div class="feature-card">
        <div class="feature-icon">🏫</div>
        <h3>School Information</h3>
        <p>
            Discover school names, contact information
            and important details.
        </p>
    </div>

    <div class="feature-card">
        <div class="feature-icon">🌍</div>
        <h3>Live Location</h3>
        <p>
            Find school locations and explore
            their geographical information.
        </p>
    </div>

</section>

<!-- CTA SECTION -->
<section class="cta">

    <h2>Start Exploring Schools Today!</h2>

    <p>
        Discover educational opportunities
        across all 25 districts of Sri Lanka.
    </p>

    <a href="src/Views/District.php">
        Explore Districts →
    </a>

</section>

<!-- FOOTER -->
<footer class="footer">

    <h3>LankaSchoolExplorer</h3>

    <p>
        Discover Schools Across Sri Lanka
    </p>

    <span>© 2026 LankaSchoolExplorer. All Rights Reserved.</span>

</footer>

</body>
</html>
