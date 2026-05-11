<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>The 4 Horsemans!</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/eggsheld.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@700&display=swap"
            rel="stylesheet">
    </head>

    <body>

        <?= $this->include('components/navbar') ?>

        <div class="eggsheld-section">

            <h2 class="eggsheld-what-title">What is EggSheld?</h2>
            <div class="eggsheld-desc">
                <div class="desc-text cartoony-box">
                    EggSheld is a fun and exciting game where you join a cast of quirky egg characters on a wild
                    adventure!
                </div>
                <img src="/assets/img/eggsheld_logo.png" alt="EggSheld Logo" class="eggsheld-logo">
            </div>

            <h2 class="eggsheld-story-title">Storyline</h2>
            <div class="storyline-section">
                <img src="/assets/img/Megg EggSheld Color No BG.png" alt="Megg" class="megg-img">
                <div class="storyline-text cartoony-box">
                    The story begins with Megg and friends as they defend their world from the mischievous Fowl Troops
                    and
                    mysterious Shellwalkers. Will they crack under pressure or save the day?
                </div>
            </div>

            <h2 class="eggsheld-gallery-title">Gallery</h2>

            <div class="gallery-section">
                <div class="gallery-categories">
                    <div class="category-carousel">
                        <button class="arrow" id="category-left">&lt;</button>
                        <div class="category-list" id="category-list"></div>
                        <button class="arrow" id="category-right">&gt;</button>
                    </div>
                </div>

                <div class="character-carousel-wrapper">
                    <button class="arrow" id="char-left">&lt;</button>
                    <div class="gallery-carousel" id="character-carousel"></div>
                    <button class="arrow" id="char-right">&gt;</button>
                </div>

                <div class="character-details" id="character-details"></div>

            </div>

            <h1 class="eggsheld-title">Promotional Video</h1>
            <div class="eggsheld-video">
                <div class="video-wrapper">
                    <iframe src="https://www.youtube.com/embed/xzTIWQVpsNM" frameborder="0" allowfullscreen></iframe>
                </div>
            </div>

            <h2 class="eggsheld-download-title">Download the game!</h2>
            <a href="/assets/downloads/eggsheld.zip" class="download-btn">Download here!</a>

        </div>

        <?= $this->include('components/footer') ?>

        <script>
            window.galleryData = <?= $galleryJson ?>;
        </script>
        <script src="/assets/js/eggsheld_gallery.js"></script>

    </body>

</html>