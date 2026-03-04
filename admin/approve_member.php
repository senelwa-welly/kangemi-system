<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../registration-form.php?error=Admin login required");
    exit();
}

require "../verification/db.php";

if (!isset($_GET['id'])) {
    header("Location: dashboard.php?error=Invalid request");
    exit();
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("UPDATE members SET approved = 1 WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: dashboard.php?success=Member approved successfully");
} else {
    header("Location: dashboard.php?error=Approval failed");
}
exit();
