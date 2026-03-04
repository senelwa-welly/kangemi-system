<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../registration-form.php?error=Admin login required");
    exit();
}

require "../verification/db.php";

/* =========================
   HANDLE ACTIONS
========================= */

$message = "";
$type = "";

// APPROVE MEMBER
if (isset($_POST['approve_id'])) {
    $id = $_POST['approve_id'];
    $stmt = $conn->prepare("UPDATE members SET approved=1 WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $message = "Member approved successfully";
    $type = "success";
}

// DELETE MEMBER
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM members WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $message = "Member deleted permanently";
    $type = "danger";
}

// RESET PASSWORD
if (isset($_POST['reset_id'])) {
    $id = $_POST['reset_id'];
    $newPassword = "Boda" . rand(1000,9999);
    $hashed = password_hash($newPassword, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE members SET password=? WHERE id=?");
    $stmt->bind_param("si", $hashed, $id);
    $stmt->execute();

    $message = "Password reset successfully. New password: $newPassword";
    $type = "warning";
}

// EDIT MEMBER
if (isset($_POST['edit_id'])) {
    $id = $_POST['edit_id'];
    $national_id = $_POST['national_id'];
    $plate = $_POST['plate'];
    $reflector = $_POST['reflector'];

    $stmt = $conn->prepare(
        "UPDATE members SET national_id=?, plate=?, reflector=? WHERE id=?"
    );
    $stmt->bind_param("sssi", $national_id, $plate, $reflector, $id);
    $stmt->execute();

    $message = "Member details updated successfully";
    $type = "success";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

<h4 class="mb-3">Members Approval Dashboard</h4>

<?php if ($message): ?>
  <div class="alert alert-<?= $type ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>Email</th>
      <th>National ID</th>
      <th>Plate</th>
      <th>Reflector</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
  </thead>

  <tbody>
<?php
$result = $conn->query("SELECT * FROM members ORDER BY id DESC");

while ($row = $result->fetch_assoc()):
?>
<tr>
<form method="POST">
  <td><?= htmlspecialchars($row['email']) ?></td>

  <td>
    <input type="text" name="national_id"
           value="<?= htmlspecialchars($row['national_id']) ?>"
           class="form-control form-control-sm">
  </td>

  <td>
    <input type="text" name="plate"
           value="<?= htmlspecialchars($row['plate']) ?>"
           class="form-control form-control-sm">
  </td>

  <td>
    <input type="text" name="reflector"
           value="<?= htmlspecialchars($row['reflector']) ?>"
           class="form-control form-control-sm">
  </td>

  <td>
    <?= $row['approved']
        ? "<span class='text-success fw-bold'>Approved</span>"
        : "<span class='text-warning fw-bold'>Pending</span>" ?>
  </td>

  <td class="d-flex gap-1 flex-wrap">

    <?php if (!$row['approved']): ?>
      <button name="approve_id" value="<?= $row['id'] ?>"
              class="btn btn-success btn-sm">Approve</button>
    <?php endif; ?>

    <button name="edit_id" value="<?= $row['id'] ?>"
            class="btn btn-primary btn-sm">Save</button>

    <button name="reset_id" value="<?= $row['id'] ?>"
            class="btn btn-warning btn-sm"
            onclick="return confirm('Reset password for this member?')">
      Reset PW
    </button>

    <button name="delete_id" value="<?= $row['id'] ?>"
            class="btn btn-danger btn-sm"
            onclick="return confirm('Delete this member permanently?')">
      Delete
    </button>

  </td>
</form>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<a href="../logout.php" class="btn btn-danger mt-3">Logout</a>

</body>
</html>
