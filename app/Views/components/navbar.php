<?php
$currentPath = uri_string(); // e.g., '' for home, 'eggsheld' for EggSheld
?>
<!-- Navbar -->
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
        <a href="/my_account_management"
            class="navbar-link<?= $currentPath === 'my_account_management' ? ' active' : '' ?>">My Account</a>
        <a href="/contact_us" class="navbar-link<?= $currentPath === 'contact_us' ? ' active' : '' ?>">Contact Us</a>
        <a href="/admin_panel" class="navbar-link<?= $currentPath === 'admin_panel' ? ' active' : '' ?>">Admin Panel</a>
        <a href="/privacy_policy" class="navbar-link<?= $currentPath === 'privacy_policy' ? ' active' : '' ?>">Privacy
            Policy</a>
    </div>
</nav>