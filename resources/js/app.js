import './bootstrap';
import axios from 'axios';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// --- Toast ---
let toastTimer = null;
function showToast(message) {
    const toast = document.getElementById('toast');
    const toastText = document.getElementById('toast-text');
    if (!toast || !toastText) return;

    toastText.textContent = message;
    toast.classList.remove('translate-y-20', 'opacity-0');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toast.classList.add('translate-y-20', 'opacity-0');
    }, 2500);
}
window.showToast = showToast;

// --- Mobile Menu ---
function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    const openIcon = document.getElementById('icon-open');
    const closeIcon = document.getElementById('icon-close');
    if (!menu || !openIcon || !closeIcon) return;

    const isHidden = menu.classList.toggle('hidden');
    openIcon.classList.toggle('hidden', !isHidden);
    closeIcon.classList.toggle('hidden', isHidden);
}
window.toggleMobileMenu = toggleMobileMenu;

// --- Navbar Scroll Elevation ---
const navbarInner = document.querySelector('#navbar > div > div');
window.addEventListener('scroll', () => {
    if (!navbarInner) return;
    if (window.scrollY > 24) {
        navbarInner.classList.add('bg-white/95', 'shadow-[0_14px_38px_rgba(61,43,76,0.11)]');
    } else {
        navbarInner.classList.remove('bg-white/95', 'shadow-[0_14px_38px_rgba(61,43,76,0.11)]');
    }
}, { passive: true });

// --- Scroll Reveal ---
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('active');
            revealObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.12 });

document.querySelectorAll('.reveal, .rg-reveal').forEach((el) => revealObserver.observe(el));

// --- Shopping Cart ---
let cart = [];

function formatRupiah(num) {
    return 'Rp ' + Number(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function openCart() {
    document.getElementById('cart-backdrop')?.classList.remove('opacity-0', 'pointer-events-none');
    document.getElementById('cart-drawer')?.classList.remove('translate-x-full');
    document.body.style.overflow = 'hidden';
}
window.openCart = openCart;

function closeCart() {
    document.getElementById('cart-backdrop')?.classList.add('opacity-0', 'pointer-events-none');
    document.getElementById('cart-drawer')?.classList.add('translate-x-full');
    document.body.style.overflow = '';
}
window.closeCart = closeCart;

function addToCart(name, price, image) {
    const existing = cart.find((item) => item.name === name);
    if (existing) {
        existing.qty += 1;
    } else {
        cart.push({ name, price: Number(price), image, qty: 1 });
    }
    renderCart();

    const badge = document.getElementById('cart-count');
    if (badge) {
        badge.classList.add('scale-125');
        setTimeout(() => badge.classList.remove('scale-125'), 250);
    }
    showToast(`${name} ditambahkan ke Bag`);
}
window.addToCart = addToCart;

function updateQty(index, delta) {
    if (!cart[index]) return;
    cart[index].qty += delta;
    if (cart[index].qty <= 0) cart.splice(index, 1);
    renderCart();
}
window.updateQty = updateQty;

function renderCart() {
    const container = document.getElementById('cart-items');
    const totalEl = document.getElementById('cart-total');
    const badge = document.getElementById('cart-count');
    if (!container || !totalEl || !badge) return;

    const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
    const totalPrice = cart.reduce((sum, item) => sum + item.price * item.qty, 0);

    badge.textContent = totalItems;
    totalEl.textContent = formatRupiah(totalPrice);

    if (cart.length === 0) {
        container.innerHTML = `<p class="text-sm text-brand-dark/50 text-center py-12 font-light">Bag Anda masih kosong.<br>Pilih buket favorit Anda dulu ya!</p>`;
        return;
    }

    container.innerHTML = cart.map((item, idx) => `
        <div class="flex items-center gap-3.5 bg-white p-3 rounded-2xl border border-brand-dark/5 shadow-sm">
            <img src="${item.image}" alt="${item.name}" class="w-16 h-16 object-contain rounded-xl bg-brand-lavender/50 p-1">
            <div class="flex-1 min-w-0">
                <h4 class="font-serif text-base font-semibold text-brand-dark truncate">${item.name}</h4>
                <p class="text-xs font-medium text-brand-purple">${formatRupiah(item.price)}</p>
                <div class="flex items-center gap-2 mt-2">
                    <button type="button" onclick="updateQty(${idx}, -1)" class="w-6 h-6 rounded-full border border-brand-dark/20 text-xs flex items-center justify-center hover:bg-brand-dark hover:text-white transition">-</button>
                    <span class="text-xs font-medium w-4 text-center">${item.qty}</span>
                    <button type="button" onclick="updateQty(${idx}, 1)" class="w-6 h-6 rounded-full border border-brand-dark/20 text-xs flex items-center justify-center hover:bg-brand-dark hover:text-white transition">+</button>
                </div>
            </div>
        </div>
    `).join('');
}

function checkoutWhatsApp() {
    if (cart.length === 0) {
        showToast('Tambahkan buket ke Bag terlebih dahulu');
        return;
    }
    const lines = cart.map((i) => `• ${i.name} (${i.qty}x) - ${formatRupiah(i.price * i.qty)}`).join('%0A');
    const total = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
    const message = `Halo Request Gift Blitar! Saya ingin memesan:%0A%0A${lines}%0A%0ATotal: *${formatRupiah(total)}*`;
    window.open(`https://wa.me/6287917675545?text=${message}`, '_blank');
}
window.checkoutWhatsApp = checkoutWhatsApp;

// --- Wishlist ---
function toggleWishlist(btn, name) {
    const liked = btn.textContent.trim() === '♥';
    btn.textContent = liked ? '♡' : '♥';
    btn.classList.toggle('text-brand-purple', !liked);
    btn.classList.toggle('border-brand-purple', !liked);
    showToast(liked ? `${name} dihapus dari wishlist` : `${name} disimpan ke wishlist`);
}
window.toggleWishlist = toggleWishlist;

// --- Newsletter ---
function handleSubscribe(e) {
    e.preventDefault();
    e.target.reset();
    const msg = document.getElementById('subscribe-msg');
    if (msg) msg.classList.remove('hidden');
    showToast('Berhasil berlangganan!');
}
window.handleSubscribe = handleSubscribe;

// --- Smooth Persistent Orbit Carousel ---
(function initOrbitCarousel() {
    const stage = document.getElementById('orbit-stage') || document.getElementById('rg-orbit-stage');
    const dotsContainer = document.getElementById('carousel-dots');
    const products = window.REQUEST_GIFT_PRODUCTS || [];
    if (!stage || !products.length) return;

    const total = products.length;
    let currentIndex = 0;
    let activeOccasionLabel = '';

    // Render semua kartu sekali saja agar transisi posisi tidak pernah patah
    stage.innerHTML = products.map((p, i) => `
        <article data-index="${i}" class="orbit-card rg-orbit-card bg-white/95 backdrop-blur-md rounded-[28px] p-5 sm:p-6 border border-white flex flex-col">
            <div class="flex items-center justify-between mb-3 sm:mb-4">
                <span class="text-[10px] tracking-[0.2em] uppercase text-brand-gold font-semibold">${p.edition}</span>
                <button type="button" aria-label="Wishlist" data-wishlist-name="${p.name}" class="wishlist-btn w-8 h-8 rounded-full border border-brand-dark/10 flex items-center justify-center text-brand-dark/40 hover:text-brand-purple hover:border-brand-purple transition">
                    ♡
                </button>
            </div>

            <div class="relative h-52 sm:h-64 flex items-center justify-center rounded-2xl bg-gradient-to-b from-brand-cream to-brand-lavender/50 p-4 overflow-hidden mb-4 sm:mb-5">
                <img src="${p.image}" alt="${p.name}" draggable="false" class="h-full w-auto object-contain transition-transform duration-700 ease-out drop-shadow-lg">
            </div>

            <div class="flex items-baseline justify-between gap-3 mb-1.5">
                <h3 class="font-serif text-xl sm:text-2xl font-semibold text-brand-dark truncate">${p.name}</h3>
                <span class="text-sm font-semibold text-brand-purple whitespace-nowrap">${p.priceText}</span>
            </div>
            <p class="text-xs text-brand-dark/60 font-light mb-5">
                Kartu ucapan gratis &amp; pita satin pilihan · ★ ${p.rating}.0 (${p.reviews})
            </p>

            <button type="button" data-add-cart="${p.id}" class="add-cart-btn mt-auto w-full py-3.5 rounded-full border border-brand-dark text-brand-dark text-xs tracking-[0.18em] uppercase font-medium hover:bg-brand-dark hover:text-white transition duration-300 flex items-center justify-center gap-2 active:scale-95">
                <span>Add to Bag</span>
                <span class="text-brand-gold">+</span>
            </button>
        </article>
    `).join('');

    const cards = Array.from(stage.querySelectorAll('.orbit-card, .rg-orbit-card'));

    function getSignedOffset(index) {
        let diff = (index - currentIndex) % total;
        if (diff > total / 2) diff -= total;
        if (diff < -total / 2) diff += total;
        return diff;
    }

    function applyTransforms(dragOffsetPx = 0) {
        const isMobile = window.innerWidth < 768;
        const spreadX = isMobile ? 0 : Math.min(window.innerWidth * 0.30, 390);
        const dragFactor = dragOffsetPx / 280;

        cards.forEach((card, index) => {
            const offset = getSignedOffset(index) + dragFactor;
            const absOffset = Math.abs(offset);

            let slot = 'hidden';
            if (absOffset < 0.55) slot = 'center';
            else if (offset <= -0.55 && offset >= -1.55) slot = 'left';
            else if (offset >= 0.55 && offset <= 1.55) slot = 'right';
            else if (offset < -1.55) slot = 'back-left';
            else if (offset > 1.55) slot = 'back-right';

            card.dataset.slot = slot;

            if (isMobile) {
                if (slot === 'center') {
                    const tx = dragOffsetPx;
                    const rot = dragOffsetPx * 0.03;
                    const scale = 1 - Math.min(Math.abs(dragOffsetPx) / 1400, 0.08);
                    card.style.transform = `translate3d(calc(-50% + ${tx}px), -50%, 0) scale(${scale}) rotate(${rot}deg)`;
                    card.style.opacity = `${1 - Math.min(Math.abs(dragOffsetPx) / 600, 0.35)}`;
                } else {
                    const dir = offset < 0 ? -1 : 1;
                    card.style.transform = `translate3d(calc(-50% + ${dir * 120}%), -50%, -220px) scale(0.84)`;
                    card.style.opacity = '0';
                }
                return;
            }

            const tx = offset * spreadX;
            const scale = Math.max(0.76, 1.06 - absOffset * 0.21);
            const ty = -24 + Math.min(absOffset, 1.4) * 28;
            const rotateY = Math.max(-14, Math.min(14, -offset * 9));
            const opacity = absOffset <= 1.35 ? Math.max(0.28, 1 - absOffset * 0.32) : 0;

            card.style.transform = `translate3d(calc(-50% + ${tx}px), calc(-50% + ${ty}px), ${-absOffset * 90}px) scale(${scale}) rotateY(${rotateY}deg)`;
            card.style.opacity = opacity.toFixed(3);
        });

        if (dotsContainer) {
            dotsContainer.innerHTML = products.map((p, i) => `
                <button type="button" data-slide="${i}" aria-label="Slide ${i + 1}" class="h-2 rounded-full transition-all duration-500 ${i === currentIndex ? 'w-8 bg-brand-purple' : 'w-2 bg-brand-dark/20 hover:bg-brand-gold'}"></button>
            `).join('');
        }
    }

    function goToSlide(index) {
        currentIndex = ((index % total) + total) % total;
        applyTransforms(0);
    }

    function rotateCarousel(direction) {
        goToSlide(currentIndex + direction);
    }

    function setOccasionIndicator(label) {
        const bar = document.getElementById('active-occasion-bar');
        const textEl = document.getElementById('active-occasion-label');
        if (!bar || !textEl) return;

        if (label) {
            textEl.textContent = label;
            bar.classList.remove('hidden');
            bar.classList.add('flex');
        } else {
            bar.classList.add('hidden');
            bar.classList.remove('flex');
        }
    }

    function selectOccasion(index, label) {
        activeOccasionLabel = label || '';
        setOccasionIndicator(activeOccasionLabel);
        goToSlide(Number(index) || 0);

        if (activeOccasionLabel) {
            showToast(`Menampilkan koleksi untuk ${activeOccasionLabel}`);
        }
    }

    function clearOccasionFilter() {
        activeOccasionLabel = '';
        setOccasionIndicator('');
    }

    window.rotateCarousel = rotateCarousel;
    window.goToSlide = goToSlide;
    window.selectOccasion = selectOccasion;
    window.clearOccasionFilter = clearOccasionFilter;

    // Event delegation inside stage
    stage.addEventListener('click', (e) => {
        if (Math.abs(pointerDeltaX) > 8) return;

        const wishlistBtn = e.target.closest('.wishlist-btn');
        if (wishlistBtn) {
            e.stopPropagation();
            toggleWishlist(wishlistBtn, wishlistBtn.dataset.wishlistName);
            return;
        }

        const cartBtn = e.target.closest('.add-cart-btn');
        if (cartBtn) {
            e.stopPropagation();
            const product = products[Number(cartBtn.dataset.addCart)];
            if (product) addToCart(product.name, product.price, product.image);
            return;
        }

        const clickedCard = e.target.closest('.orbit-card, .rg-orbit-card');
        if (!clickedCard) return;
        const idx = Number(clickedCard.dataset.index);
        const offset = getSignedOffset(idx);
        if (offset < 0) rotateCarousel(-1);
        else if (offset > 0) rotateCarousel(1);
    });

    dotsContainer?.addEventListener('click', (e) => {
        const dot = e.target.closest('[data-slide]');
        if (dot) goToSlide(Number(dot.dataset.slide));
    });

    // Pointer Drag / Swipe
    let isDragging = false;
    let startX = 0;
    let pointerDeltaX = 0;

    stage.addEventListener('pointerdown', (e) => {
        if (e.target.closest('button')) return;
        isDragging = true;
        startX = e.clientX;
        pointerDeltaX = 0;
        cards.forEach((c) => c.classList.add('is-dragging'));
    });

    window.addEventListener('pointermove', (e) => {
        if (!isDragging) return;
        pointerDeltaX = e.clientX - startX;
        applyTransforms(pointerDeltaX);
    }, { passive: true });

    window.addEventListener('pointerup', () => {
        if (!isDragging) return;
        isDragging = false;
        cards.forEach((c) => c.classList.remove('is-dragging'));

        if (pointerDeltaX < -55) rotateCarousel(1);
        else if (pointerDeltaX > 55) rotateCarousel(-1);
        else applyTransforms(0);

        setTimeout(() => { pointerDeltaX = 0; }, 50);
    });

    // Keyboard navigation when section is in view
    window.addEventListener('keydown', (e) => {
        if (document.activeElement && ['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) return;
        const rect = stage.getBoundingClientRect();
        const inView = rect.top < window.innerHeight && rect.bottom > 0;
        if (!inView) return;

        if (e.key === 'ArrowLeft') rotateCarousel(-1);
        if (e.key === 'ArrowRight') rotateCarousel(1);
    });

    window.addEventListener('resize', () => applyTransforms(0), { passive: true });
    applyTransforms(0);
})(); 
