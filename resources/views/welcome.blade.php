<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Madkhan.Shop | Premium E-Commerce</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;500;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    
    <!-- Navbar -->
    <nav class="glass-nav">
        <div class="nav-container">
            <a href="#/" class="logo">Madkhan<span class="accent">.</span>Shop</a>
            
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="Search premium products..." autocomplete="off">
            </div>

            <div class="nav-links">
                <a href="#/" class="nav-item">Shop</a>
                <a href="#/orders" class="nav-item" id="navOrdersLink" style="display: none;">Orders</a>
                <a href="#/cart" class="nav-item cart-btn">
                    Cart <span class="cart-badge" id="cartBadge">0</span>
                </a>
                <a href="#" class="nav-item btn-primary" id="navAuthBtn">Login</a>
            </div>
        </div>
    </nav>

    <!-- Main Application Container (Routing Target) -->
    <main id="app">
        <!-- Dynamic Content Injected Here -->
    </main>

    <!-- Authentication Modal -->
    <div id="authModal" class="modal-overlay hidden">
        <div class="modal-glass">
            <button class="modal-close" id="closeAuthModal">&times;</button>
            <div class="auth-tabs">
                <button class="tab active" data-target="login">Login</button>
                <button class="tab" data-target="register">Register</button>
            </div>
            
            <form id="loginForm" class="auth-form active">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <p class="error-msg" id="loginError"></p>
                <button type="submit" class="btn-primary full-width">Sign In</button>
            </form>

            <form id="registerForm" class="auth-form">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" required>
                </div>
                <p class="error-msg" id="registerError"></p>
                <button type="submit" class="btn-primary full-width">Create Account</button>
            </form>
        </div>
    </div>

    <!-- Notification Toast -->
    <div id="toast" class="toast hidden">Message</div>

    <!-- Custom JS -->
    <script src="/js/app.js"></script>
</body>
</html>
