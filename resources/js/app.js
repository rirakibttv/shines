const cartStorageKey = 'amigo-shines-cart-v1';
const body = document.body;
const cartDrawer = document.querySelector('[data-cart-drawer]');
const cartOverlay = document.querySelector('[data-cart-overlay]');
const cartItemsContainer = document.querySelector('[data-cart-items]');
const cartCountElements = document.querySelectorAll('[data-cart-count]');
const cartCountLabel = document.querySelector('[data-cart-count-label]');
const cartTotalElement = document.querySelector('[data-cart-total]');
const checkoutLink = document.querySelector('[data-checkout]');
const toast = document.querySelector('[data-toast]');
const productCards = [...document.querySelectorAll('[data-product-card]')];
const filterButtons = [...document.querySelectorAll('[data-filter]')];
const searchInputs = [...document.querySelectorAll('[data-search-input]')];
const emptyResultsMessage = document.querySelector('[data-empty-results]');

let cart = readCart();
let activeCategory = 'all';
let searchTerm = '';
let toastTimeout;

function readCart() {
    try {
        const storedCart = JSON.parse(localStorage.getItem(cartStorageKey) ?? '[]');

        if (!Array.isArray(storedCart)) {
            return [];
        }

        return storedCart.filter((item) => (
            typeof item.id === 'string'
            && typeof item.name === 'string'
            && Number.isFinite(Number(item.price))
            && Number.isInteger(Number(item.quantity))
            && Number(item.quantity) > 0
        )).map((item) => ({
            id: item.id,
            name: item.name,
            price: Number(item.price),
            image: typeof item.image === 'string' ? item.image : '',
            quantity: Number(item.quantity),
        }));
    } catch {
        return [];
    }
}

function saveCart() {
    localStorage.setItem(cartStorageKey, JSON.stringify(cart));
}

function formatPrice(amount) {
    return `৳ ${Number(amount).toLocaleString('bn-BD')}`;
}

function getFallbackProductImage() {
    const svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 300"><rect width="300" height="300" rx="28" fill="#e9e6dd"/><circle cx="150" cy="143" r="112" fill="#f4f1e9"/><ellipse cx="150" cy="253" rx="67" ry="10" fill="#c9c7be"/><path d="M128 82V61h44v21c0 9 5 16 15 22 19 11 29 28 29 52v70c0 15-11 26-26 26h-80c-15 0-26-11-26-26v-70c0-24 10-41 29-52 10-6 15-13 15-22Z" fill="#f8f6ef" stroke="#253831" stroke-width="5"/><path d="M124 43h52a5 5 0 0 1 5 5v13h-62V48a5 5 0 0 1 5-5Z" fill="#253831"/><path d="M97 155h106v57H97z" fill="#253831"/><path d="M97 201h106v14H97z" fill="#e85f35"/><text x="150" y="179" fill="#fff" font-family="Arial,sans-serif" font-size="19" font-weight="700" text-anchor="middle">AMIGO</text><text x="150" y="195" fill="#d8dfd7" font-family="Arial,sans-serif" font-size="8" font-weight="700" letter-spacing="3" text-anchor="middle">SHINES</text></svg>';

    return `data:image/svg+xml;charset=utf-8,${encodeURIComponent(svg)}`;
}

function addProductImageFallback(image) {
    image.addEventListener('error', () => {
        if (image.dataset.fallbackApplied === 'true') {
            return;
        }

        image.dataset.fallbackApplied = 'true';
        image.src = getFallbackProductImage();
    });
}

function setText(element, value) {
    if (element) {
        element.textContent = value;
    }
}

function createElement(tagName, className, text = '') {
    const element = document.createElement(tagName);
    element.className = className;
    element.textContent = text;

    return element;
}

function renderCart() {
    const itemCount = cart.reduce((count, item) => count + item.quantity, 0);
    const cartTotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);

    cartCountElements.forEach((element) => setText(element, itemCount.toLocaleString('bn-BD')));
    setText(cartCountLabel, `(${itemCount.toLocaleString('bn-BD')})`);
    setText(cartTotalElement, formatPrice(cartTotal));

    if (!cartItemsContainer) {
        return;
    }

    cartItemsContainer.replaceChildren();

    if (cart.length === 0) {
        const emptyState = document.createElement('div');
        emptyState.className = 'cart-empty py-16 text-center';
        emptyState.innerHTML = '<span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-paper text-2xl" aria-hidden="true">🛒</span><p class="mt-5 font-bold">আপনার কার্ট এখনো খালি</p><p class="mt-2 text-sm text-muted">পছন্দের পণ্য যোগ করে কেনাকাটা শুরু করুন।</p><button class="mt-6 rounded-full bg-ink px-6 py-3 text-sm font-bold text-white" type="button" data-close-cart>পণ্য দেখুন</button>';
        cartItemsContainer.append(emptyState);
        checkoutLink?.classList.add('pointer-events-none', 'opacity-50');
        checkoutLink?.setAttribute('aria-disabled', 'true');
        checkoutLink?.setAttribute('href', '#');

        return;
    }

    cart.forEach((item) => {
        const row = createElement('article', 'cart-item');
        const image = document.createElement('img');
        image.className = 'cart-item-image';
        addProductImageFallback(image);
        image.src = item.image || getFallbackProductImage();
        image.alt = '';
        image.loading = 'lazy';

        const details = createElement('div', 'min-w-0');
        details.append(createElement('p', 'cart-item-title', item.name));

        const quantityControl = createElement('div', 'quantity-control');
        const decreaseButton = createElement('button', '', '−');
        decreaseButton.type = 'button';
        decreaseButton.dataset.decrease = item.id;
        decreaseButton.setAttribute('aria-label', `${item.name} পরিমাণ কমান`);

        const quantityLabel = createElement('span', 'min-w-4 text-center', item.quantity.toLocaleString('bn-BD'));

        const increaseButton = createElement('button', '', '+');
        increaseButton.type = 'button';
        increaseButton.dataset.increase = item.id;
        increaseButton.setAttribute('aria-label', `${item.name} পরিমাণ বাড়ান`);

        quantityControl.append(decreaseButton, quantityLabel, increaseButton);
        details.append(quantityControl);
        row.append(image, details, createElement('p', 'cart-item-price', formatPrice(item.price * item.quantity)));
        cartItemsContainer.append(row);
    });

    checkoutLink?.classList.remove('pointer-events-none', 'opacity-50');
    checkoutLink?.removeAttribute('aria-disabled');
    checkoutLink?.setAttribute('href', checkoutLink.dataset.url ?? '/checkout');
}

function addToCart(button) {
    const product = {
        id: button.dataset.id,
        name: button.dataset.name,
        price: Number(button.dataset.price),
        image: button.dataset.image,
    };

    if (!product.id || !product.name || !Number.isFinite(product.price)) {
        return;
    }

    const existingItem = cart.find((item) => item.id === product.id);

    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({ ...product, quantity: 1 });
    }

    saveCart();
    renderCart();
    showToast();
}

function showToast(message = 'পণ্যটি কার্টে যোগ হয়েছে') {
    if (!toast) {
        return;
    }

    toast.textContent = message;
    toast.classList.add('is-visible');
    window.clearTimeout(toastTimeout);
    toastTimeout = window.setTimeout(() => toast.classList.remove('is-visible'), 2400);
}

function openCart() {
    body.classList.add('cart-open');
    cartDrawer?.setAttribute('aria-hidden', 'false');
    document.querySelector('[data-close-cart]')?.focus();
}

function closeCart() {
    body.classList.remove('cart-open');
    cartDrawer?.setAttribute('aria-hidden', 'true');
    document.querySelector('[data-open-cart]')?.focus();
}

function updateQuantity(productId, delta) {
    cart = cart
        .map((item) => item.id === productId ? { ...item, quantity: item.quantity + delta } : item)
        .filter((item) => item.quantity > 0);

    saveCart();
    renderCart();
}

function applyFilters(category = activeCategory, query = searchTerm) {
    activeCategory = category;
    searchTerm = query.trim().toLocaleLowerCase('bn-BD');

    let visibleCount = 0;

    productCards.forEach((card) => {
        const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
        const matchesSearch = !searchTerm || card.dataset.name?.toLocaleLowerCase('bn-BD').includes(searchTerm);
        const isVisible = matchesCategory && matchesSearch;

        card.hidden = !isVisible;

        if (isVisible) {
            visibleCount += 1;
        }
    });

    filterButtons.forEach((button) => {
        if (!button.classList.contains('filter-chip')) {
            return;
        }

        const isActive = button.dataset.filter === activeCategory;
        button.classList.toggle('is-active', isActive);

        if (isActive) {
            button.setAttribute('aria-pressed', 'true');
        } else {
            button.setAttribute('aria-pressed', 'false');
        }
    });

    if (emptyResultsMessage) {
        emptyResultsMessage.classList.toggle('hidden', visibleCount > 0);
    }
}

document.addEventListener('click', (event) => {
    const addButton = event.target.closest('[data-add-to-cart]');

    if (addButton) {
        addToCart(addButton);
        return;
    }

    const filterButton = event.target.closest('[data-filter]');

    if (filterButton) {
        applyFilters(filterButton.dataset.filter ?? 'all');

        if (filterButton.closest('#categories')) {
            document.querySelector('#products')?.scrollIntoView({ behavior: 'smooth' });
        }

        return;
    }

    if (event.target.closest('[data-open-cart]')) {
        openCart();
        return;
    }

    if (event.target.closest('[data-close-cart]') || event.target === cartOverlay) {
        closeCart();
        return;
    }

    const increaseButton = event.target.closest('[data-increase]');

    if (increaseButton) {
        updateQuantity(increaseButton.dataset.increase, 1);
        return;
    }

    const decreaseButton = event.target.closest('[data-decrease]');

    if (decreaseButton) {
        updateQuantity(decreaseButton.dataset.decrease, -1);
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && body.classList.contains('cart-open')) {
        closeCart();
    }
});

document.querySelectorAll('img').forEach(addProductImageFallback);

const checkoutForm = document.querySelector('[data-checkout-form]');

if (checkoutForm) {
    const checkoutItemsInput = checkoutForm.querySelector('[data-checkout-items]');
    const checkoutSummary = checkoutForm.querySelector('[data-checkout-summary]');
    const checkoutError = checkoutForm.querySelector('[data-checkout-cart-error]');
    const checkoutSubtotal = checkoutForm.querySelector('[data-checkout-subtotal]');
    const checkoutTotal = checkoutForm.querySelector('[data-checkout-total]');
    const checkoutSubmit = checkoutForm.querySelector('[data-checkout-submit]');
    const deliveryFee = Number(checkoutForm.dataset.deliveryFee ?? 0);
    const paymentOptions = [...checkoutForm.querySelectorAll('[name="payment_method"]')];
    const bkashFields = checkoutForm.querySelector('[data-bkash-fields]');
    const senderPhoneInput = checkoutForm.querySelector('[name="sender_phone"]');
    const transactionIdInput = checkoutForm.querySelector('[name="transaction_id"]');
    const checkoutCatalog = new Map((window.checkoutCatalog ?? []).map((product) => [String(product.id), product]));

    function renderCheckoutSummary() {
        if (!checkoutItemsInput || !checkoutSummary || !checkoutSubmit) {
            return;
        }

        checkoutSummary.replaceChildren();
        const orderItems = cart.map((item) => ({
            product: checkoutCatalog.get(String(item.id)),
            quantity: item.quantity,
        }));
        const missingProduct = orderItems.some(({ product }) => !product);
        const exceedsStock = orderItems.some(({ product, quantity }) => product && quantity > product.stock);
        const validItems = orderItems.filter(({ product }) => product);
        const subtotal = validItems.reduce((amount, { product, quantity }) => amount + (product.price * quantity), 0);

        validItems.forEach(({ product, quantity }) => {
            const row = createElement('div', 'flex items-start justify-between gap-4 border-b border-ink/10 py-3');
            row.append(
                createElement('span', 'min-w-0 text-sm leading-6', `${product.name} × ${quantity.toLocaleString('bn-BD')}`),
                createElement('strong', 'shrink-0 text-sm', formatPrice(product.price * quantity)),
            );
            checkoutSummary.append(row);
        });

        checkoutItemsInput.value = JSON.stringify(cart.map((item) => ({ id: Number(item.id), quantity: item.quantity })));
        setText(checkoutSubtotal, formatPrice(subtotal));
        setText(checkoutTotal, formatPrice(subtotal + deliveryFee));

        const hasCartItems = cart.length > 0 && validItems.length === cart.length;
        const isAvailable = hasCartItems && !missingProduct && !exceedsStock;

        checkoutSubmit.disabled = !isAvailable;
        checkoutSubmit.classList.toggle('opacity-50', !isAvailable);
        checkoutSubmit.classList.toggle('cursor-not-allowed', !isAvailable);

        if (checkoutError) {
            checkoutError.textContent = missingProduct
                ? 'কার্টে থাকা কিছু পণ্য আর পাওয়া যাচ্ছে না। হোমপেজে ফিরে কার্টটি নতুন করে সাজান।'
                : exceedsStock
                    ? 'কার্টের কোনো পণ্যের পরিমাণ মজুতের চেয়ে বেশি। কার্টে পরিমাণ কমিয়ে আবার চেষ্টা করুন।'
                    : cart.length === 0
                        ? 'চেকআউট করতে আগে কার্টে পণ্য যোগ করুন।'
                        : '';
        }
    }

    function updatePaymentFields() {
        const isBkash = paymentOptions.some((option) => option.checked && option.value === 'bkash_manual');
        bkashFields?.classList.toggle('hidden', !isBkash);

        if (senderPhoneInput) {
            senderPhoneInput.required = isBkash;
        }

        if (transactionIdInput) {
            transactionIdInput.required = isBkash;
        }
    }

    paymentOptions.forEach((option) => option.addEventListener('change', updatePaymentFields));
    checkoutForm.addEventListener('submit', (event) => {
        renderCheckoutSummary();

        if (checkoutSubmit.disabled) {
            event.preventDefault();
        }
    });

    renderCheckoutSummary();
    updatePaymentFields();
}

if (document.querySelector('[data-order-success]')) {
    localStorage.removeItem(cartStorageKey);
}

searchInputs.forEach((input) => {
    input.addEventListener('input', () => {
        searchInputs.forEach((otherInput) => {
            if (otherInput !== input) {
                otherInput.value = input.value;
            }
        });

        applyFilters(activeCategory, input.value);
    });
});

renderCart();
applyFilters();
