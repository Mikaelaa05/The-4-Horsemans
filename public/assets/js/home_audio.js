// home_audio.js
document.addEventListener('DOMContentLoaded', function () {
    const ambientAudio = document.getElementById('farm-ambient-player');
    const muteToggleButton = document.getElementById('audio-toggle-mute-btn');
    const stopSignOverlay = muteToggleButton.querySelector('.status-stop-icon');
    const volumeSlider = document.getElementById('audio-volume-slider');

    // Start completely stopped/muted by default to respect browser rules safely
    let isPlaying = false; 
    ambientAudio.volume = volumeSlider.value;
    ambientAudio.muted = true;

    function playAudio() {
        ambientAudio.play().then(() => {
            ambientAudio.muted = false;
            isPlaying = true;
            stopSignOverlay.classList.add('hidden-mute'); // Hide stop icon when playing
        }).catch(err => {
            console.log("Autoplay blocked. Awaiting user interaction.");
        });
    }

    function pauseAudio() {
        ambientAudio.pause();
        isPlaying = false;
        stopSignOverlay.classList.remove('hidden-mute'); // Show stop icon when paused
    }

    // Explicit Mute/Play Button Event
    muteToggleButton.addEventListener('click', function (e) {
        e.stopPropagation(); // Stop event bubbling up to document click handlers
        if (!isPlaying) {
            playAudio();
        } else {
            pauseAudio();
        }
    });

    // Handle Volume Slider Inputs
    volumeSlider.addEventListener('input', function () {
        const targetVolume = parseFloat(this.value);
        ambientAudio.volume = targetVolume;

        if (targetVolume === 0) {
            pauseAudio();
        } else if (!isPlaying) {
            playAudio();
        }
    });

    // Unmute gently on first user interaction anywhere on the page
    function handleFirstGesture() {
        if (!isPlaying) {
            playAudio();
        }
        document.removeEventListener('click', handleFirstGesture);
    }
    document.addEventListener('click', handleFirstGesture);
});