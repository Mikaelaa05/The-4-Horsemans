// my_account_management.js
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================================================
    // FEEDBACK 2: 10-SECOND AUTOMATIC NOTIFIER REMOVAL TIMEOUT
    // ==========================================================================
    const alertBanner = document.querySelector('.flash-alert');
    if (alertBanner) {
        setTimeout(function () {
            // Smoothly animate the opacity away
            alertBanner.style.opacity = "0";
            alertBanner.style.transform = "translateY(-20px)";
            
            // Completely wipe the banner from the layout structure after the animation completes
            setTimeout(function () {
                alertBanner.remove();
            }, 500);
        }, 10000); // 10000 milliseconds = 10 Seconds
    }

    // ==========================================================================
    // CHARACTER GRID SELECTION LOGIC (Unchanged)
    // ==========================================================================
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

    // ==========================================================================
    // FEEDBACK 1: CUSTOM THEMED ACCOUNT/AVATAR CONFIRMATION MODALS ENGINE
    // ==========================================================================
    const customModal = document.getElementById('custom-confirm-modal');
    const modalTitleText = document.getElementById('custom-modal-title-text');
    const modalBodyText = document.getElementById('custom-modal-body-msg');
    const modalConfirmBtn = document.getElementById('modal-confirm-btn');
    const modalCancelBtn = document.getElementById('modal-cancel-btn');
    
    let pendingSubmitForm = null; // Tracks which form requested authorization

    // Hook onto standard forms (Username, Email, Password)
    const confirmForms = document.querySelectorAll('.confirm-required-form');
    confirmForms.forEach(form => {
        form.addEventListener('submit', function (event) {
            event.preventDefault(); // Halt browser native confirm dialogue
            pendingSubmitForm = this;

            // Extract prompt messaging dynamically configured in data attribute
            const explicitPromptMsg = this.getAttribute('data-message') || "Confirm changes?";
            
            // Adjust modal details to align perfectly with text
            modalTitleText.textContent = "CONFIRM CHANGES?";
            modalBodyText.textContent = explicitPromptMsg;

            // Trigger Display
            customModal.style.display = 'flex';
        });
    });

    // Hook separately onto Avatar Form structure to leverage the custom layout seamlessly
    const avatarForm = document.getElementById('avatar-settings-form');
    if (avatarForm) {
        avatarForm.addEventListener('submit', function (event) {
            event.preventDefault(); // Stop native submission route
            pendingSubmitForm = this;

            // Display themed typography inside our modal layout window
            modalTitleText.textContent = "CHANGE PROFILE PICTURE?";
            modalBodyText.textContent = "Are you sure you want to update your current avatar selection?";

            customModal.style.display = 'flex';
        });
    }

    // Modal Confirmation Execution Logic
    if (modalConfirmBtn) {
        modalConfirmBtn.addEventListener('click', function () {
            customModal.style.display = 'none';
            if (pendingSubmitForm) {
                pendingSubmitForm.submit(); // Force native submission bypass
            }
        });
    }

    // Modal Closure Cancellations
    if (modalCancelBtn) {
        modalCancelBtn.addEventListener('click', function () {
            customModal.style.display = 'none';
            pendingSubmitForm = null;
        });
    }

    // Safe Background Backdrop Mask Touch Close Hook
    if (customModal) {
        customModal.addEventListener('click', function (e) {
            if (e.target === customModal) {
                customModal.style.display = 'none';
                pendingSubmitForm = null;
            }
        });
    }

    // ==========================================================================
    // DANGER ZONE DELETION MODAL LOGIC (Unchanged)
    // ==========================================================================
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