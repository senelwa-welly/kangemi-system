<?php
session_start();
require "db.php";

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$national_id = trim($_POST['national_id'] ?? '');
$plate = trim($_POST['plate'] ?? '');
$reflector = trim($_POST['reflector'] ?? '');

// Validate
if (!$email || !$password || !$national_id || !$plate || !$reflector) {
    $_SESSION['error'] = "All fields are required!";
    header("Location: ../registration-form.php");
    exit();
}

// Check if user exists
$stmt = mysqli_prepare($conn, "SELECT id FROM members WHERE email=? OR national_id=? OR plate=? OR reflector=?");
mysqli_stmt_bind_param($stmt, "ssss", $email, $national_id, $plate, $reflector);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    $_SESSION['error'] = "User already exists! Please login.";
    header("Location: ../registration-form.php");
    exit();
}

// Hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Insert new user
$stmt = mysqli_prepare($conn, "INSERT INTO members (email, password, national_id, plate, reflector) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssss", $email, $hashed, $national_id, $plate, $reflector);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success'] = "Registration successful! contact admin for account approval to login.";
    header("Location: ../registration-form.php");
    exit();
} else {
    $_SESSION['error'] = "Registration failed. Try again.";
    header("Location: ../registration-form.php");
    exit();
}
