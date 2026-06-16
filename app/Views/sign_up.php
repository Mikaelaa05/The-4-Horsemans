<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <link rel="icon" type="image/png" href="/assets/img/eggsheld_logo.png">
        <title>Sign Up - EggSheld</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/sign_up.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@700&display=swap"
            rel="stylesheet">
    </head>

    <body>

        <?= $this->include('components/navbar') ?>

        <div class="signup-section">
            <div class="signup-card">
                <form action="/sign_up" method="post" class="signup-form" novalidate>
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" placeholder="Enter username here..."
                        value="<?= old('username') ?>">

                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" placeholder="Enter email address here..."
                        value="<?= old('email') ?>">

                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Enter password here...">

                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirm_password"
                        placeholder="Re-enter password here...">

                    <?php if (isset($validation) && !empty($validation->getErrors())): ?>
                        <div class="signup-errors">
                            <?= $validation->listErrors() ?>
                        </div>
                    <?php endif; ?>

                    <button type="submit" class="signup-btn">Enter!</button>
                </form>
            </div>
        </div>

        <?= $this->include('components/footer') ?>

        <script src="/assets/js/sign_up.js"></script>

    </body>

</html>