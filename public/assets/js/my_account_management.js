// my_account_management.js
document.addEventListener('DOMContentLoaded', function () {

    // --- Profile Picture Preview Logic ---
    const fileInput = document.getElementById('avatar-file-input');
    const previewDisplay = document.getElementById('avatar-preview-display');
    const nameIndicator = document.getElementById('file-name-indicator');

    if (fileInput && previewDisplay && nameIndicator) {
        fileInput.addEventListener('change', function (event) {
            const files = event.target.files;
            
            if (files && files.length > 0) {
                const selectedFile = files[0];
                
                // Update file name string info text
                nameIndicator.textContent = selectedFile.name;

                // Create a temporary object data URL link to inject inside image window element src
                const objectUrl = URL.createObjectURL(selectedFile);
                previewDisplay.src = objectUrl;

                // Revoke URL memory context after loading complete path frame
                previewDisplay.onload = () => {
                    URL.revokeObjectURL(objectUrl);
                };
            } else {
                nameIndicator.textContent = 'No file chosen';
            }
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