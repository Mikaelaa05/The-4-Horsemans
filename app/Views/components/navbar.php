<?php
$currentPath = uri_string(); // e.g., '' for home, 'eggsheld' for EggSheld
$session = session();
$isLoggedIn = $session->get('isLoggedIn');
$accountType = $session->get('account_type');
?>

<script>
    (function () {
        let loopInterval = null;

        // Sequence assets matching frame logic
        const frames = [
            { img: "Shelldon EggSheld Color No BG - HEAD.png", text: "Loading." },
            { img: "Eggsy EggSheld Color No BG - HEAD.png", text: "Loading.." },
            { img: "Eggward EggSheld Color No BG - HEAD.png", text: "Loading..." },
            { img: "Eggwin EggSheld Color No BG - HEAD.png", text: "Loading." },
            { img: "Megg EggSheld Color No BG - HEAD.png", text: "Loading.." },
            { img: "Eggatha EggSheld New No BG - HEAD.png", text: "Loading..." }
        ];

        function startLoadingSequence() {
            const screen = document.getElementById('global-loading-screen');
            const characterImg = document.getElementById('loading-character');
            const loadingText = document.getElementById('loading-text');
            if (!screen || !characterImg || !loadingText) return;

            // Clear any lingering loop clocks 
            if (loopInterval) clearInterval(loopInterval);

            let currentFrame = 0;

            // Set first frame instantly
            characterImg.src = "/assets/img/loading_screen/" + frames[currentFrame].img;
            loadingText.textContent = frames[currentFrame].text;
            screen.classList.add('active');

            // Cycle frames every 450ms
            loopInterval = setInterval(() => {
                currentFrame = (currentFrame + 1) % frames.length;
                characterImg.src = "/assets/img/loading_screen/" + frames[currentFrame].img;
                loadingText.textContent = frames[currentFrame].text;
            }, 450);
        }

        function endLoadingSequence() {
            const screen = document.getElementById('global-loading-screen');
            if (screen) screen.classList.remove('active');
            if (loopInterval) {
                clearInterval(loopInterval);
                loopInterval = null;
            }
            // Trigger smooth main body layout appearance fade-in
            document.body.classList.add('fade-in');
        }

        // Initialize and clean up when layout structures become available
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', endLoadingSequence);
        } else {
            window.addEventListener('load', endLoadingSequence);
        }

        // Intercept standard user navigation to instantly deploy animation loop
        document.addEventListener('click', function (e) {
            const anchor = e.target.closest('a');
            if (anchor &&
                anchor.href &&
                !anchor.href.includes('#') &&
                anchor.getAttribute('target') !== '_blank' &&
                !anchor.href.startsWith('javascript:')) {
                startLoadingSequence();
            }
        });

        // 🔥 FIX: Intercept forms carefully, excluding those requiring verification
        document.addEventListener('submit', function (e) {
            const form = e.target;

            // If the form has a "no-auto-load" data attribute or class, skip it!
            if (form.hasAttribute('data-no-auto-load') || form.classList.contains('no-auto-load')) {
                return;
            }

            // Optional check: If code validation has already cancelled the submission event, stop
            if (e.defaultPrevented) {
                return;
            }

            startLoadingSequence();
        });

        // Capture Page Refreshes (Ctrl + R, Ctrl + F5, or manual browser reloads)
        window.addEventListener('beforeunload', function () {
            startLoadingSequence();
        });

        // Expose a global hook so complex forms can trigger the loading sequence manually
        window.EggSheld = window.EggSheld || {};
        window.EggSheld.startLoading = startLoadingSequence;
        window.EggSheld.endLoading = endLoadingSequence;
    })();
</script>

<div id="global-loading-screen" class="loading-overlay">
    <div class="loading-content">
        <img id="loading-character" src="" alt="Loading Character" class="loading-sprite">
        <div id="loading-text" class="loading-caption">Loading.</div>
    </div>
</div>

<nav class="navbar">
    <div class="navbar-left">
        <a href="/" class="navbar-brand-link">
            <img src="/assets/img/eggsheld_logo.png" alt="Team Logo" class="navbar-logo">
            <span class="navbar-title">EggSheld</span>
        </a>
    </div>
    <div class="navbar-links">
        <a href="/" class="navbar-link<?= $currentPath === '' ? ' active' : '' ?>">Home</a>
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
        <?php if ($isLoggedIn && $accountType === 'admin'): ?>
            <a href="/admin_panel" class="navbar-link<?= $currentPath === 'admin_panel' ? ' active' : '' ?>">Admin Panel</a>
        <?php endif; ?>
    </div>
</nav>