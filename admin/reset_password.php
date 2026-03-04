<?php
session_start();
require "../verification/db.php";

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../registration-form.php");
    exit();
}

$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['password'];

    if (strlen($newPassword) < 6) {
        $error = "Password must be at least 6 characters";
    } else {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE members SET password=? WHERE id=?"
        );
        mysqli_stmt_bind_param($stmt, "si", $hashed, $id);
        mysqli_stmt_execute($stmt);

        header("Location: dashboard.php?success=Password reset");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Reset Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h4>Reset Member Password</h4>

<?php if(isset($error)): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
  <input type="password" name="password" class="form-control mb-2"
         placeholder="New Password" required>
  <button class="btn btn-warning">Reset Password</button>
  <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
</form>

</body>
</html>
