document.addEventListener('DOMContentLoaded', () => {
    // Navbar shadow on scroll
    const navbar = document.querySelector('.se-navbar');
    if (navbar) {
        const toggleShadow = () => {
            if (window.scrollY > 12) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        };
        toggleShadow();
        window.addEventListener('scroll', toggleShadow, { passive: true });
    }

    // Category filter & search on Landing Page
    const categoryCards = document.querySelectorAll('[data-filter-category]');
    const productCols = document.querySelectorAll('[data-product-item]');
    const searchInput = document.getElementById('heroSearchInput');
    const emptyState = document.getElementById('productEmptyState');
    const resetFilterBtn = document.getElementById('resetFilterBtn');

    let activeCategory = 'all';

    function applyProductFilter() {
        if (!productCols.length) return;
        const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
        let visibleCount = 0;

        productCols.forEach((col) => {
            const cat = (col.getAttribute('data-category') || '').toLowerCase();
            const name = (col.getAttribute('data-name') || '').toLowerCase();
            const matchCat = activeCategory === 'all' || cat === activeCategory;
            const matchQuery = !query || name.includes(query) || cat.includes(query);

            if (matchCat && matchQuery) {
                col.classList.remove('d-none');
                visibleCount++;
            } else {
                col.classList.add('d-none');
            }
        });

        if (emptyState) {
            emptyState.classList.toggle('d-none', visibleCount > 0);
        }
    }

    categoryCards.forEach((card) => {
        card.addEventListener('click', () => {
            activeCategory = card.getAttribute('data-filter-category') || 'all';
            categoryCards.forEach((c) => c.classList.remove('active'));
            card.classList.add('active');
            applyProductFilter();

            const section = document.getElementById('produk-unggulan');
            if (section && card.hasAttribute('data-scroll-to-products')) {
                section.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyProductFilter);
    }

    if (resetFilterBtn) {
        resetFilterBtn.addEventListener('click', () => {
            activeCategory = 'all';
            if (searchInput) searchInput.value = '';
            categoryCards.forEach((c) => {
                c.classList.toggle('active', c.getAttribute('data-filter-category') === 'all');
            });
            applyProductFilter();
        });
    }

    // Hero search form submit scrolls to products
    const heroSearchForm = document.getElementById('heroSearchForm');
    if (heroSearchForm) {
        heroSearchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            applyProductFilter();
            const section = document.getElementById('produk-unggulan');
            if (section) {
                section.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    }

    // Interactive Demo Cart (Client-side preview for Landing Page)
    const cartKey = 'shopease_demo_cart';
    const cartBadge = document.getElementById('cartBadgeCount');
    const cartItemsContainer = document.getElementById('demoCartItems');
    const cartTotalEl = document.getElementById('demoCartTotal');
    const clearCartBtn = document.getElementById('clearDemoCartBtn');

    function loadCart() {
        try {
            return JSON.parse(localStorage.getItem(cartKey)) || [];
        } catch {
            return [];
        }
    }

    function saveCart(items) {
        localStorage.setItem(cartKey, JSON.stringify(items));
        renderCart();
    }

    function formatRupiah(num) {
        return 'Rp' + Number(num).toLocaleString('id-ID');
    }

    function renderCart() {
        const items = loadCart();
        const totalQty = items.reduce((sum, item) => sum + item.qty, 0);
        const totalPrice = items.reduce((sum, item) => sum + item.price * item.qty, 0);

        if (cartBadge) {
            cartBadge.textContent = totalQty;
            cartBadge.classList.toggle('d-none', totalQty === 0);
        }

        if (cartTotalEl) {
            cartTotalEl.textContent = formatRupiah(totalPrice);
        }

        if (!cartItemsContainer) return;

        if (items.length === 0) {
            cartItemsContainer.innerHTML = `
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-cart-x display-5 d-block mb-2 opacity-50"></i>
                    <p class="mb-0 fw-semibold">Keranjang masih kosong</p>
                    <small>Tambahkan produk pilihan dari katalog unggulan.</small>
                </div>
            `;
            return;
        }

        cartItemsContainer.innerHTML = items
            .map(
                (item, idx) => `
                <div class="d-flex align-items-center justify-content-between gap-2 p-3 border rounded-3 mb-2 bg-white">
                    <div>
                        <div class="fw-semibold small">${item.name}</div>
                        <div class="text-primary fw-bold small">${formatRupiah(item.price)}</div>
                        <div class="text-muted" style="font-size: 0.78rem;">Qty: ${item.qty}</div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-remove-cart="${idx}" aria-label="Hapus item">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `
            )
            .join('');

        cartItemsContainer.querySelectorAll('[data-remove-cart]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const idx = Number(btn.getAttribute('data-remove-cart'));
                const current = loadCart();
                current.splice(idx, 1);
                saveCart(current);
            });
        });
    }

    document.querySelectorAll('[data-add-cart]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const name = btn.getAttribute('data-name');
            const price = Number(btn.getAttribute('data-price'));
            const current = loadCart();
            const existing = current.find((i) => i.name === name);
            if (existing) {
                existing.qty += 1;
            } else {
                current.push({ name, price, qty: 1 });
            }
            saveCart(current);

            const originalHtml = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Ditambahkan';
            btn.classList.remove('btn-primary');
            btn.classList.add('btn-success');
            setTimeout(() => {
                btn.innerHTML = originalHtml;
                btn.classList.remove('btn-success');
                btn.classList.add('btn-primary');
            }, 1100);
        });
    });

    if (clearCartBtn) {
        clearCartBtn.addEventListener('click', () => saveCart([]));
    }

    // Product Detail Modal
    const detailModal = document.getElementById('productDetailModal');
    if (detailModal) {
        detailModal.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            if (!trigger) return;
            document.getElementById('modalProductName').textContent = trigger.getAttribute('data-name') || '';
            document.getElementById('modalProductCategory').textContent = trigger.getAttribute('data-category') || '';
            document.getElementById('modalProductPrice').textContent = formatRupiah(trigger.getAttribute('data-price') || 0);
            document.getElementById('modalProductStock').textContent = 'Stok tersedia: ' + (trigger.getAttribute('data-stock') || 0) + ' unit';
            document.getElementById('modalProductDesc').textContent = trigger.getAttribute('data-desc') || '';
        });
    }

    renderCart();
});
