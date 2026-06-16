// home_audio.js
document.addEventListener('DOMContentLoaded', function () {
    const ambientAudio = document.getElementById('farm-ambient-player');
    const muteToggleButton = document.getElementById('audio-toggle-mute-btn');
    const stopSignOverlay = muteToggleButton.querySelector('.status-stop-icon');
    const volumeSlider = document.getElementById('audio-volume-slider');

    // Set initial configuration context variables
    let internalMuteState = true; 
    ambientAudio.volume = volumeSlider.value;
    ambientAudio.muted = true; // Start clean to honor browser security protocols

    // Function to handle unmute and playback initiation safely
    function playAmbientAudio() {
        ambientAudio.play().then(() => {
            ambientAudio.muted = false;
            internalMuteState = false;
            stopSignOverlay.classList.add('hidden-mute');
        }).catch(err => {
            console.log("Autoplay blocked. Awaiting user explicit interface gesture interaction.");
        });
    }

    // Explicit Toggle Click Controller Rule Logic
    muteToggleButton.addEventListener('click', function (e) {
        e.stopPropagation(); // Stop parent bubbling actions
        
        if (internalMuteState) {
            // Unmute & Play
            playAmbientAudio();
        } else {
            // Mute active process tracks
            ambientAudio.muted = true;
            internalMuteState = true;
            stopSignOverlay.classList.remove('hidden-mute');
        }
    });

    // Handle slide rule interaction value adjustments updates
    volumeSlider.addEventListener('input', function () {
        const targetVolumeValue = parseFloat(this.value);
        ambientAudio.volume = targetVolumeValue;

        if (targetVolumeValue === 0) {
            ambientAudio.muted = true;
            internalMuteState = true;
            stopSignOverlay.classList.remove('hidden-mute');
        } else if (internalMuteState) {
            // Sliding up automatically unmutes the source context tracks
            ambientAudio.muted = false;
            internalMuteState = false;
            stopSignOverlay.classList.add('hidden-mute');
            if (ambientAudio.paused) {
                ambientAudio.play();
            }
        }
    });

    // Fallback security trigger handler context helper (Fires on general document click events)
    function clearFirstInteractionBlocker() {
        if (internalMuteState && ambientAudio.paused) {
            // Optional: Uncomment below line if you want audio to turn on automatically upon any first page click
             playAmbientAudio();
        }
        document.removeEventListener('click', clearFirstInteractionBlocker);
    }
    document.addEventListener('click', clearFirstInteractionBlocker);
});