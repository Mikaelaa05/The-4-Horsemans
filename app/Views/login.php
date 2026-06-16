<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <link rel="icon" type="image/png" href="/assets/img/eggsheld_logo.png">
        <title>Login - EggSheld</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/login.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@700&display=swap"
            rel="stylesheet">
    </head>

    <body>
        <?= $this->include('components/navbar') ?>

        <div class="signup-section">
            <div class="signup-card">
                <form action="/login" method="post" class="signup-form">
                    <label for="username_or_email">Username or Email</label>
                    <input type="text" name="username_or_email" id="username_or_email" required
                        placeholder="Enter username or email...">

                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required placeholder="Enter password...">

                    <a href="/forgot_pass" class="forgot-link">Forgot Password?</a>

                    <?php if (isset($validation) && $validation): ?>
                        <div class="signup-errors">
                            <?= $validation->listErrors() ?>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($error)): ?>
                        <div class="signup-errors">
                            <?= esc($error) ?>
                        </div>
                    <?php endif; ?>

                    <button type="submit" class="signup-btn">Login</button>
                </form>
            </div>
        </div>

        <?= $this->include('components/footer') ?>
        <script src="/assets/js/login.js"></script>
    </body>

</html>