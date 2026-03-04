<?php
session_start();
require "../verification/db.php"; // Adjust path

// Ensure user is logged in
if (!isset($_SESSION['member_logged_in']) || !isset($_SESSION['member_id'])) {
    header("Location: ../registration-form.php?error=Please login first");
    exit();
}

$member_id = $_SESSION['member_id'];

// Fetch existing rider details
$stmt = $conn->prepare("SELECT * FROM rider_details WHERE member_id=? LIMIT 1");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$result = $stmt->get_result();
$rider = $result->fetch_assoc();

// Messages
$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rider Registration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="form.css">
</head>
<body>

<div class="container my-4">

<?php if($success): ?>
    <div class="alert alert-success text-center"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if($error): ?>
    <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form action="save-rider.php" method="POST" enctype="multipart/form-data">

<div class="row align-items-start">
    <!-- LEFT -->
    <div class="col-md-3 col-12 mb-3">
        <strong>REFLECTOR SIZE</strong><br>
        <?php
        $selected_sizes = isset($rider['reflector_size']) ? explode(',', $rider['reflector_size']) : [];
        $sizes = ['XL','XXL','XXXL'];
        foreach($sizes as $size):
        ?>
            <input type="checkbox" name="reflector_size[]" value="<?= $size ?>" <?= in_array($size,$selected_sizes)?'checked':'' ?> required> <?= $size ?><br>
        <?php endforeach; ?>
        <hr>
        <strong>PAYBILL:</strong><br>
        Business No: <b>400222</b><br>
        Account No: <b>69722228#Name</b>
    </div>

    <!-- CENTER -->
    <div class="col-md-6 col-12 text-center mb-3">
        <img src="uploads1/logo.jpeg" alt="Logo" class="logo mb-2" width="250px" height="150px"><br>
        <h5 class="text-danger fw-bold">
            KANGEMI WARD BODA TRANSPORT<br>
            COOPERATIVE SOCIETY LTD
        </h5>
        <p class="small">
            Tel: 0748296465 | Email: kangemiwardbodatranscoop@gmail.com<br>
            Location: Off Waiyaki Way, Next to Jam View Place Kangemi
        </p>
        <h6><u>REGISTRATION FORM</u></h6>
    </div>

    <!-- RIGHT -->
    <div class="col-md-3 col-12 text-center">
        <label class="fw-bold">PASSPORT PHOTO</label>
        <input type="file" name="passport_photo" class="form-control form-control-sm" accept="image/*" onchange="handlePassport(event)">
        <img id="passportPreview" class="img-thumbnail mt-2" 
             style="display:<?= $rider['passport_photo']?'block':'none' ?>; max-height:150px" 
             src="<?= $rider['passport_photo']?'../uploads/passports/'.$rider['passport_photo']:'' ?>">
        <small>Max 2MB</small>

        <label class="fw-bold mt-2">SIGNATURE</label>
        <input type="file" name="signature_photo" class="form-control form-control-sm" accept="image/*" onchange="handleSignature(event)">
        <img id="signaturePreview" class="img-thumbnail mt-2" 
             style="display:<?= $rider['signature_photo']?'block':'none' ?>; max-height:120px" 
             src="<?= $rider['signature_photo']?'../uploads/signatures/'.$rider['signature_photo']:'' ?>">

        <a href="../logout.php" class="btn btn-danger mt-3 w-100">Logout</a>
    </div>
</div>

<hr>

<!-- PERSONAL INFO -->
<h6 class="section-title">PERSONAL INFORMATION</h6>
<div class="row mb-2">
    <div class="col-md-8">
        <label>Full Name</label>
        <input type="text" name="full_name" class="form-control" value="<?= $rider['full_name'] ?? '' ?>" required>
    </div>
    <div class="col-md-4">
        <label>ID No</label>
        <input type="text" name="id_no" class="form-control" value="<?= $rider['id_no'] ?? '' ?>" required>
    </div>
</div>

<div class="row mb-2">
    <div class="col-md-4">
        Gender:<br>
        <input type="radio" name="gender" value="Male" <?= isset($rider['gender']) && $rider['gender']=='Male'?'checked':'' ?> required> Male
        <input type="radio" name="gender" value="Female" <?= isset($rider['gender']) && $rider['gender']=='Female'?'checked':'' ?> required> Female
    </div>
    <div class="col-md-4">
        <label>KRA PIN</label>
        <input type="text" name="kra_pin" class="form-control" value="<?= $rider['kra_pin'] ?? '' ?>" required>
    </div>
    <div class="col-md-4">
        <label>Date of Birth</label>
        <input type="date" name="dob" class="form-control" value="<?= $rider['dob'] ?? '' ?>" required>
    </div>
</div>

<!-- NEXT OF KIN -->
<h6 class="section-title">NEXT OF KIN</h6>
<div class="row mb-2">
    <div class="col-md-4"><input name="nok_name" class="form-control" placeholder="Full Name" value="<?= $rider['next_of_kin_name'] ?? '' ?>" required></div>
    <div class="col-md-4"><input name="nok_contact" class="form-control" placeholder="Contact" value="<?= $rider['next_of_kin_contact'] ?? '' ?>" required></div>
    <div class="col-md-4"><input name="nok_relationship" class="form-control" placeholder="Relationship" value="<?= $rider['next_of_kin_relationship'] ?? '' ?>" required></div>
</div>

<!-- BODA INFO -->
<h6 class="section-title">BODABODA INFORMATION</h6>
<div class="row mb-2">
    <div class="col-md-4"><input name="bike_plate" class="form-control" placeholder="Number Plate" value="<?= $rider['bike_plate'] ?? '' ?>" required></div>
    <div class="col-md-4"><input name="bike_make" class="form-control" placeholder="Bike Make" value="<?= $rider['bike_make'] ?? '' ?>" required></div>
    <div class="col-md-4"><input name="chassis_no" class="form-control" placeholder="Frame / Chassis No" value="<?= $rider['chassis_no'] ?? '' ?>" required></div>
</div>

<hr>

<!-- ACTIONS -->
<button type="submit" class="btn btn-success w-100">Save / Update Details</button>
<a href="download-pdf.php" class="btn btn-primary w-100 mt-2">Download PDF</a>

</form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf/0.10.1/html2pdf.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf/0.10.1/html2pdf.bundle.min.js"></script>
<script>
// Passport preview
function handlePassport(e){
    const f = e.target.files[0];
    if(!f) return;
    if(f.size > 2*1024*1024){
        alert("Passport must not exceed 2MB");
        e.target.value="";
        return;
    }
    const r = new FileReader();
    r.onload = ()=>{ 
        document.getElementById("passportPreview").src = r.result; 
        document.getElementById("passportPreview").style.display="block"; 
    };
    r.readAsDataURL(f);
}

// Signature preview
function handleSignature(e){
    const f = e.target.files[0];
    if(!f) return;
    if(f.size > 2*1024*1024){
        alert("Signature must not exceed 2MB");
        e.target.value="";
        return;
    }
    const r = new FileReader();
    r.onload = ()=>{ 
        document.getElementById("signaturePreview").src = r.result; 
        document.getElementById("signaturePreview").style.display="block"; 
    };
    r.readAsDataURL(f);
}

// Form validation
document.addEventListener('DOMContentLoaded', function(){
    const forms = document.querySelectorAll('form');
    forms.forEach(function(form){
        form.addEventListener('submit', function(e){
            let valid = true;
            const inputs = form.querySelectorAll('input[required]');
            inputs.forEach(function(input){
                if(input.type !== 'file' && input.value.trim() === ''){
                    valid = false;
                    input.classList.add('is-invalid');
                } else input.classList.remove('is-invalid');
            });
            if(!valid){ 
                e.preventDefault(); 
                alert('Please fill all required fields before submitting.'); 
            }
        });
    });

    // Persist existing uploaded images after refresh
    const passportPreview = document.getElementById("passportPreview");
    const signaturePreview = document.getElementById("signaturePreview");

    if(passportPreview && passportPreview.src && passportPreview.src.includes("../uploads/passports/")){
        passportPreview.style.display = "block";
    }
    if(signaturePreview && signaturePreview.src && signaturePreview.src.includes("../uploads/signatures/")){
        signaturePreview.style.display = "block";
    }
});

// Download PDF
function downloadPDF(){
    html2pdf().from(document.body).save('form.pdf');
}
</script>

</body>
</html>
