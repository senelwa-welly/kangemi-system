<?php
session_start();
require "../verification/db.php";

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../registration-form.php");
    exit();
}

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = mysqli_prepare($conn, "DELETE FROM members WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

header("Location: dashboard.php?success=Member deleted");
exit();
