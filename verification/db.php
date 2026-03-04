<?php
// db.php
$host = "localhost";
$user = "root";
$password = "";  // adjust if you have a password
$dbname = "kangemi_system"; // your DB name

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
