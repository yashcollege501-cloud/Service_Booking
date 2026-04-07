<?php
session_start();
include "db.php";

header("Content-Type: application/json");

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if($email=='' || $password==''){
    echo json_encode(["status"=>"error","message"=>"All fields required"]);
    exit;
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo json_encode(["status"=>"error","message"=>"Invalid email format"]);
    exit;
}

$stmt = $conn->prepare("SELECT password FROM users WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows !== 1){
    echo json_encode(["status"=>"error","message"=>"User not found"]);
    exit;
}

$row = $result->fetch_assoc();

if(!password_verify($password, $row['password'])){
    echo json_encode(["status"=>"error","message"=>"Incorrect password"]);
    exit;
}

$_SESSION['email'] = $email;
echo json_encode(["status"=>"success"]);
