<?php
$currentPath = uri_string(); // e.g., '' for home, 'eggsheld' for EggSheld
$session = session();
$isLoggedIn = $session->get('isLoggedIn');
$accountType = $session->get('account_type');
?>
<nav class="navbar">
    <div class="navbar-left">
        <img src="/assets/img/team_logo.png" alt="Team Logo" class="navbar-logo">
        <span class="navbar-title">The 4 Horsemans</span>
    </div>
    <div class="navbar-links">
        <a href="/" class="navbar-link<?= $currentPath === '' ? ' active' : '' ?>">Home</a>
        <a href="/eggsheld" class="navbar-link<?= $currentPath === 'eggsheld' ? ' active' : '' ?>">EggSheld</a>
        <a href="/about_us" class="navbar-link<?= $currentPath === 'about_us' ? ' active' : '' ?>">About Us</a>
        <a href="/forums" class="navbar-link<?= $currentPath === 'forums' ? ' active' : '' ?>">Forums</a>
        <div class="navbar-account-dropdown">
            <a href="/my_account_management"
                class="navbar-link<?= $currentPath === 'my_account_management' ? ' active' : '' ?>">
                My Account
                <span class="arrow">&#9650;</span>
            </a>
            <div class="dropdown-menu">
                <?php if (!$isLoggedIn): ?>
                    <a href="/sign_up" class="dropdown-item">Sign Up</a>
                    <a href="/login" class="dropdown-item">Login</a>
                <?php else: ?>
                    <a href="/my_account_management" class="dropdown-item">Manage</a>
                    <a href="/logout" class="dropdown-item">Logout</a>
                <?php endif; ?>
            </div>
        </div>
        <a href="/contact_us" class="navbar-link<?= $currentPath === 'contact_us' ? ' active' : '' ?>">Contact Us</a>
        <?php if ($isLoggedIn && $accountType === 'admin'): ?>
            <a href="/admin_panel" class="navbar-link<?= $currentPath === 'admin_panel' ? ' active' : '' ?>">Admin Panel</a>
        <?php endif; ?>
    </div>
</nav>