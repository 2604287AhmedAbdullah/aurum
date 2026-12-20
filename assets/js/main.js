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

    /* ---------- Shopping Cart (localStorage) ---------- */
    const CART_KEY = 'aurum_jewelry_cart';

    const getCart = () => {
        try {
            return JSON.parse(localStorage.getItem(CART_KEY)) || [];
        } catch {
            return [];
        }
    };

    const saveCart = (cart) => {
        localStorage.setItem(CART_KEY, JSON.stringify(cart));
        updateNavBadge();
    };

    const updateNavBadge = () => {
        const badge = document.getElementById('navCartCount');
        if (!badge) return;
        const count = getCart().reduce((sum, item) => sum + item.qty, 0);
        badge.textContent = count;
    };

    // Clear cart if PHP flagged a completed order
    if (document.body.dataset.clearCart === '1' || document.getElementById('clearCartFlag')) {
        localStorage.removeItem(CART_KEY);
    }
    updateNavBadge();

    const cartItemsEl = document.getElementById('cartItems');
    const cartTotalEl = document.getElementById('cartTotal');
    const cartJsonInput = document.getElementById('cartJsonInput');

    const renderCart = () => {
        if (!cartItemsEl || !cartTotalEl) return;
        const cart = getCart();

        if (cart.length === 0) {
            cartItemsEl.innerHTML = '<p style="color:#6c655c;">Your shopping cart is empty.</p>';
            cartTotalEl.textContent = '$0.00';
            if (cartJsonInput) cartJsonInput.value = '[]';
            return;
        }

        let total = 0;
        cartItemsEl.innerHTML = '';

        cart.forEach((item) => {
            const lineTotal = item.price * item.qty;
            total += lineTotal;

            const row = document.createElement('div');
            row.className = 'cart-item';
            row.innerHTML = `
                <div>
                    <strong>${escapeHtml(item.name)}</strong><br>
                    <span>$${item.price.toFixed(2)} &times; ${item.qty}</span>
                    <div class="qty-controls">
                        <button type="button" class="qty-btn" data-action="dec" data-id="${item.id}">-</button>
                        <span>${item.qty}</span>
                        <button type="button" class="qty-btn" data-action="inc" data-id="${item.id}">+</button>
                        <button type="button" class="qty-btn" data-action="rem" data-id="${item.id}" title="Remove">&times;</button>
                    </div>
                </div>
                <strong>$${lineTotal.toFixed(2)}</strong>
            `;
            cartItemsEl.appendChild(row);
        });

        cartTotalEl.textContent = '$' + total.toFixed(2);
        if (cartJsonInput) cartJsonInput.value = JSON.stringify(cart);
    };

    const addToCart = (product) => {
        const cart = getCart();
        const existing = cart.find((i) => i.id === product.id);
        if (existing) {
            if (existing.qty < product.stock) {
                existing.qty += 1;
            } else {
                alert(`Only ${product.stock} left in stock for ${product.name}.`);
                return;
            }
        } else {
            cart.push({ id: product.id, name: product.name, price: product.price, stock: product.stock, qty: 1 });
        }
        saveCart(cart);
        renderCart();
    };

    document.querySelectorAll('.add-to-cart-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const stock = parseInt(btn.dataset.stock, 10) || 0;
            if (stock <= 0) {
                alert('This item is currently out of stock.');
                return;
            }
            addToCart({
                id: parseInt(btn.dataset.id, 10),
                name: btn.dataset.name,
                price: parseFloat(btn.dataset.price),
                stock: stock
            });
        });
    });

    if (cartItemsEl) {
        cartItemsEl.addEventListener('click', (e) => {
            const btn = e.target.closest('.qty-btn');
            if (!btn) return;
            const id = parseInt(btn.dataset.id, 10);
            const action = btn.dataset.action;
            let cart = getCart();
            const item = cart.find((i) => i.id === id);
            if (!item) return;

            if (action === 'inc') {
                if (item.qty < item.stock) item.qty += 1;
                else alert(`Maximum available stock (${item.stock}) reached.`);
            } else if (action === 'dec') {
                item.qty -= 1;
                if (item.qty <= 0) cart = cart.filter((i) => i.id !== id);
            } else if (action === 'rem') {
                cart = cart.filter((i) => i.id !== id);
            }
            saveCart(cart);
            renderCart();
        });
        renderCart();
    }

    /* ---------- Shop Category Filter & Search ---------- */
    const filterButtons = document.querySelectorAll('.filter-btn');
    const searchInput = document.getElementById('shopSearch');
    const productCards = document.querySelectorAll('.product-card');
    let activeCategory = 'all';

    const applyShopFilters = () => {
        const term = (searchInput ? searchInput.value : '').trim().toLowerCase();
        let visibleCount = 0;

        productCards.forEach((card) => {
            const cat = card.dataset.category;
            const name = (card.dataset.name || '').toLowerCase();
            const desc = (card.dataset.desc || '').toLowerCase();

            const matchCategory = activeCategory === 'all' || cat === activeCategory;
            const matchSearch = term === '' || name.includes(term) || desc.includes(term);

            if (matchCategory && matchSearch) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        const emptyMsg = document.getElementById('noProductsMsg');
        if (emptyMsg) emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
    };

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            filterButtons.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            activeCategory = btn.dataset.category;
            applyShopFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyShopFilters);
    }

    /* ---------- Gallery Lightbox Modal ---------- */
    const lightbox = document.getElementById('galleryLightbox');
    if (lightbox) {
        const lbImg = document.getElementById('lbImage');
        const lbTitle = document.getElementById('lbTitle');
        const lbDate = document.getElementById('lbDate');
        const lbDesc = document.getElementById('lbDesc');
        const lbClose = document.getElementById('lbClose');

        document.querySelectorAll('.gallery-card').forEach((card) => {
            card.addEventListener('click', () => {
                lbImg.src = card.dataset.image;
                lbImg.alt = card.dataset.title;
                lbTitle.textContent = card.dataset.title;
                lbDate.textContent = card.dataset.date;
                lbDesc.textContent = card.dataset.description;
                lightbox.classList.add('open');
            });
        });

        const closeLightbox = () => lightbox.classList.remove('open');
        if (lbClose) lbClose.addEventListener('click', closeLightbox);
        lightbox.addEventListener('click', (e) => { if (e.target === lightbox) closeLightbox(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeLightbox(); });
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
            clearFormErrors(form);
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

            // Registration password length & match
            if (formType === 'register') {
                const pwd = form.querySelector('input[name="password"]');
                const confirm = form.querySelector('input[name="confirm_password"]');
                if (pwd && pwd.value.length < 6) {
                    showFieldError(pwd, 'Password must be at least 6 characters.');
                    valid = false;
                }
                if (pwd && confirm && pwd.value !== confirm.value) {
                    showFieldError(confirm, 'Passwords do not match.');
                    valid = false;
                }
            }

            // Checkout cart check
            if (formType === 'checkout') {
                const cart = getCart();
                if (cart.length === 0) {
                    alert('Your cart is empty. Add at least one item before checking out.');
                    valid = false;
                } else if (cartJsonInput) {
                    cartJsonInput.value = JSON.stringify(cart);
                }
            }

            // Admin product numeric validation
            if (formType === 'product') {
                const price = form.querySelector('input[name="price"]');
                const stock = form.querySelector('input[name="stock"]');
                if (price && (isNaN(parseFloat(price.value)) || parseFloat(price.value) <= 0)) {
                    showFieldError(price, 'Price must be greater than 0.');
                    valid = false;
                }
                if (stock && (isNaN(parseInt(stock.value, 10)) || parseInt(stock.value, 10) < 0)) {
                    showFieldError(stock, 'Stock cannot be negative.');
                    valid = false;
                }
            }

            if (!valid) e.preventDefault();
        });
    });

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, (m) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[m]));
    }
});
