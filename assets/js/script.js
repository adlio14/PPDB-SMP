// Form validation
(function () {
  'use strict'
  var forms = document.querySelectorAll('.needs-validation')
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
})()

// Show/hide upload fields based on selected registration path
document.addEventListener('DOMContentLoaded', function() {
    const jalurSelect = document.getElementById('jalur');
    if (jalurSelect) {
        jalurSelect.addEventListener('change', function() {
            const selectedJalur = this.value;
            const uploadFields = {
                'Prestasi Akademik': 'dokumen-akademik',
                'Prestasi Non-Akademik': 'dokumen-non-akademik',
                'Afirmasi': 'dokumen-afirmasi'
            };

            // Hide all upload divs
            document.querySelectorAll('.dokumen-upload').forEach(div => {
                div.style.display = 'none';
                // Remove 'required' from inputs within hidden divs
                div.querySelectorAll('input').forEach(input => {
                    if (input.classList.contains('required-input')) {
                        input.required = false;
                    }
                });
            });

            // Show the relevant div and set required attributes
            if (uploadFields[selectedJalur]) {
                const divToShow = document.getElementById(uploadFields[selectedJalur]);
                divToShow.style.display = 'block';
                // Add 'required' to inputs with the 'required-input' class within the visible div
                divToShow.querySelectorAll('input').forEach(input => {
                    if (input.classList.contains('required-input')) {
                        input.required = true;
                    }
                });
            }
        });
    }
});