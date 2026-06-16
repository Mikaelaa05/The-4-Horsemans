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

        <audio id="farm-ambient-player" loop>
            <source
                src="/assets/audio/Chicken Sounds, Sound of Chickens On The Farm  HD Video  HQ Audio by Robert's AV Productions.mp3"
                type="audio/mpeg">
        </audio>

        <div class="audio-control-panel">
            <div class="audio-icon-wrapper" id="audio-toggle-mute-btn">
                <img src="/assets/img/White Musical Note - NO BG.png" alt="Audio Note Indicator"
                    class="base-audio-note">
                <img src="/assets/img/Stop Sign Icon - NO BG.png" alt="Muted Indicator" class="status-stop-icon">
            </div>
            <input type="range" id="audio-volume-slider" min="0" max="1" step="0.01" value="0.50"
                aria-label="Volume Slider Control">
        </div>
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
                            <img src="/assets/img/The 4 Horsemans Team Logo No BG.png" class="block-img"
                                alt="Team Logo">
                        </div>
                    </div>
                </div>
                <div class="section-bottom-decoration grass-decor"></div>
            </section>

            <section class="eggsheld-block sand-theme">
                <div class="block-container center-content">
                    <h2 class="block-heading text-brown">The Dev Team</h2>
                    <div class="video-container-frame">
                        <img src="/assets/img/about_us/The 4 Horsemans Team Photo.jpg" alt="The 4 Horsemans Team Photo"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                </div>
                <div class="section-bottom-decoration chicken-decor"></div>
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
                        <iframe src="https://www.youtube.com/embed/68mirDwQGas" title="EggSheld Team Promo Video"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    </div>
                </div>
                <div class="section-bottom-decoration chicken-decor"></div>
            </section>

        </div>

        <?= $this->include('components/footer') ?>

        <script>
            window.teamData = <?= $teamJson ?>;
        </script>
        <script src="/assets/js/about_us.js"></script>

        <script src="/assets/js/home_audio.js"></script>
    </body>

</html>