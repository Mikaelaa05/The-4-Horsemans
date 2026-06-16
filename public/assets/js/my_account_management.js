// my_account_management.js
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================================================
    // FEEDBACK 2: 10-SECOND AUTOMATIC NOTIFIER REMOVAL TIMEOUT
    // ==========================================================================
    const alertBanner = document.querySelector('.flash-alert');
    if (alertBanner) {
        setTimeout(function () {
            alertBanner.style.opacity = "0";
            alertBanner.style.transform = "translateY(-20px)";
            
            setTimeout(function () {
                alertBanner.remove();
            }, 500);
        }, 10000);
    }

    // ==========================================================================
    // CHARACTER GRID SELECTION LOGIC (Unchanged)
    // ==========================================================================
    const avatarCards = document.querySelectorAll('.avatar-option-card');
    const hiddenAvatarInput = document.getElementById('selected-avatar-path');

    if (avatarCards.length > 0 && hiddenAvatarInput) {
        avatarCards.forEach(card => {
            card.addEventListener('click', function () {
                avatarCards.forEach(c => c.classList.remove('active-selection'));
                this.classList.add('active-selection');
                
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
    
    let pendingSubmitForm = null;

    // Hook onto standard forms (Username, Email, Password)
    const confirmForms = document.querySelectorAll('.confirm-required-form');
    confirmForms.forEach(form => {
        form.addEventListener('submit', function (event) {
            event.preventDefault(); // Halt standard execution
            pendingSubmitForm = this;

            const explicitPromptMsg = this.getAttribute('data-message') || "Confirm changes?";
            
            modalTitleText.textContent = "CONFIRM CHANGES?";
            modalBodyText.textContent = explicitPromptMsg;

            customModal.style.display = 'flex';
        });
    });

    // Hook separately onto Avatar Form structure
    const avatarForm = document.getElementById('avatar-settings-form');
    if (avatarForm) {
        avatarForm.addEventListener('submit', function (event) {
            event.preventDefault(); 
            pendingSubmitForm = this;

            modalTitleText.textContent = "CHANGE PROFILE PICTURE?";
            modalBodyText.textContent = "Are you sure you want to update your current avatar selection?";

            customModal.style.display = 'flex';
        });
    }

    // 🔥 FIX: Trigger loading screen ONLY after user confirms the custom modal
    if (modalConfirmBtn) {
        modalConfirmBtn.addEventListener('click', function () {
            customModal.style.display = 'none';
            if (pendingSubmitForm) {
                if (window.EggSheld && typeof window.EggSheld.startLoading === 'function') {
                    window.EggSheld.startLoading(); // Fire animated retro sequence manually!
                }
                pendingSubmitForm.submit(); 
            }
        });
    }

    if (modalCancelBtn) {
        modalCancelBtn.addEventListener('click', function () {
            customModal.style.display = 'none';
            pendingSubmitForm = null;
        });
    }

    if (customModal) {
        customModal.addEventListener('click', function (e) {
            if (e.target === customModal) {
                customModal.style.display = 'none';
                pendingSubmitForm = null;
            }
        });
    }

    // ==========================================================================
    // DANGER ZONE DELETION MODAL LOGIC 
    // ==========================================================================
    const triggerBtn = document.getElementById('trigger-delete-modal-btn');
    const cancelModalBtn = document.getElementById('close-modal-btn');
    const modalOverlay = document.getElementById('account-deletion-modal');
    const deletionForm = document.getElementById('deletion-form');

    if (triggerBtn && cancelModalBtn && modalOverlay) {
        triggerBtn.addEventListener('click', () => {
            modalOverlay.classList.remove('hidden');
        });

        cancelModalBtn.addEventListener('click', () => {
            modalOverlay.classList.add('hidden');
        });

        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) {
                modalOverlay.classList.add('hidden');
            }
        });
    }

    // 🔥 FIX: Trigger loading screen when confirming irreversible account deletion
    if (deletionForm) {
        deletionForm.addEventListener('submit', function () {
            if (window.EggSheld && typeof window.EggSheld.startLoading === 'function') {
                window.EggSheld.startLoading();
            }
        });
    }
});