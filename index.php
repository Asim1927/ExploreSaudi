<?php
require __DIR__ . '/includes/auth.php';
startAuthSession();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Discover heritage, city life, and the Red Sea with Explore Saudi.">
    <title>Explore Saudi | Discover Saudi Arabia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php">Explore <span>Saudi</span></a>
        <nav class="site-nav" aria-label="Main navigation">
            <a href="index.php" aria-current="page">Home</a>
            <a href="#destinations">Destinations</a>
            <a href="tours.php">Explore Tours</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="bookings.php">My Bookings</a>
                <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
                    <a href="admin.php">Admin</a>
                <?php endif; ?>
                <span class="nav-account">Hi, <?= authEscape($_SESSION['user_name']) ?></span>
                <form action="logout.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= authEscape(authToken()) ?>">
                    <button class="nav-register" type="submit">Log Out</button>
                </form>
            <?php else: ?>
                <a href="login.php">Log In</a>
                <a href="register.php" class="nav-register">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main id="main">
    <section class="hero" aria-labelledby="hero-title">
        <img class="hero-image" src="images/alula.jpg" alt="" fetchpriority="high">
        <div class="container hero-inner">
            <h1 id="hero-title">Discover<br>Saudi Arabia</h1>
            <p>From AlUla's sandstone valleys to the shores of the Red Sea, find a destination for your next adventure.</p>
            <a href="#destinations" class="btn">Explore Destinations <span aria-hidden="true">&darr;</span></a>
        </div>
    </section>

    <section class="container destinations" id="destinations" aria-labelledby="destinations-title">
        <h2 id="destinations-title">Popular Destinations</h2>
        <div class="cards">
            <article class="card">
                <img src="images/alula.jpg" alt="Illustration of Elephant Rock among sandstone formations in AlUla" loading="lazy">
                <div class="card-body">
                    <h3>AlUla</h3>
                    <p>Discover sandstone landscapes, oasis trails, and centuries of heritage.</p>
                </div>
            </article>
            <article class="card">
                <img src="images/riyadh.jpg" alt="Illustration of Riyadh's skyline with Kingdom Centre" loading="lazy">
                <div class="card-body">
                    <h3>Riyadh</h3>
                    <p>Explore the capital's skyline, historic districts, and cultural landmarks.</p>
                </div>
            </article>
            <article class="card">
                <img src="images/jeddah.jpg" alt="Illustration of Jeddah's waterfront along the Red Sea" loading="lazy">
                <div class="card-body">
                    <h3>Jeddah</h3>
                    <p>Walk along the Red Sea waterfront and discover the streets of historic Al-Balad.</p>
                </div>
            </article>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <a class="brand" href="index.php">Explore <span>Saudi</span></a>
        <p>&copy; 2026 Explore Saudi</p>
    </div>
</footer>
</body>
</html>
