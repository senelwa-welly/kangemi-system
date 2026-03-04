<?php
session_start();
require "../verification/db.php"; // Adjust path
require __DIR__ . '/vendor/autoload.php'; // mPDF autoload

use Mpdf\Mpdf;

if (!isset($_SESSION['member_logged_in'])) {
    header("Location: ../registration-form.php?error=Please login first");
    exit();
}

$member_id = $_SESSION['member_id'];

// Fetch rider details
$stmt = $conn->prepare("SELECT * FROM rider_details WHERE member_id=? LIMIT 1");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$result = $stmt->get_result();
$rider = $result->fetch_assoc();

// Prepare HTML for PDF
$logo = __DIR__ . '/uploads1/logo.jpeg';
$passport = isset($rider['passport_photo']) ? __DIR__ . '/../uploads/' . $rider['passport_photo'] : '';
$signature = isset($rider['signature_photo']) ? __DIR__ . '/../uploads/' . $rider['signature_photo'] : '';

$html = '
<style>
body { font-family: Arial, sans-serif; font-size: 12px; }
h1,h2,h3,h4,h5,h6 { margin: 0; padding: 0; }
table { width: 100%; border-collapse: collapse; }
td, th { padding: 4px; vertical-align: top; }
.section-title { background: #eee; padding: 4px; font-weight: bold; }
img { max-width: 100%; height: auto; }
.text-center { text-align: center; }
.text-danger { color: red; }
.text-primary { color: #0d6efd; }
.fw-bold { font-weight: bold; }
.small { font-size: 10px; }
</style>

<div class="text-center">
    <img src="'.$logo.'" width="200" height="120">
    <h4 class="text-danger fw-bold">KANGEMI WARD BODA TRANSPORT COOPERATIVE SOCIETY LTD</h4>
    <p class="small">Tel: 0748296465 | Email: kangemiwardbodatranscoop@gmail.com<br>
    Location: Off Waiyaki Way, Next to Jam View Place Kangemi</p>
    <h5><u>REGISTRATION FORM</u></h5>
</div>

<hr>

<h6 class="section-title">PERSONAL INFORMATION</h6>
<table border="0">
<tr>
    <td><strong>Full Name:</strong> '.$rider['full_name'].'</td>
    <td><strong>ID No:</strong> '.$rider['id_no'].'</td>
</tr>
<tr>
    <td><strong>Gender:</strong> '.$rider['gender'].'</td>
    <td><strong>KRA PIN:</strong> '.$rider['kra_pin'].'</td>
</tr>
<tr>
    <td><strong>Date of Birth:</strong> '.$rider['dob'].'</td>
    <td></td>
</tr>
</table>

<h6 class="section-title">NEXT OF KIN</h6>
<table border="0">
<tr>
    <td><strong>Name:</strong> '.$rider['next_of_kin_name'].'</td>
    <td><strong>Contact:</strong> '.$rider['next_of_kin_contact'].'</td>
    <td><strong>Relationship:</strong> '.$rider['next_of_kin_relationship'].'</td>
</tr>
</table>

<h6 class="section-title">BODABODA INFORMATION</h6>
<table border="0">
<tr>
    <td><strong>Bike Plate:</strong> '.$rider['bike_plate'].'</td>
    <td><strong>Bike Make:</strong> '.$rider['bike_make'].'</td>
    <td><strong>Chassis No:</strong> '.$rider['chassis_no'].'</td>
</tr>
<tr>
    <td><strong>Reflector Size:</strong> '.$rider['reflector_size'].'</td>
</tr>
</table>

<h6 class="section-title">PHOTOS</h6>
<table border="0">
<tr>
    <td>Passport Photo:<br>'.($passport ? '<img src="'.$passport.'" width="120" height="120">' : 'N/A').'</td>
    <td>Signature:<br>'.($signature ? '<img src="'.$signature.'" width="120" height="60">' : 'N/A').'</td>
</tr>
</table>

<p class="text-primary"><strong>DISCLAIMER:</strong><br>
I confirm that the information I have given is correct, accurate, and true to the best of my knowledge. I understand this information will be used for the ID card and branded reflective jacket issued to me by Kangemi Ward Boda Transport Cooperative.</p>

<p class="text-danger">NB: THE REFLECTOR AND THE BADGE ARE PROPERTY OF THE STAGE AND SACCO</p>

<div class="text-center">
    <p>Thank you for joining KANGEMI WARD BODA TRANSPORT COOPERATIVE SOCIETY</p>
    <p><em>“Together we can – SAFETY • SECURE • HARDWORK • COMPLIANCE”</em></p>
</div>
';

// Generate PDF
$mpdf = new Mpdf();
$mpdf->WriteHTML($html);
$mpdf->Output('rider_registration.pdf', 'D'); // Force download
exit();
