// Cart count management
function updateCartCount(count) {
    const badges = document.querySelectorAll('.cart-count');
    badges.forEach(badge => {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'flex' : 'none';
    });
}

// Add to cart via AJAX
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.add-to-cart-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = form.querySelector('[type=submit]');
            const original = btn.innerHTML;
            btn.innerHTML = '<svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Добавление...';
            btn.disabled = true;

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    updateCartCount(data.cart_count);
                    btn.innerHTML = '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Добавлено!';
                    btn.classList.remove('bg-orange-500', 'hover:bg-orange-400');
                    btn.classList.add('bg-emerald-600');
                    setTimeout(() => {
                        btn.innerHTML = original;
                        btn.disabled = false;
                        btn.classList.add('bg-orange-500', 'hover:bg-orange-400');
                        btn.classList.remove('bg-emerald-600');
                    }, 2000);
                }
            })
            .catch(() => {
                btn.innerHTML = original;
                btn.disabled = false;
            });
        });
    });

    // Period price update
    document.querySelectorAll('[data-product-id]').forEach(container => {
        const periodBtns = container.querySelectorAll('.period-btn');
        const priceDisplay = container.querySelector('.price-display');
        const periodInput = container.querySelector('input[name=period]');

        periodBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                periodBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                if (periodInput) periodInput.value = this.dataset.period;

                const productId = container.dataset.productId;
                fetch(`/api/price?product_id=${productId}&period=${this.dataset.period}`)
                    .then(r => r.json())
                    .then(data => {
                        if (priceDisplay) priceDisplay.textContent = data.formatted;
                    });
            });
        });
    });
});
