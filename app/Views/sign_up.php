<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Sign Up - The 4 Horsemans!</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/sign_up.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@700&display=swap"
            rel="stylesheet">
    </head>

    <body>

        <?= $this->include('components/navbar') ?>

        <div class="signup-section">
            <div class="signup-card">
                <form action="/sign_up" method="post" class="signup-form">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" required placeholder="Enter username here...">

                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" required placeholder="Enter email address here...">

                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required placeholder="Enter password here...">

                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" required
                        placeholder="Re-enter password here...">

                    <?php if (isset($validation)): ?>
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