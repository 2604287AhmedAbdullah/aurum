document.addEventListener('DOMContentLoaded', () => {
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

            if (!valid) e.preventDefault();
        });
    });
});
