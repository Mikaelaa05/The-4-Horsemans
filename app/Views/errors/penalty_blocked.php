<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Access Revoked - System Moderation Notice</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@700&display=swap"
            rel="stylesheet">
        <style>
            body {
                background-color: #1a1a1a;
                color: #fff;
                font-family: 'Montserrat', sans-serif;
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100vh;
                margin: 0;
            }

            .blocked-box {
                background-color: #D83A3A;
                border: 6px solid #000;
                padding: 40px;
                box-shadow: 10px 10px 0px #000;
                text-align: center;
                max-width: 600px;
                width: 90%;
            }

            h1 {
                font-family: 'Luckiest Guy';
                font-size: 3rem;
                -webkit-text-stroke: 1.5px #000;
                margin-top: 0;
                text-shadow: 3px 3px 0px #000;
            }

            p {
                font-size: 1.2rem;
                font-weight: 700;
                line-height: 1.6;
                color: #fff;
            }

            .reason-box {
                background-color: #000;
                color: #f7d060;
                padding: 15px;
                font-family: monospace;
                border-radius: 4px;
                margin: 20px 0;
                text-align: left;
                font-size: 1.1rem;
            }

            .timer {
                font-size: 1.5rem;
                font-family: 'Luckiest Guy';
                color: #fff;
                background: #000;
                display: inline-block;
                padding: 10px 20px;
                border: 3px solid #fff;
                margin-top: 15px;
            }
        </style>
    </head>

    <body>

        <div class="blocked-box">
            <h1>ACCESS DENIED!</h1>
            <p>Your authentication token permissions have been restricted due to a violation of community guidelines
                guidelines rules.</p>

            <p><strong>ACCOUNT STATUS:</strong> <?= strtoupper(esc($status)) ?></p>

            <div class="reason-box">
                <strong>📋 REASON RECORDED:</strong><br>
                <?= esc($reason ? $reason : 'No analytical tracking log description provided by processing administrator.') ?>
            </div>

            <?php if ($status === 'suspended' && !empty($expires_at)): ?>
                <div class="timer-container" style="margin-top: 25px;">
                    <p>TIME REMAINING UNTIL RESTORATION:</p>
                    <div id="countdownClock"
                        style="font-family: monospace; font-size: 2.5rem; color: #f7d060; font-weight: bold; background: #000; padding: 10px; display: inline-block; border: 3px solid #000;">
                        Calculating...
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        // Target the absolute expiration time passed down from your Filter system logic
                        const targetDate = new Date("<?= date('Y-m-d\TH:i:s', strtotime($expires_at)) ?>").getTime();

                        const timerInterval = setInterval(() => {
                            const now = new Date().getTime();
                            const distance = targetDate - now;

                            if (distance <= 0) {
                                clearInterval(timerInterval);
                                document.getElementById("countdownClock").innerHTML = "RESTORED!";
                                // Refresh the browser automatically so the filter lets them back in!
                                setTimeout(() => { window.location.reload(); }, 1500);
                                return;
                            }

                            // Time math calculations for days, hours, minutes, and seconds
                            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                            // Render dynamic layout string interface updates
                            document.getElementById("countdownClock").innerHTML =
                                (days > 0 ? days + "d " : "") + hours + "h " + minutes + "m " + seconds + "s";
                        }, 1000);
                    });
                </script>
                        <?php endif; ?>
        </div>

    </body>

</html>