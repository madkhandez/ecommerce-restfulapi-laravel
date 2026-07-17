// State Management
let state = {
    cart: JSON.parse(localStorage.getItem('cart')) || [],
    token: localStorage.getItem('auth_token') || null,
    user: JSON.parse(localStorage.getItem('user')) || null,
    filters: {
        search: '',
        category_id: '',
        cursor: null,
        min_price: '',
        max_price: '',
        badge: ''
    }
};

const saveState = () => {
    localStorage.setItem('cart', JSON.stringify(state.cart));
    if (state.token) {
        localStorage.setItem('auth_token', state.token);
        localStorage.setItem('user', JSON.stringify(state.user));
    } else {
        localStorage.removeItem('auth_token');
        localStorage.removeItem('user');
    }
    updateUI();
};

const updateUI = () => {
    document.getElementById('cartBadge').innerText = state.cart.reduce((sum, item) => sum + item.quantity, 0);
    const authBtn = document.getElementById('navAuthBtn');
    const ordersLink = document.getElementById('navOrdersLink');
    if (state.token) {
        authBtn.innerText = 'Logout';
        authBtn.classList.remove('btn-primary');
        authBtn.classList.add('btn-secondary');
        ordersLink.style.display = 'inline-block';
    } else {
        authBtn.innerText = 'Login';
        authBtn.classList.remove('btn-secondary');
        authBtn.classList.add('btn-primary');
        ordersLink.style.display = 'none';
    }
};

// API Client
const api = async (endpoint, options = {}) => {
    const headers = {
        'Accept': 'application/json',
        'Content-Type': 'application/json'
    };
    if (state.token) headers['Authorization'] = `Bearer ${state.token}`;

    const res = await fetch(`/api${endpoint}`, { ...options, headers });
    const data = await res.json();
    
    if (!res.ok) throw new Error(data.message || 'API Error');
    return data;
};

// Toast Notification
const showToast = (message) => {
    const toast = document.getElementById('toast');
    toast.innerText = message;
    toast.classList.remove('hidden');
    setTimeout(() => toast.classList.add('hidden'), 3000);
};

// --- Routing & Rendering ---
const appDiv = document.getElementById('app');

const renderLoader = () => {
    appDiv.innerHTML = `<div style="text-align: center;"><div class="loader"></div></div>`;
};

const routes = {
    '': renderShop,
    '/': renderShop,
    '/cart': renderCart,
    '/orders': renderOrders
};

const router = () => {
    let hash = window.location.hash.slice(1) || '/';
    const renderFn = routes[hash] || renderShop;
    renderFn();
};
window.addEventListener('hashchange', router);

// --- Helpers ---
const renderStars = () => {
    // Generate dummy 4 or 5 stars to build user trust
    const stars = Math.random() > 0.3 ? 5 : 4;
    let html = '';
    for(let i=0; i<5; i++) {
        html += i < stars ? '★' : '☆';
    }
    return html;
};

const renderBadges = (product) => {
    let html = '';
    // Show only 1 badge. Priority: Low Stock > Premium > New
    if (product.stock < 10 && product.stock > 0) {
        return `<span class="badge badge-lowstock">Low Stock</span>`;
    }
    if (product.price > 500) {
        return `<span class="badge badge-premium">Premium</span>`;
    }
    
    const thirtyDaysAgo = new Date();
    thirtyDaysAgo.setDate(thirtyDaysAgo.getDate() - 30);
    if (new Date(product.created_at) > thirtyDaysAgo) {
        return `<span class="badge badge-new">New</span>`;
    }
    
    return html;
};

const renderAttributes = (attributes) => {
    if (!attributes || typeof attributes !== 'object' || Object.keys(attributes).length === 0) return '';
    let html = '<div class="product-attributes">';
    for (const [key, value] of Object.entries(attributes)) {
        html += `<span class="attr-badge">${key}: ${value}</span>`;
    }
    html += '</div>';
    return html;
};

const getCategoryGraphic = (categoryId) => {
    const uniformBg = 'linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%)';
    switch(parseInt(categoryId)) {
        case 1: // Electronics
            return {
                bg: uniformBg,
                svg: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="14" x2="23" y2="14"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="14" x2="4" y2="14"></line></svg>'
            };
        case 2: // Clothing
            return {
                bg: uniformBg,
                svg: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.38 3.46L16 2a8.5 8.5 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"></path></svg>'
            };
        case 3: // Home & Garden
            return {
                bg: uniformBg,
                svg: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>'
            };
        case 4: // Sports
            return {
                bg: uniformBg,
                svg: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path><path d="M2 12h20"></path></svg>'
            };
        case 5: // Books
            return {
                bg: uniformBg,
                svg: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>'
            };
        default:
            return {
                bg: uniformBg,
                svg: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>'
            };
    }
};

const cartIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 6px; vertical-align: text-bottom;"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>`;

// --- Views ---

async function renderShop() {
    renderLoader();
    try {
        // Build query string
        let query = [];
        if (state.filters.search) query.push(`search=${encodeURIComponent(state.filters.search)}`);
        if (state.filters.category_id) query.push(`category_id=${state.filters.category_id}`);
        if (state.filters.min_price) query.push(`min_price=${state.filters.min_price}`);
        if (state.filters.max_price) query.push(`max_price=${state.filters.max_price}`);
        if (state.filters.badge) query.push(`badge=${state.filters.badge}`);
        if (state.filters.cursor) query.push(`cursor=${encodeURIComponent(state.filters.cursor)}`);
        
        const qs = query.length > 0 ? `?${query.join('&')}` : '';

        const [productsRes, categoriesRes] = await Promise.all([
            api(`/products${qs}`),
            api('/categories')
        ]);
        
        // Build Sidebar
        let html = `
            <div class="container shop-layout">
                <aside class="sidebar">
                    <h3>Categories</h3>
                    <div class="category-list">
                        <div class="category-item ${state.filters.category_id === '' ? 'active' : ''}" onclick="setCategory('')">All Products</div>
                        ${categoriesRes.data.map(c => `
                            <div class="category-item ${state.filters.category_id == c.id ? 'active' : ''}" onclick="setCategory('${c.id}')">${c.name}</div>
                        `).join('')}
                    </div>
                    
                    <h3 style="margin-top: 1.5rem;">Price Range</h3>
                    <div>
                        <input type="number" id="minPriceInput" placeholder="Min $" class="filter-input" value="${state.filters.min_price}">
                        <input type="number" id="maxPriceInput" placeholder="Max $" class="filter-input" value="${state.filters.max_price}">
                        <button class="btn-secondary full-width" style="margin-top: 0.5rem;" onclick="applyPriceFilter()">Apply Price</button>
                    </div>

                    <h3 style="margin-top: 1.5rem;">Badges</h3>
                    <div class="category-list">
                        <div class="category-item ${state.filters.badge === '' ? 'active' : ''}" onclick="setBadge('')">Any Badge</div>
                        <div class="category-item ${state.filters.badge === 'premium' ? 'active' : ''}" onclick="setBadge('premium')">Premium</div>
                        <div class="category-item ${state.filters.badge === 'low_stock' ? 'active' : ''}" onclick="setBadge('low_stock')">Low Stock</div>
                        <div class="category-item ${state.filters.badge === 'new' ? 'active' : ''}" onclick="setBadge('new')">New Arrival</div>
                    </div>
                </aside>
                <div class="main-content">
                    <div class="product-grid">
        `;

        let productsArray = Array.isArray(productsRes.data) ? productsRes.data : (productsRes.data.data || []);
        
        if (productsArray.length === 0) {
            html += `<p style="grid-column: 1/-1; text-align: center; color: var(--text-secondary); padding: 3rem;">No products found.</p>`;
        } else {
            productsArray.forEach(p => {
                const graphic = getCategoryGraphic(p.category_id);
                html += `
                    <div class="product-card">
                        <div class="product-graphic" style="background: ${graphic.bg};">${graphic.svg}</div>
                        <div class="product-badges">
                            ${renderBadges(p)}
                        </div>
                        <h3 class="product-title">${p.name}</h3>
                        <div class="product-sku">SKU: ${p.sku}</div>
                        ${renderAttributes(p.attributes)}
                        
                        <div class="product-spacer"></div>
                        
                        <div class="product-price-row">
                            <div class="product-price">$${p.price.toFixed(2)}</div>
                            <div class="product-rating">${renderStars()}</div>
                        </div>
                        
                        <button class="btn-primary" onclick="addToCart('${p.id || p._id}', '${p.name.replace(/'/g, "\\'")}', ${p.price})">${cartIcon}Add to Cart</button>
                    </div>
                `;
            });
        }
        
        html += `</div>`;
        
        // Pagination Controls
        if (productsRes.meta || productsRes.links) {
            html += `<div class="pagination">`;
            const prevCursor = productsRes.meta ? productsRes.meta.prev_cursor : (productsRes.links?.prev ? new URL(productsRes.links.prev).searchParams.get('cursor') : null);
            const nextCursor = productsRes.meta ? productsRes.meta.next_cursor : (productsRes.links?.next ? new URL(productsRes.links.next).searchParams.get('cursor') : null);
            
            if (prevCursor) {
                html += `<button class="btn-secondary" onclick="setCursor('${prevCursor}')">Previous</button>`;
            }
            if (nextCursor) {
                html += `<button class="btn-secondary" onclick="setCursor('${nextCursor}')">Next</button>`;
            }
            html += `</div>`;
        }
        
        html += `</div></div>`; // Close main-content and shop-layout
        appDiv.innerHTML = html;
        
        // Maintain search input focus state
        const searchInput = document.getElementById('searchInput');
        if (searchInput.value !== state.filters.search) {
            searchInput.value = state.filters.search;
        }

    } catch (e) {
        appDiv.innerHTML = `<div class="container"><p class="error-msg">Failed to load catalog: ${e.message}</p></div>`;
    }
}

// --- Filtering Logic ---
window.setCategory = (id) => {
    state.filters.category_id = id;
    state.filters.cursor = null; // Reset pagination
    renderShop();
};

window.applyPriceFilter = () => {
    state.filters.min_price = document.getElementById('minPriceInput').value;
    state.filters.max_price = document.getElementById('maxPriceInput').value;
    state.filters.cursor = null;
    renderShop();
};

window.setBadge = (badge) => {
    state.filters.badge = badge;
    state.filters.cursor = null;
    renderShop();
};

window.setCursor = (cursor) => {
    state.filters.cursor = cursor;
    renderShop();
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

// Attach search event listener
const searchInput = document.getElementById('searchInput');
let searchTimeout;
searchInput.addEventListener('input', (e) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        state.filters.search = e.target.value;
        state.filters.cursor = null; // Reset pagination
        if (window.location.hash.slice(1) !== '/' && window.location.hash.slice(1) !== '') {
            window.location.hash = '/';
        } else {
            renderShop();
        }
    }, 500); // 500ms debounce
});

// --- Cart Views ---
function renderCart() {
    if (state.cart.length === 0) {
        appDiv.innerHTML = `<div class="container" style="text-align:center;"><h2>Your cart is empty</h2><br><a href="#/" class="btn-primary">Continue Shopping</a></div>`;
        return;
    }

    const total = state.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    
    let html = `
        <div class="container">
            <h1>Your Cart</h1><br>
            <div class="cart-layout">
                <div class="cart-items">
    `;
    
    state.cart.forEach((item, index) => {
        html += `
            <div class="cart-item">
                <div>
                    <h3 style="font-size: 1.1rem; color: #1d1d1f;">${item.name}</h3>
                    <p class="product-meta" style="margin-bottom: 0;">$${item.price.toFixed(2)} x ${item.quantity}</p>
                </div>
                <button class="btn-secondary" onclick="removeFromCart(${index})" style="padding: 0.25rem 0.75rem;">Remove</button>
            </div>
        `;
    });

    html += `
                </div>
                <div class="cart-summary">
                    <h3 style="margin-bottom: 1rem;">Summary</h3>
                    <div class="summary-row"><span>Subtotal</span><span>$${total.toFixed(2)}</span></div>
                    <div class="summary-row"><span>Shipping</span><span>Free</span></div>
                    <div class="summary-total"><span>Total</span><span>$${total.toFixed(2)}</span></div>
                    <button class="btn-primary full-width" onclick="checkout()">Proceed to Checkout</button>
                </div>
            </div>
        </div>
    `;
    appDiv.innerHTML = html;
}

async function renderOrders() {
    if (!state.token) return window.location.hash = '/';
    renderLoader();
    try {
        const res = await api('/orders');
        let html = `<div class="container"><h1>Your Orders</h1><br><div class="cart-items">`;
        if (res.data.length === 0) {
            html += `<p style="color: var(--text-secondary);">You have no orders yet.</p>`;
        } else {
            res.data.forEach(o => {
                html += `
                    <div class="cart-item" style="flex-direction:column; align-items:flex-start;">
                        <h3 style="color: #1d1d1f;">Order #${o.id.substring(0, 8).toUpperCase()} - $${o.total_amount}</h3>
                        <p class="product-meta">Status: ${o.status.toUpperCase()} | Date: ${new Date(o.created_at).toLocaleDateString()}</p>
                    </div>
                `;
            });
        }
        html += `</div></div>`;
        appDiv.innerHTML = html;
    } catch(e) {
        appDiv.innerHTML = `<div class="container"><p class="error-msg">${e.message}</p></div>`;
    }
}

// --- Cart Logic ---
window.addToCart = (id, name, price) => {
    const existing = state.cart.find(i => i.id === id);
    if (existing) {
        existing.quantity += 1;
    } else {
        state.cart.push({ id, name, price, quantity: 1 });
    }
    saveState();
    showToast(`Added ${name} to cart`);
};

window.removeFromCart = (index) => {
    state.cart.splice(index, 1);
    saveState();
    renderCart();
};

window.checkout = async () => {
    if (!state.token) {
        showToast('Please login to checkout');
        openAuthModal();
        return;
    }
    
    appDiv.innerHTML = `<div style="text-align: center;"><div class="loader"></div><p style="color: var(--text-secondary); margin-top: 1rem;">Processing order...</p></div>`;
    try {
        const items = state.cart.map(i => ({ product_id: i.id, quantity: i.quantity }));
        await api('/orders', {
            method: 'POST',
            body: JSON.stringify({
                shipping_address: { street: '123 Main', city: 'Anytown', zip: '12345', country: 'USA' },
                items
            })
        });
        state.cart = [];
        saveState();
        showToast('Order placed successfully!');
        window.location.hash = '/orders';
    } catch(e) {
        showToast(e.message);
        renderCart();
    }
};

// --- Authentication Modal ---
const authModal = document.getElementById('authModal');
const loginForm = document.getElementById('loginForm');
const registerForm = document.getElementById('registerForm');
const tabs = document.querySelectorAll('.tab');

const openAuthModal = () => authModal.classList.remove('hidden');
const closeAuthModal = () => authModal.classList.add('hidden');

document.getElementById('navAuthBtn').addEventListener('click', (e) => {
    e.preventDefault();
    if (state.token) {
        state.token = null;
        state.user = null;
        saveState();
        showToast('Logged out');
        if (window.location.hash === '#/orders') window.location.hash = '/';
    } else {
        openAuthModal();
    }
});

document.getElementById('closeAuthModal').addEventListener('click', closeAuthModal);

tabs.forEach(tab => {
    tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
        document.getElementById(`${tab.dataset.target}Form`).classList.add('active');
    });
});

loginForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = loginForm.querySelector('button');
    btn.innerText = 'Signing in...';
    try {
        const formData = new FormData(loginForm);
        const res = await api('/login', {
            method: 'POST',
            body: JSON.stringify(Object.fromEntries(formData))
        });
        state.token = res.data.token;
        state.user = res.data.user;
        saveState();
        closeAuthModal();
        showToast('Welcome back!');
        if(window.location.hash === '#/cart') checkout();
    } catch (error) {
        document.getElementById('loginError').innerText = error.message;
    } finally {
        btn.innerText = 'Sign In';
    }
});

registerForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = registerForm.querySelector('button');
    btn.innerText = 'Creating account...';
    try {
        const formData = new FormData(registerForm);
        const data = Object.fromEntries(formData);
        
        await api('/register', { method: 'POST', body: JSON.stringify(data) });
        
        const res = await api('/login', {
            method: 'POST',
            body: JSON.stringify({ email: data.email, password: data.password })
        });
        state.token = res.data.token;
        state.user = res.data.user;
        saveState();
        closeAuthModal();
        showToast('Account created!');
        if(window.location.hash === '#/cart') checkout();
    } catch (error) {
        document.getElementById('registerError').innerText = error.message;
    } finally {
        btn.innerText = 'Create Account';
    }
});

// Init
updateUI();
router();
