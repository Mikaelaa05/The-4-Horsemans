<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>The 4 Horsemans!</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@700&display=swap"
            rel="stylesheet">
    </head>

    <body>

        <?= $this->include('components/navbar') ?>

        <!-- Main Content -->
        <div class="main-content">
            <div class="main-title">The 4 Horsemans!</div>
            <div class="main-buttons">
                <button class="main-btn">EggSheld</button>
                <button class="main-btn">About Us</button>
            </div>
            <div class="sub-buttons">
                <button class="sub-btn">Login here!</button>
                <button class="sub-btn">Sign Up here!</button>
            </div>
        </div>

        <?= $this->include('components/footer') ?>

    </body>

</html>