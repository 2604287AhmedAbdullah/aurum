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
});
