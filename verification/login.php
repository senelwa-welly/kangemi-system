<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

require "db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

$email = trim($_POST['email']);
$password = trim($_POST['password']);
$identifier = trim($_POST['identifier']); // ONE FIELD

// 1️⃣ Fetch user by email
$stmt = $conn->prepare("SELECT * FROM members WHERE email=? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: ../registration-form.php?error=Member not found");
    exit();
}

$user = $result->fetch_assoc();

// 2️⃣ Password check
if (!password_verify($password, $user['password'])) {
    header("Location: ../registration-form.php?error=Wrong password");
    exit();
}

// 3️⃣ Identifier check (ANY ONE)
if (
    $identifier !== $user['national_id'] &&
    $identifier !== $user['plate'] &&
    $identifier !== $user['reflector']
) {
    header("Location: ../registration-form.php?error=ID / Plate / Reflector incorrect");
    exit();
}

// 4️⃣ Approval check
if ((int)$user['approved'] !== 1) {
    header("Location: ../registration-form.php?error=Account not approved yet");
    exit();
}

// 5️⃣ SUCCESS
$_SESSION['member_logged_in'] = true;
$_SESSION['member_id'] = $user['id'];
$_SESSION['member_email'] = $user['email'];

// 6️⃣ Redirect
header("Location: ../rider-web/rider-form.php");
exit();

// 6️⃣ SUCCESS MESSAGE + AUTO REDIRECT
echo "
<!DOCTYPE html>
<html>
<head>
  <meta http-equiv='refresh' content='2;url=../rider-web/rider-form.php'>
  <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='d-flex justify-content-center align-items-center vh-100'>
  <div class='alert alert-success text-center'>
    <h5>Login successful</h5>
    <p>Redirecting to your dashboard...</p>
  </div>
</body>
</html>
";
exit();
