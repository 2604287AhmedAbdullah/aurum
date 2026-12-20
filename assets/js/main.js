document.addEventListener('DOMContentLoaded', () => {
    // Mobile Nav
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');
    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', () => mainNav.classList.toggle('open'));
    }

    /* ---------- Home Hero Image Slider ---------- */
    const slider = document.getElementById('heroSlider');
    if (slider) {
        const slides = slider.querySelectorAll('.slide');
        const dots = slider.querySelectorAll('.slider-dot');
        let current = 0;

        const showSlide = (index) => {
            current = (index + slides.length) % slides.length;
            slides.forEach((s, i) => s.classList.toggle('active', i === current));
            dots.forEach((d, i) => d.classList.toggle('active', i === current));
        };

        const prevBtn = slider.querySelector('.prev');
        const nextBtn = slider.querySelector('.next');
        if (prevBtn) prevBtn.addEventListener('click', () => showSlide(current - 1));
        if (nextBtn) nextBtn.addEventListener('click', () => showSlide(current + 1));
        dots.forEach((dot, idx) => dot.addEventListener('click', () => showSlide(idx)));

        setInterval(() => showSlide(current + 1), 5000);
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
