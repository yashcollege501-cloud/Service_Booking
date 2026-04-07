<?php
session_start();
if(!isset($_SESSION['email'])){
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>About Us</title>
<link rel="stylesheet" href="css/about.css">
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="nav-inner">
        <div class="logo">Multi-Service Booking</div>
        <a href="home.php" class="back-btn">Home</a>
    </div>
</header>

<!-- HERO SECTION -->
<section class="hero">
    <h1 class="animate">About Our Platform</h1>
    <p class="animate delay">We provide trusted professionals for your everyday needs.</p>
</section>

<!-- ABOUT CONTENT -->
<section class="about-section">
    <div class="about-text animate">
        <h2>Who We Are</h2>
        <p>
            Multi-Service Booking connects you with skilled professionals like electricians,
            plumbers, mechanics, and more. Our goal is to make booking services simple,
            fast, and reliable.
        </p>
    </div>

    <div class="about-image animate delay">
        <img src="images/team.jpg" alt="Team">
    </div>
</section>

<!-- SERVICES HIGHLIGHT -->
<section class="services">
    <h2 class="section-title animate">Why Choose Us?</h2>

    <div class="service-box animate">
        <h3>Verified Professionals</h3>
        <p>All service providers are trusted and experienced.</p>
    </div>

    <div class="service-box animate delay">
        <h3>Easy Booking</h3>
        <p>Book services in seconds with our smooth platform.</p>
    </div>

    <div class="service-box animate delay2">
        <h3>Fast Support</h3>
        <p>We provide quick assistance and confirmation.</p>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <p>© 2026 Multi-Service Booking | All Rights Reserved</p>
</footer>

<script src="js/about.js"></script>
</body>
</html>
