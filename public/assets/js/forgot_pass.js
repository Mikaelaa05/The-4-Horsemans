// forgot_pass.js
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================================================
    // AUTOMATIC NOTIFIER REMOVAL TIMEOUT (10 Seconds Lifecycle)
    // ==========================================================================
    const alertBanner = document.querySelector('.flash-alert');
    if (alertBanner) {
        setTimeout(function () {
            // Smoothly animate opacity and layout slide transitions away
            alertBanner.style.opacity = "0";
            alertBanner.style.transform = "translateY(-20px)";
            
            // Wipe elements entirely from page context flow once rendering calculations finalize
            setTimeout(function () {
                alertBanner.remove();
            }, 500);
        }, 10000); 
    }
});