<?php
session_start();
require "../verification/db.php";

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../registration-form.php");
    exit();
}

$id = (int)($_GET['id'] ?? 0);

$result = mysqli_query($conn, "SELECT * FROM members WHERE id=$id");
$member = mysqli_fetch_assoc($result);

if (!$member) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $national_id = $_POST['national_id'];
    $plate = $_POST['plate'];
    $reflector = $_POST['reflector'];

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE members
         SET email=?, national_id=?, plate=?, reflector=?
         WHERE id=?"
    );
    mysqli_stmt_bind_param(
        $stmt,
        "ssssi",
        $email,
        $national_id,
        $plate,
        $reflector,
        $id
    );
    mysqli_stmt_execute($stmt);

    header("Location: dashboard.php?success=Member updated");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Member</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h4>Edit Member</h4>

<form method="POST">
  <input type="email" name="email" class="form-control mb-2"
         value="<?= htmlspecialchars($member['email']) ?>" required>

  <input type="text" name="national_id" class="form-control mb-2"
         value="<?= htmlspecialchars($member['national_id']) ?>" required>

  <input type="text" name="plate" class="form-control mb-2"
         value="<?= htmlspecialchars($member['plate']) ?>" required>

  <input type="text" name="reflector" class="form-control mb-2"
         value="<?= htmlspecialchars($member['reflector']) ?>" required>

  <button class="btn btn-primary">Save Changes</button>
  <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
</form>

</body>
</html>
