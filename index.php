<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AL MISBAH TRADING - POS System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php if (!$isLoggedIn): ?>
    <div class="login-page">
        <div class="login-card">
            <div class="login-logo">
                <img src="assets/uploads/logo/amt-logo.png" alt="AMT Logo">
                <h2>AL MISBAH TRADING</h2>
                <p>Point of Sale System</p>
            </div>
            <div id="login-error" class="login-error"></div>
            <form id="login-form" class="login-form">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Enter username" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>
        </div>
    </div>
    <script>
        document.getElementById('login-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const errorDiv = document.getElementById('login-error');
            
            try {
                const response = await fetch('api/auth.php?action=login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ username, password })
                });
                const data = await response.json();
                
                if (data.success) {
                    window.location.reload();
                } else {
                    errorDiv.textContent = data.error || 'Login failed';
                    errorDiv.style.display = 'block';
                }
            } catch (err) {
                errorDiv.textContent = 'Connection error. Please try again.';
                errorDiv.style.display = 'block';
            }
        });
    </script>
    <?php else: ?>
    <header class="header">
        <div class="header-brand">
            <button id="menu-toggle" class="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
            <img src="assets/uploads/logo/amt-logo.png" alt="Logo" class="logo">
            <h1>AL MISBAH TRADING</h1>
        </div>
        <div class="header-info">
            <span id="datetime" class="header-datetime"></span>
            <div class="header-user" onclick="toggleUserMenu()">
                <div class="avatar">
                    <?= strtoupper(substr($_SESSION['full_name'] ?? $_SESSION['username'], 0, 1)) ?>
                </div>
                <span id="user-name"><?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']) ?></span>
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </header>
    
    <div id="sidebar-overlay" class="sidebar-overlay"></div>
    <aside id="sidebar" class="sidebar">
        <nav class="sidebar-nav">
            <button class="nav-item active" data-tab="pos">
                <i class="fas fa-cash-register"></i>
                <span>Point of Sale</span>
            </button>
            <button class="nav-item" data-tab="inventory">
                <i class="fas fa-boxes-stacked"></i>
                <span>Inventory</span>
            </button>
            <button class="nav-item" data-tab="quotation">
                <i class="fas fa-file-invoice"></i>
                <span>Quotations</span>
            </button>
            <button class="nav-item" data-tab="delivery">
                <i class="fas fa-truck"></i>
                <span>Delivery Notes</span>
            </button>
            <button class="nav-item" data-tab="clients">
                <i class="fas fa-users"></i>
                <span>Clients</span>
            </button>
            <button class="nav-item" data-tab="reports">
                <i class="fas fa-chart-line"></i>
                <span>Reports</span>
            </button>
            <button class="nav-item" data-tab="settings">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </button>
            <button class="nav-item" onclick="App.logout()">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </nav>
    </aside>
    
    <main class="main-content">
        <?php include 'modules/pos.php'; ?>
        <?php include 'modules/inventory.php'; ?>
        <?php include 'modules/quotations.php'; ?>
        <?php include 'modules/deliveries.php'; ?>
        <?php include 'modules/clients.php'; ?>
        <?php include 'modules/reports.php'; ?>
        <?php include 'modules/settings.php'; ?>
    </main>
    
    <?php include 'modules/modals.php'; ?>
    
    <script src="assets/js/app.js"></script>
    <script>
        function toggleUserMenu() {
            const dropdown = document.getElementById('user-dropdown');
            if (dropdown) dropdown.classList.toggle('show');
        }
        
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.header-user')) {
                const dropdown = document.getElementById('user-dropdown');
                if (dropdown) dropdown.classList.remove('show');
            }
        });
    </script>
    <?php endif; ?>
</body>
</html>
