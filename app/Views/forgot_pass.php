<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <link rel="icon" type="image/png" href="/assets/img/eggsheld_logo.png">
        <title>Forgot Password - EggSheld</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/forgot_pass.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@700&display=swap"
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

        <div class="signup-section">
            <div class="signup-card">
                <form action="/forgot-password/change" method="POST" class="signup-form">

                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autocomplete="off"
                        placeholder="Enter username here...">

                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required autocomplete="off"
                        placeholder="Enter email address here...">

                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" required
                        placeholder="Enter new password here...">

                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required
                        placeholder="Re-enter new password here...">

                    <button type="submit" class="signup-btn">Change Password</button>
                </form>
            </div>
        </div>

        <?= $this->include('components/footer') ?>

        <script src="/assets/js/forgot_pass.js"></script>
    </body>

</html>