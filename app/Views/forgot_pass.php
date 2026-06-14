<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Forgot Password - The 4 Horsemans!</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/my_account_management.css">
        <link rel="stylesheet" href="/assets/css/forgot_pass.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@400;700&display=swap"
            rel="stylesheet">
    </head>

    <body>

        <?= $this->include('components/navbar') ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="flash-alert flash-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="flash-alert flash-error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <main class="forgot-pass-container">
            <div class="forgot-pass-card">
                <h1 class="main-title">Forgot Password!</h1>

                <form action="/forgot-password/change" method="POST" class="mgmt-form">

                    <div class="input-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required autocomplete="off">
                    </div>

                    <div class="input-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required autocomplete="off">
                    </div>

                    <div class="input-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" required>
                    </div>

                    <div class="input-group">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>

                    <button type="submit" class="mgmt-btn confirm-btn">Change Password</button>
                </form>
            </div>
        </main>

        <?= $this->include('components/footer') ?>

        <script src="/assets/js/forgot_pass.js"></script>
    </body>

</html>