<?php
session_start();
require "../verification/db.php"; // Adjust path

// Debugging: show all PHP errors
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if user is logged in
if(!isset($_SESSION['member_logged_in']) || !isset($_SESSION['member_id'])){
    header("Location: ../registration-form.php?error=Please login first");
    exit();
}

$member_id = $_SESSION['member_id'];

// Upload directories
$passport_dir = "../uploads/passports/";
$signature_dir = "../uploads/signatures/";
if(!is_dir($passport_dir)) mkdir($passport_dir, 0777, true);
if(!is_dir($signature_dir)) mkdir($signature_dir, 0777, true);

// Uploaded files
$passport_file = $_FILES['passport_photo']['name'] ?? null;
$signature_file = $_FILES['signature_photo']['name'] ?? null;

$passport_name = null;
$signature_name = null;

if($passport_file){
    $ext = pathinfo($passport_file, PATHINFO_EXTENSION);
    $passport_name = $member_id . "." . $ext;
    if(!move_uploaded_file($_FILES['passport_photo']['tmp_name'], $passport_dir . $passport_name)){
        die("Failed to upload passport photo.");
    }
}

if($signature_file){
    $ext = pathinfo($signature_file, PATHINFO_EXTENSION);
    $signature_name = $member_id . "." . $ext;
    if(!move_uploaded_file($_FILES['signature_photo']['tmp_name'], $signature_dir . $signature_name)){
        die("Failed to upload signature photo.");
    }
}

// Form data
$full_name = $_POST['full_name'] ?? '';
$gender = $_POST['gender'] ?? '';
$id_no = $_POST['id_no'] ?? '';
$kra_pin = $_POST['kra_pin'] ?? '';
$dob = $_POST['dob'] ?? '';
$nok_name = $_POST['nok_name'] ?? '';
$nok_contact = $_POST['nok_contact'] ?? '';
$nok_relationship = $_POST['nok_relationship'] ?? '';
$bike_plate = $_POST['bike_plate'] ?? '';
$bike_make = $_POST['bike_make'] ?? '';
$chassis_no = $_POST['chassis_no'] ?? '';
$reflector_size = isset($_POST['reflector_size']) ? implode(',', $_POST['reflector_size']) : '';

// Debug: show submitted data
echo "<pre>";
print_r($_POST);
print_r($_FILES);
echo "</pre>";

// Check existing record
$stmt = $conn->prepare("SELECT id FROM rider_details WHERE member_id=? LIMIT 1");
if(!$stmt){ die("Prepare failed: ".$conn->error); }
$stmt->bind_param("i",$member_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    // UPDATE
    $stmt = $conn->prepare("UPDATE rider_details SET 
        full_name=?, gender=?, id_no=?, kra_pin=?, dob=?,
        next_of_kin_name=?, next_of_kin_contact=?, next_of_kin_relationship=?,
        bike_plate=?, bike_make=?, chassis_no=?, reflector_size=?,
        passport_photo=COALESCE(?,passport_photo),
        signature_photo=COALESCE(?,signature_photo),
        updated_at=NOW()
        WHERE member_id=?");
    if(!$stmt){ die("Prepare failed: ".$conn->error); }
    $stmt->bind_param(
        "ssssssssssssssi",
        $full_name,$gender,$id_no,$kra_pin,$dob,
        $nok_name,$nok_contact,$nok_relationship,
        $bike_plate,$bike_make,$chassis_no,$reflector_size,
        $passport_name,$signature_name,
        $member_id
    );
    if(!$stmt->execute()){ die("Execute failed: ".$stmt->error); }
} else {
    // INSERT
    $stmt = $conn->prepare("INSERT INTO rider_details
        (member_id, full_name, gender, id_no, kra_pin, dob,
        next_of_kin_name, next_of_kin_contact, next_of_kin_relationship,
        bike_plate, bike_make, chassis_no, reflector_size,
        passport_photo, signature_photo, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
    if(!$stmt){ die("Prepare failed: ".$conn->error); }
    $stmt->bind_param(
        "issssssssssssss",
        $member_id, $full_name,$gender,$id_no,$kra_pin,$dob,
        $nok_name,$nok_contact,$nok_relationship,
        $bike_plate,$bike_make,$chassis_no,$reflector_size,
        $passport_name,$signature_name
    );
    if(!$stmt->execute()){ die("Execute failed: ".$stmt->error); }
}

header("Location: rider-form.php?success=Details saved successfully");
exit();
