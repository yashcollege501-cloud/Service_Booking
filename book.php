<?php
session_start();
include "db.php";

// Include PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

// Get logged-in user's email from session
$email = $_SESSION['email'] ?? '';
if (!$email) {
    $_SESSION['success'] = "❌ Please login first!";
    header("Location: login.php");
    exit;
}

// Check if form is submitted
if (isset($_POST['confirm'])) {

    $service = $_POST['service'] ?? '';
    $name    = $_POST['name'] ?? '';
    $address = $_POST['address'] ?? '';
    $date    = $_POST['date'] ?? '';
    $time    = $_POST['time'] ?? '';  

    // Validate fields
    if (empty($service) || empty($name) || empty($address) || empty($date) || empty($time)) {
        $_SESSION['success'] = "❌ All fields are required!";
        header("Location: home.php");
        exit;
    }

    // Insert booking into database (Added time column)
    $stmt = $conn->prepare("INSERT INTO bookings(service, name, address, date, time, email) VALUES(?,?,?,?,?,?)");
    
    if (!$stmt) {
        $_SESSION['success'] = "❌ Database prepare error: " . $conn->error;
        header("Location: home.php");
        exit;
    }

    $stmt->bind_param("ssssss", $service, $name, $address, $date, $time, $email);

    if ($stmt->execute()) {

        // Send confirmation email
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'dhawaleyash02@gmail.com'; 
            $mail->Password   = 'mpevbmaxopvesfoa';        
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('dhawaleyash02@gmail.com', 'Service Booking');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Service Booking Confirmation';

            $mail->Body = "
                Hi $name,<br><br>
                Your booking for <b>$service</b> has been confirmed.<br><br>
                <b>Date:</b> $date <br>
                <b>Time:</b> $time <br>
                <b>Address:</b> $address <br><br>
                Thank you for choosing our services.<br><br>
                Regards,<br>
                Your Website Team
            ";

            $mail->send();

            $_SESSION['success'] = "✅ Service booked successfully! Confirmation email sent.";

        } catch (Exception $e) {
            $_SESSION['success'] = "✅ Service booked, but email could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }

    } else {
        $_SESSION['success'] = "❌ Booking failed! Database error: " . $conn->error;
    }

    header("Location: home.php");
    exit;
}
?>
