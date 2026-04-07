<?php
session_start();
if(!isset($_SESSION['email'])){
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Service Booking</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="nav-inner">
        <div class="logo">Multi-Service Booking</div>
        <div>
  <div class="profile-menu">
    <div class="profile-name" onclick="toggleMenu()">
        <?= $_SESSION['email']; ?> ☰
    </div>

    <div id="dropdownMenu" class="dropdown-menu">
        <a href="mybookings.php">My Bookings</a>
         <a href="about.php">about</a>
         <li><a href="#contact">Contact</a></li>
        <a href="logout.php">Logout</a>
        
        
    </div>
</div>

    
</div>

    </div>
</header>

<!-- SUCCESS MESSAGE -->
<?php if(isset($_SESSION['success'])){ 
    $msg = $_SESSION['success'];
    $type = (strpos($msg, '❌') !== false) ? 'error' : 'success';
?>
<div id="notify" class="notify <?= $type ?>">
    <?= $msg; ?>
</div>
<?php unset($_SESSION['success']); } ?>

<!-- TITLE -->
<div class="page-title">
    <h2>Choose a Service</h2>
</div>

<!-- SERVICES -->
<div class="services-wrapper">
    <div class="services-container">

        <div class="service-card electrician" onclick="openBooking('Electrician')">
            <span>Electrician</span>
        </div>
        <div class="service-card plumber" onclick="openBooking('Plumber')">
            <span>Plumber</span>
        </div>
        <div class="service-card mechanic" onclick="openBooking('Mechanic')">
            <span>Mechanic</span>
        </div>
        <div class="service-card welder" onclick="openBooking('Welder')">
            <span>Welder</span>
        </div>
        <div class="service-card carpenter" onclick="openBooking('Carpenter')">
            <span>Carpenter</span>
        </div>
        <div class="service-card ac" onclick="openBooking('AC Repair')">
            <span>AC Repair</span>
        </div>
        <div class="service-card painter" onclick="openBooking('Painter')">
            <span>Painter</span>
        </div>
        <div class="service-card computer" onclick="openBooking('Computer Repair')">
            <span>Computer Repair</span>
        </div>
        <div class="service-card cleaning" onclick="openBooking('Cleaning Service')">
            <span>Cleaning Service</span>
        </div>

    </div>
</div>

<!-- OVERLAY -->
<div id="overlay" onclick="closeBooking()"></div>

<!-- BOOKING MODAL -->
<div id="bookingBox">
    <form action="book.php" method="POST">
        <h3 id="serviceTitle">Service</h3>

        <input type="hidden" name="service" id="serviceInput">

        <input type="text" name="name" placeholder="Your Name" required>
        <textarea name="address" placeholder="Your Address" required></textarea>
        <input type="time" name="time" placeholder="Time" required>
        <input type="date" name="date" required>

        <button type="submit" name="confirm" class="btn primary">Confirm Booking</button>
        <button type="button" class="btn secondary" onclick="closeBooking()">Cancel</button>
    </form>
</div>


<!-- BOOKING MODAL -->
<div id="bookingBox">
    <form action="book.php" method="POST">
        <h3 id="serviceTitle">Service</h3>

        <input type="hidden" name="service" id="serviceInput">

        <input type="text" name="name" placeholder="Your Name" required>
        <textarea name="address" placeholder="Your Address" required></textarea>
        <input type="date" name="date" required>
        <input type="time" name="time" required>

        <button type="submit" name="confirm" class="btn primary">Confirm Booking</button>
        <button type="button" class="btn secondary" onclick="closeBooking()">Cancel</button>
    </form>
</div>

<!--footer--->
<!-- FOOTER -->
<footer class="footer" id="contact">
    <div class="footer-container">
        
        <div class="footer-left">
            <h3>Multi-Service Booking</h3>
            <p><b><i><u>Book today, no delay — trusted service all the way.</u></i></b></p>
        </div>

        <div class="footer-center">
            <p><a href="mailto:support@multiservice.com">📧 support@multiservice.com</a></p>
            <p><a href="tel:+919876543210">📞 +91 98765 43210</a></p>
        </div>

        <div class="footer-right">
            <p>© 2026 Multi-Service Booking</p>
            <p>All Rights Reserved</p>
        </div>

    </div>
</footer>
    



<script src="js/script.js"></script>
</body>
</html>
