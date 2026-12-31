
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | LankaSchoolExplorer</title>

    <link rel="stylesheet" href="/LankaSchoolExplorer/public/assets/css/navbar.css?v=3">

    <link rel="stylesheet" href="/LankaSchoolExplorer/public/assets/css/about.css?v=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>

<body>

<?php require_once __DIR__ . '/../Includes/navbar.php'; ?>

<!-- HERO SECTION -->
<section class="about-hero">

    <div class="hero-content">

        <span class="hero-label">ABOUT OUR PLATFORM</span>

        <h1>
            Discover Education.<br>
            <span>Explore Opportunities.</span>
        </h1>

        <p>
            Welcome to LankaSchoolExplorer, your trusted platform
            for discovering and exploring schools across Sri Lanka.
        </p>

        <a href="/LankaSchoolExplorer/district.php" class="hero-btn">
            Explore Districts <span>→</span>
        </a>

    </div>

    <div class="hero-visual">

        <div class="visual-circle"></div>

        <div class="education-card main-card">
            <div class="card-icon">🎓</div>
            <h3>Education For Everyone</h3>
            <p>Explore schools across Sri Lanka.</p>
        </div>

        <div class="floating-card">
            <span>📚</span>
            <div>
                <strong>25 Districts</strong>
                <small>One platform</small>
            </div>
        </div>

    </div>

</section>


<!-- STATS SECTION -->
<section class="stats-section">

    <div class="stat-card">
        <h2>25</h2>
        <p>Districts in Sri Lanka</p>
    </div>

    <div class="stat-card">
        <h2>01</h2>
        <p>Unified Platform</p>
    </div>

    <div class="stat-card">
        <h2>100%</h2>
        <p>Education Focused</p>
    </div>

</section>


<!-- INTRO SECTION -->
<section class="about-intro">

    <div class="section-heading">
        <span>WHO WE ARE</span>
        <h2>Making School Discovery <span>Simple</span></h2>
    </div>

    <p class="intro-text">
        LankaSchoolExplorer is an online school directory platform
        created to make school information easier to discover and explore.
        Our platform helps students, parents, teachers and communities
        find school-related information in one convenient place.
    </p>

</section>


<!-- MISSION AND VISION -->
<section class="mission-section">

    <div class="mission-card">

        <div class="feature-icon">🎯</div>

        <span>OUR MISSION</span>

        <h2>Making Education Information Accessible</h2>

        <p>
            Our mission is to provide a simple and organized platform
            where everyone can explore school information across
            all 25 districts of Sri Lanka.
        </p>

    </div>

    <div class="vision-card">

        <div class="feature-icon">🚀</div>

        <span>OUR VISION</span>

        <h2>A Better Way to Discover Schools</h2>

        <p>
            Our vision is to become a trusted online school directory
            in Sri Lanka, connecting people with useful educational
            information through technology.
        </p>

    </div>

</section>


<!-- FEATURES SECTION -->
<section class="features-section">

    <div class="section-heading">
        <span>OUR FEATURES</span>
        <h2>What You Can <span>Explore</span></h2>
        <p>Everything you need to discover schools in one place.</p>
    </div>

    <div class="features-grid">

        <div class="feature-card">
            <div class="feature-icon">🗺️</div>
            <h3>District Exploration</h3>
            <p>Explore all 25 districts of Sri Lanka through one platform.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🏫</div>
            <h3>School Directory</h3>
            <p>Discover school information in an organized directory.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🔍</div>
            <h3>Easy Search</h3>
            <p>Find districts and schools using simple search features.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">📋</div>
            <h3>School Information</h3>
            <p>Explore available school details and contact information.</p>
        </div>

    </div>

</section>


<!-- USERS SECTION -->
<section class="users-section">

    <div class="section-heading">
        <span>WHO CAN USE IT?</span>
        <h2>Designed for <span>Everyone</span></h2>
    </div>

    <div class="users-grid">

        <div class="user-item">
            <span>🎓</span>
            <h3>Students</h3>
        </div>

        <div class="user-item">
            <span>👨‍👩‍👧</span>
            <h3>Parents</h3>
        </div>

        <div class="user-item">
            <span>👨‍🏫</span>
            <h3>Teachers</h3>
        </div>

        <div class="user-item">
            <span>🔬</span>
            <h3>Researchers</h3>
        </div>

    </div>

</section>


<!-- CTA SECTION -->
<section class="about-cta">

    <span>START EXPLORING</span>

    <h2>Your Journey to Discover<br>Schools Starts Here.</h2>

    <p>
        Explore Sri Lanka's districts and discover educational
        opportunities with LankaSchoolExplorer.
    </p>

    <a href="/LankaSchoolExplorer/src/Views/District.php" class="cta-btn">
        Explore Now →
    </a>

</section>


<!-- FOOTER -->
<footer class="about-footer">

    <h3>🎓 LankaSchoolExplorer</h3>

    <p>Discover Schools. Explore Education. Build Your Future.</p>

    <small>© <?php echo date('Y'); ?> LankaSchoolExplorer. All Rights Reserved.</small>

</footer>

</body>
</html>
