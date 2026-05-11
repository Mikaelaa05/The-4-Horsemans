<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>About Us - The 4 Horsemans</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/about_us.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@700&display=swap"
            rel="stylesheet">
    </head>

    <body>
            <?= $this->include('components/navbar') ?>

        <div class="about-section">
            <h1 class="about-title">Meet The 4 Horsemans</h1>
            <div class="team-gallery" id="team-gallery"></div>
            <div class="team-desc-box" id="team-desc-box"></div>
        </div>

            <?= $this->include('components/footer') ?>

        <script>
            window.teamData = <?= $teamJson ?>;
        </script>
        <script src="/assets/js/about_us.js"></script>
    </body>

</html>