document.addEventListener('DOMContentLoaded', function() {
  const forms = document.querySelectorAll('form');

  forms.forEach(function(form) {
    form.addEventListener('submit', function(e) {
      let valid = true;
      const inputs = form.querySelectorAll('input[required]');

      inputs.forEach(function(input) {
        if(input.value.trim() === '') {
          valid = false;
          input.classList.add('is-invalid');
        } else {
          input.classList.remove('is-invalid');
        }
      });

      if(!valid) {
        e.preventDefault();
        alert('Please fill all required fields before submitting.');
      }
    });
  });
});
