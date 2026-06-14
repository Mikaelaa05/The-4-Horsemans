// forgot_pass.js
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================================================
    // AUTOMATIC NOTIFIER REMOVAL TIMEOUT (10 Seconds Lifecycle)
    // ==========================================================================
    const alertBanner = document.querySelector('.flash-alert');
    if (alertBanner) {
        setTimeout(function () {
            // Smoothly animate opacity and slide upwards back into concealment
            alertBanner.style.opacity = "0";
            alertBanner.style.transform = "translateY(-100%)";
            
            // Wipe elements entirely from page context flow once rendering calculations finalize
            setTimeout(function () {
                alertBanner.remove();
            }, 500);
        }, 10000); 
    }
});