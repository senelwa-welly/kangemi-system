<?php
session_start();

// Capture flash messages
$success = $_SESSION['success'] ?? null;
$error   = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kangemi Ward Boda System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="validation.js"></script>

</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card p-4 shadow main-box w-100" style="max-width: 400px;">

    <h5 class="text-center text-danger fw-bold mb-3">
      KANGEMI WARD BODA TRANSPORT COOPERATIVE SOCIETY LTD
    </h5>

    <!-- Display flash messages -->
    <?php if($success): ?>
      <div class="alert alert-success mt-2 text-center">
        <?= htmlspecialchars($success) ?>
      </div>
    <?php endif; ?>

    <?php if($error): ?>
      <div class="alert alert-danger mt-2 text-center">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <!-- TABS -->
    <ul class="nav nav-tabs mb-3" role="tablist">
      <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#register">
          Register
        </button>
      </li>

      <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#login">
          Login
        </button>
      </li>

      <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#admin">
          Admin
        </button>
      </li>
    </ul>

    <div class="tab-content">

      <!-- REGISTER -->
      <div class="tab-pane fade show active" id="register">
        <form method="POST" action="verification/register.php">

          <input type="email" name="email" class="form-control mb-2"
                 placeholder="Email (Username)" required>

          <input type="password" name="password" class="form-control mb-2"
                 placeholder="Password" required>

          <input type="number" name="national_id" class="form-control mb-2"
                 placeholder="National ID" required>

          <input type="text" name="plate" class="form-control mb-2"
                 placeholder="Number Plate" required>

          <input type="text" name="reflector" class="form-control mb-3"
                 placeholder="Reflector Number" required>

          <button type="submit" class="btn btn-success w-100">
            Register
          </button>

        </form>
      </div>

    <!-- LOGIN -->
<div class="tab-pane fade" id="login">
  <form method="POST" action="verification/login.php">

    <input type="email" name="email" class="form-control mb-2"
           placeholder="Email" required>

    <input type="password" name="password" class="form-control mb-2"
           placeholder="Password" required>

    <!-- Single field for Reflector / ID / Plate -->
    <input type="text" name="identifier" class="form-control mb-3"
           placeholder="Reflector / National ID / Plate Number" required>

    <button type="submit" class="btn btn-primary w-100">
      Login
    </button>

  </form>
</div>


      <!-- ADMIN LOGIN -->
      <div class="tab-pane fade" id="admin">
        <form method="POST" action="admin/admin-login.php">

          <input type="text" name="username" class="form-control mb-2"
                 placeholder="Admin Username" required>

          <input type="password" name="password" class="form-control mb-2"
                 placeholder="Admin Password" required>

          <button type="submit" class="btn btn-warning w-100">
            Admin Login
          </button>

        </form>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
