<?php
// Show all errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

// Include database connection
include "db.php";

// Set JSON header
header("Content-Type: application/json");

// Get form inputs
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Validate inputs
if ($email == '' || $password == '') {
    echo json_encode(["status" => "error", "message" => "All fields required"]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "error", "message" => "Invalid email"]);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(["status" => "error", "message" => "Password too short"]);
    exit;
}

// Check if user already exists
$check = $conn->prepare("SELECT id FROM users WHERE email=?");
$check->bind_param("s", $email);
$check->execute();
$checkResult = $check->get_result();

if ($checkResult->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Email already registered"]);
    exit;
}

// Insert user into database
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users(email,password) VALUES(?,?)");
$stmt->bind_param("ss", $email, $hash);

if ($stmt->execute()) {

    // Send registration email using PHPMailer
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'dhawaleyash02@gmail.com'; // Your Gmail
        $mail->Password   = 'mpevbmaxopvesfoa';        // Your App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Must match SMTP email
        $mail->setFrom('dhawaleyash02@gmail.com', 'Registration');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Registration Successful';
        $mail->Body    = "Hi,<br><br>Your registration was successful!<br>Welcome to our website.<br><br>Regards,<br>Your Website Team";

        $mail->send();

        echo json_encode(["status" => "success", "message" => "Registration successful, email sent"]);
    } catch (Exception $e) {
        // Email failed, but registration still works
        echo json_encode([
            "status" => "success",
            "message" => "Registration successful, but email could not be sent. Mailer Error: {$mail->ErrorInfo}"
        ]);
    }

} else {
    echo json_encode(["status" => "error", "message" => "Registration failed"]);
}
?>
