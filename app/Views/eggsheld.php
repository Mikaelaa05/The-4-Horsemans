<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <link rel="icon" type="image/png" href="/assets/img/eggsheld_logo.png">
        <title>About Us - EggSheld</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/eggsheld.css">
        <link rel="stylesheet" href="/assets/css/about_us.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@700&display=swap"
            rel="stylesheet">
    </head>

    <body>
        <?= $this->include('components/navbar') ?>

        <div class="home-main-wrapper">

            <section class="eggsheld-block green-theme">
                <div class="block-container center-content">
                    <h2 class="block-heading text-yellow">Who Are We?</h2>
                    <div class="block-row">
                        <div class="figma-dark-card">
                            <p> We are <strong>The 4 Horsemans</strong>, a dedicated group of developers, creators, and
                                artists passionate about turning quirky, creative ideas into highly engaging gaming
                                experiences. Driven by our love for strategy and fun, we poured our hearts into building
                                the vibrant world of EggSheld.</p>
                        </div>
                        <div class="block-asset-frame">
                            <img src="/assets/img/portraits/Shelldon EggSheld Color No BG - CROPPED.png"
                                class="block-img" alt="Shelldon Mascot">
                        </div>
                    </div>
                </div>
                <div class="section-bottom-decoration grass-decor"></div>
            </section>

            <section class="eggsheld-block sand-theme">
                <div class="block-container center-content">
                    <h2 class="block-heading text-brown">The Dev Team</h2>
                    <div class="video-container-frame">
                        <img src="/assets/img/about_us/team_photo.jpg" alt="The 4 Horsemans Team Photo"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
            </section>

            <section class="eggsheld-block green-theme">
                <div class="block-container center-content">
                    <h2 class="block-heading text-yellow">Meet The Team</h2>

                    <div class="cards-slider-row">
                        <div class="slider-viewports" id="team-gallery">
                        </div>
                    </div>

                    <div class="character-details-split" id="team-desc-box">
                    </div>
                </div>
                <div class="section-bottom-decoration grass-decor"></div>
            </section>

            <section class="eggsheld-block sand-theme">
                <div class="block-container center-content">
                    <h2 class="block-heading text-brown">See Us In Action</h2>
                    <div class="video-container-frame">
                        <iframe src="https://www.youtube.com/embed/YOUR_VIDEO_ID_HERE" title="EggSheld Team Promo Video"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    </div>
                </div>
            </section>

        </div>

        <?= $this->include('components/footer') ?>

        <script>
            window.teamData = <?= $teamJson ?>;
        </script>
        <script src="/assets/js/about_us.js"></script>
    </body>

</html>