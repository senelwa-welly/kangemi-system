// ---------------------------
// Handle Passport Preview
// ---------------------------
function handlePassport(e) {
  const f = e.target.files[0];
  if (!f) return;

  if (f.size > 2 * 1024 * 1024) {
    alert("Passport must not exceed 2MB");
    e.target.value = "";
    return;
  }

  const reader = new FileReader();
  reader.onload = () => {
    const preview = document.getElementById("passportPreview");
    preview.src = reader.result;
    preview.style.display = "block";
  };
  reader.readAsDataURL(f);
}

// ---------------------------
// Handle Signature Preview
// ---------------------------
function handleSignature(e) {
  const f = e.target.files[0];
  if (!f) return;

  if (f.size > 2 * 1024 * 1024) {
    alert("Signature must not exceed 2MB");
    e.target.value = "";
    return;
  }

  const reader = new FileReader();
  reader.onload = () => {
    const preview = document.getElementById("signaturePreview");
    preview.src = reader.result;
    preview.style.display = "block";
  };
  reader.readAsDataURL(f);
}

// ---------------------------
// Show existing images from DB on page load
// ---------------------------
document.addEventListener("DOMContentLoaded", function () {
  const passportPreview = document.getElementById("passportPreview");
  const signaturePreview = document.getElementById("signaturePreview");

  // Only show if src exists (set by PHP)
  if (passportPreview && passportPreview.src && passportPreview.src.trim() !== "") {
    passportPreview.style.display = "block";
  }

  if (signaturePreview && signaturePreview.src && signaturePreview.src.trim() !== "") {
    signaturePreview.style.display = "block";
  }

  // ---------------------------
  // Form Validation
  // ---------------------------
  const forms = document.querySelectorAll("form");
  forms.forEach(function (form) {
    form.addEventListener("submit", function (e) {
      let valid = true;
      const inputs = form.querySelectorAll("input[required]");

      inputs.forEach(function (input) {
        if (input.type !== "file" && input.value.trim() === "") {
          valid = false;
          input.classList.add("is-invalid");
        } else {
          input.classList.remove("is-invalid");
        }
      });

      if (!valid) {
        e.preventDefault();
        alert("Please fill all required fields before submitting.");
      }
    });
  });
});

// ---------------------------
// PDF Download (optional)
// ---------------------------
function downloadPDF() {
  var element = document.body;
  html2pdf().from(element).save("form.pdf");
}
