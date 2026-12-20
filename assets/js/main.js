document.addEventListener('DOMContentLoaded', () => {
    // Mobile Navigation
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');
    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', () => mainNav.classList.toggle('open'));
    }
    
    const showFieldError = (input, msg) => {
        let err = input.parentElement.querySelector('.field-error');
        if (!err) {
            err = document.createElement('span');
            err.className = 'field-error';
            input.parentElement.appendChild(err);
        }
        err.textContent = msg;
    };

    const clearFormErrors = (form) => {
        form.querySelectorAll('.field-error').forEach((el) => el.remove());
    };

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    document.querySelectorAll('form[data-validate]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            clearFormErrors();
            let valid = true;
            const formType = form.dataset.validate;

            // Required fields check
            form.querySelectorAll('[data-required="true"]').forEach((field) => {
                if (!field.value.trim()) {
                    showFieldError(field, 'This field is required.');
                    valid = false;
                }
            });

            // Email check
            form.querySelectorAll('input[type="email"]').forEach((field) => {
                if (field.value.trim() && !emailRegex.test(field.value.trim())) {
                    showFieldError(field, 'Please enter a valid email address.');
                    valid = false;
                }
            });

            // Phone check
            const phoneField = form.querySelector('input[name="phone"]');
            if (phoneField && phoneField.value.trim() && !/^[0-9+\-\s()]{7,20}$/.test(phoneField.value.trim())) {
                showFieldError(phoneField, 'Enter a valid phone number (7–20 digits/symbols).');
                valid = false;
            }

            if (!valid) e.preventDefault();
        });
    });
});
