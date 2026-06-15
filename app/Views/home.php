<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>The 4 Horsemans!</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/eggsheld.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@400;700&display=swap"
            rel="stylesheet">
    </head>

    <body>

        <?= $this->include('components/navbar') ?>

        <main class="home-main-wrapper" id="eggsheld-game-anchor">

            <section class="eggsheld-block green-theme">
                <div class="block-container">
                    <h2 class="block-heading text-yellow">What is EggSheld?</h2>
                    <div class="block-row">
                        <div class="figma-dark-card">
                            <p>EggSheld is a fun and exciting game where you join a cast of quirky egg characters on a
                                wild adventure! Defend your base, utilize specialized tools, and hold off waves of
                                oncoming invaders.</p>
                        </div>
                        <div class="block-asset-frame">
                            <img src="/assets/img/eggsheld_logo.png" alt="EggSheld Logo" class="block-img">
                        </div>
                    </div>
                </div>
            </section>

            <section class="eggsheld-block sand-theme">
                <div class="block-container">
                    <h2 class="block-heading text-brown">Storyline</h2>
                    <div class="block-row row-reverse">
                        <div class="figma-dark-card">
                            <p>The story begins with Megg and friends as they defend their world from the mischievous
                                Fowl Troops and mysterious Shellwalkers. Will they crack under pressure or save the day?
                            </p>
                        </div>
                        <div class="block-asset-frame">
                            <img src="/assets/img/portraits/Megg EggSheld Color No BG - CROPPED.png" alt="Megg"
                                class="block-img">
                        </div>
                    </div>
                </div>
            </section>

            <section class="eggsheld-block green-theme">
                <div class="block-container">
                    <h2 class="block-heading text-yellow">Gallery</h2>

                    <div class="gallery-navigation">
                        <button class="nav-arrow" id="category-left">&lt;</button>
                        <h3 class="gallery-subheading text-yellow" id="current-category-label">Characters</h3>
                        <button class="nav-arrow" id="category-right">&gt;</button>
                    </div>

                    <div class="cards-slider-row">
                        <button class="slider-arrow" id="char-left">&#139;</button>
                        <div class="slider-viewports" id="character-carousel">
                        </div>
                        <button class="slider-arrow" id="char-right">&#155;</button>
                    </div>

                    <div class="character-details-split" id="character-details">
                    </div>
                </div>
            </section>

            <section class="eggsheld-block sand-theme">
                <div class="block-container center-content">
                    <div class="video-container-frame">
                        <iframe src="https://www.youtube.com/embed/xzTIWQVpsNM" frameborder="0"
                            allowfullscreen></iframe>
                    </div>

                    <div class="download-container-box">
                        <h2 class="block-heading text-brown">Download the game!</h2>
                        <a href="/assets/downloads/eggsheld.zip" class="figma-download-btn">Download here!</a>
                    </div>
                </div>
            </section>

        </main>

        <?= $this->include('components/footer') ?>

        <script>
            window.galleryData = <?= $galleryJson ?>;
        </script>
        <script src="/assets/js/gallery.js"></script>

    </body>

</html>