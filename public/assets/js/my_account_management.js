// my_account_management.js
document.addEventListener('DOMContentLoaded', function () {

    // --- Curated Character Selection System Logic ---
    const avatarCards = document.querySelectorAll('.avatar-option-card');
    const hiddenAvatarInput = document.getElementById('selected-avatar-path');

    if (avatarCards.length > 0 && hiddenAvatarInput) {
        avatarCards.forEach(card => {
            card.addEventListener('click', function () {
                // Clear active-selection CSS rules from all siblings
                avatarCards.forEach(c => c.classList.remove('active-selection'));
                
                // Active highlight on the clicked selection
                this.classList.add('active-selection');
                
                // Pull out the filename path data value and map it straight inside hidden input text field
                const chosenAssetFilename = this.getAttribute('data-filename');
                hiddenAvatarInput.value = chosenAssetFilename;
            });
        });
    }

    // --- Danger Zone Account Deletion Validation Modals Logic ---
    const triggerBtn = document.getElementById('trigger-delete-modal-btn');
    const cancelModalBtn = document.getElementById('close-modal-btn');
    const modalOverlay = document.getElementById('account-deletion-modal');

    if (triggerBtn && cancelModalBtn && modalOverlay) {
        // Show overlay window box view
        triggerBtn.addEventListener('click', () => {
            modalOverlay.classList.remove('hidden');
        });

        // Hide overlay window box view on cancel
        cancelModalBtn.addEventListener('click', () => {
            modalOverlay.classList.add('hidden');
        });

        // Close when clicking directly on the background dark shroud container row mask
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) {
                modalOverlay.classList.add('hidden');
            }
        });
    }
});