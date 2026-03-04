<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

// simple admin credentials (you can later move this to DB)
$ADMIN_USER = "admin";
$ADMIN_PASS = "admin123";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../registration-form.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === $ADMIN_USER && $password === $ADMIN_PASS) {
    $_SESSION['admin_logged_in'] = true;
    header("Location: admin-dashboard.php");
    exit();
} else {
    header("Location: ../registration-form.php?error=Invalid admin credentials");
    exit();
}
