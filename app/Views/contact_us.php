<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <link rel="icon" type="image/png" href="/assets/img/eggsheld_logo.png">
        <title>Contact Us - EggSheld</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/contact_us.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@700&display=swap"
            rel="stylesheet">
    </head>

    <body>

        <?= $this->include('components/navbar') ?>

        <div class="contactus-section">
            <div class="contactus-title">Contact Us!</div>
            <div class="contactus-content">
                <div class="contactus-form-box">
                    <form class="contactus-form" autocomplete="off">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" placeholder="Enter subject here..." disabled>
                        <label for="message">What do you want to tell us?</label>
                        <textarea id="message" name="message" rows="6" placeholder="Type your message here..."
                            disabled></textarea>
                        <button type="button" class="contactus-send-btn" disabled>Send!</button>
                        <div class="contactus-login-note">* You must be logged in to send a message.</div>
                    </form>
                </div>
                <div class="contactus-social-box">
                    <div class="contactus-social-title">You can also contact us through our socials!</div>
                    <a href="#" class="contactus-social-btn contactus-social-btn--fb">
                        <img src="/assets/img/Facebook_logo.png" alt="Facebook"
                            class="contactus-social-icon">@the4horsemans
                    </a>
                    <a href="#" class="contactus-social-btn contactus-social-btn--ig">
                        <img src="/assets/img/Instagram_logo.png" alt="Instagram"
                            class="contactus-social-icon">@the4horsemans
                    </a>
                    <a href="#" class="contactus-social-btn contactus-social-btn--mail">
                        <img src="/assets/img/Gmail_logo.png" alt="Gmail"
                            class="contactus-social-icon">the4horsemans@gmail.com</a>
                </div>
            </div>
        </div>

        <?= $this->include('components/footer') ?>

    </body>

</html>