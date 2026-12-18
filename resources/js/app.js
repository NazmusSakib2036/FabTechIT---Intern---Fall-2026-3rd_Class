document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    // Toast notification helper
    window.showToast = function (message, type = 'success') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        const bgClass = type === 'error'
            ? 'bg-rose-950 text-white border-rose-800'
            : 'bg-[#161513] text-white border-stone-700';

        toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-xl border shadow-xl text-sm font-medium transition-all duration-300 translate-y-2 opacity-0 ${bgClass}`;
        toast.innerHTML = `
            <span class="w-2 h-2 rounded-full ${type === 'error' ? 'bg-rose-400' : 'bg-emerald-400'} shrink-0"></span>
            <span>${escapeHtml(message)}</span>
        `;

        container.appendChild(toast);
        requestAnimationFrame(() => {
            toast.classList.remove('translate-y-2', 'opacity-0');
        });

        setTimeout(() => {
            toast.classList.add('translate-y-2', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 3400);
    };

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    // AJAX Quick Add to Cart
    document.querySelectorAll('form[data-ajax-cart]').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            const originalHtml = btn ? btn.innerHTML : '';

            if (btn) {
                btn.disabled = true;
                btn.classList.add('btn-loading');
                btn.innerHTML = '<span class="inline-block w-4 h-4 border-2 border-current border-t-transparent rounded-full animate-spin"></span>';
            }

            try {
                const formData = new FormData(form);
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                const data = await res.json();
                if (res.ok && data.ok) {
                    document.querySelectorAll('[data-cart-badge]').forEach((badge) => {
                        badge.textContent = data.cart_count;
                        badge.classList.toggle('hidden', Number(data.cart_count) === 0);
                    });
                    window.showToast(data.message || 'Added to cart', 'success');
                } else {
                    window.showToast(data.message || 'Could not add item to cart.', 'error');
                }
            } catch {
                window.showToast('Network error. Please try again.', 'error');
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.classList.remove('btn-loading');
                    btn.innerHTML = originalHtml;
                }
            }
        });
    });

    // AJAX Wishlist Toggle
    document.querySelectorAll('form[data-ajax-wishlist]').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');

            try {
                const formData = new FormData(form);
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                if (res.status === 401) {
                    window.location.href = '/login';
                    return;
                }

                const data = await res.json();
                if (res.ok && data.ok) {
                    document.querySelectorAll('[data-wishlist-badge]').forEach((badge) => {
                        badge.textContent = data.wishlist_count;
                        badge.classList.toggle('hidden', Number(data.wishlist_count) === 0);
                    });

                    const icon = btn?.querySelector('svg');
                    if (icon) {
                        if (data.added) {
                            icon.classList.add('fill-rose-500', 'text-rose-500');
                            icon.classList.remove('text-stone-600');
                        } else {
                            icon.classList.remove('fill-rose-500', 'text-rose-500');
                            icon.classList.add('text-stone-600');
                        }
                    }

                    const label = btn?.querySelector('[data-wishlist-label]');
                    if (label) {
                        label.textContent = data.added ? 'Saved to Wishlist' : 'Add to Wishlist';
                    }

                    window.showToast(data.message, 'success');
                }
            } catch {
                window.showToast('Unable to update wishlist.', 'error');
            }
        });
    });

    // Form submit loading indicator for standard forms
    document.querySelectorAll('form[data-submit-loading]').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.classList.add('btn-loading');
                const text = btn.getAttribute('data-loading-text');
                if (text) {
                    btn.textContent = text;
                }
            }
        });
    });

    // Mobile drawer toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-toggle');
    const mobileDrawer = document.getElementById('mobile-drawer');
    const mobileCloseBtn = document.getElementById('mobile-drawer-close');
    if (mobileMenuBtn && mobileDrawer) {
        const toggleDrawer = (open) => {
            mobileDrawer.classList.toggle('hidden', !open);
            document.body.classList.toggle('overflow-hidden', open);
        };
        mobileMenuBtn.addEventListener('click', () => toggleDrawer(true));
        mobileCloseBtn?.addEventListener('click', () => toggleDrawer(false));
        mobileDrawer.querySelector('[data-backdrop]')?.addEventListener('click', () => toggleDrawer(false));
    }

    // Search overlay toggle
    const searchToggle = document.getElementById('search-overlay-toggle');
    const searchBar = document.getElementById('search-overlay');
    const searchClose = document.getElementById('search-overlay-close');
    if (searchToggle && searchBar) {
        searchToggle.addEventListener('click', () => {
            searchBar.classList.toggle('hidden');
            if (!searchBar.classList.contains('hidden')) {
                searchBar.querySelector('input')?.focus();
            }
        });
        searchClose?.addEventListener('click', () => searchBar.classList.add('hidden'));
    }

    // Hero Carousel
    const heroSlider = document.getElementById('hero-slider');
    if (heroSlider) {
        const slides = heroSlider.querySelectorAll('[data-hero-slide]');
        const dots = heroSlider.querySelectorAll('[data-hero-dot]');
        let current = 0;

        const showSlide = (idx) => {
            slides.forEach((s, i) => {
                s.classList.toggle('opacity-100', i === idx);
                s.classList.toggle('opacity-0', i !== idx);
                s.classList.toggle('pointer-events-none', i !== idx);
            });
            dots.forEach((d, i) => {
                d.classList.toggle('bg-white', i === idx);
                d.classList.toggle('w-8', i === idx);
                d.classList.toggle('bg-white/40', i !== idx);
                d.classList.toggle('w-2.5', i !== idx);
            });
            current = idx;
        };

        dots.forEach((dot, i) => dot.addEventListener('click', () => showSlide(i)));
        if (slides.length > 1) {
            setInterval(() => showSlide((current + 1) % slides.length), 6500);
        }
    }

    // Product Gallery Thumbnail Switcher
    const mainImage = document.getElementById('product-main-image');
    if (mainImage) {
        document.querySelectorAll('[data-gallery-thumb]').forEach((thumb) => {
            thumb.addEventListener('click', () => {
                const src = thumb.getAttribute('data-gallery-thumb');
                if (src) {
                    mainImage.src = src;
                    document.querySelectorAll('[data-gallery-thumb]').forEach((t) => {
                        t.classList.remove('ring-2', 'ring-[#161513]');
                    });
                    thumb.classList.add('ring-2', 'ring-[#161513]');
                }
            });
        });
    }

    // Admin Delete Confirmation Modal
    const confirmModal = document.getElementById('admin-confirm-modal');
    if (confirmModal) {
        const confirmTitle = document.getElementById('confirm-modal-title');
        const confirmBody = document.getElementById('confirm-modal-body');
        const confirmAction = document.getElementById('confirm-modal-submit');
        let pendingForm = null;

        document.querySelectorAll('form[data-confirm]').forEach((form) => {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                pendingForm = form;
                confirmTitle.textContent = form.getAttribute('data-confirm-title') || 'Confirm Action';
                confirmBody.textContent = form.getAttribute('data-confirm') || 'Are you sure you want to proceed?';
                confirmModal.classList.remove('hidden');
            });
        });

        confirmModal.querySelectorAll('[data-modal-close]').forEach((btn) => {
            btn.addEventListener('click', () => {
                confirmModal.classList.add('hidden');
                pendingForm = null;
            });
        });

        confirmAction?.addEventListener('click', () => {
            if (pendingForm) {
                confirmModal.classList.add('hidden');
                pendingForm.submit();
            }
        });
    }
});
