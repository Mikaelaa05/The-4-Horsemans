// forums.js

function showMenu(btn) {
    event.preventDefault();
    // Hide all other menus
    document.querySelectorAll('.post-menu').forEach(menu => {
        if (menu !== btn.nextElementSibling) menu.style.display = 'none';
    });
    let menu = btn.nextElementSibling;
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
}

/**
 * 🔥 INTEGRATED FUNCTION TO POST NETWORK FETCH QUERIES TO CONTROLLER PIPELINES
 */
function reportPost(postId) {
    event.preventDefault();
    // Display the custom themed destructive reporting modal layout window
    EggSheld.showReportConfirmation(postId);
}

/**
 * 🔥 TRIGGER THE CUSTOM DELETION MODAL ENGINE
 */
function deletePost(postId) {
    event.preventDefault();
    // Display the custom themed destructive deletion modal layout window
    EggSheld.showDeleteConfirmation(postId);
}

// Hide menus when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.classList.contains('post-menu-btn')) {
        document.querySelectorAll('.post-menu').forEach(menu => menu.style.display = 'none');
    }
});

// Toggle Reply Input Area Visibility Sheet
function toggleReplyForm(button) {
    // Find the hidden container relative to the clicked button block inside the parent container structure
    const postContent = button.closest('.post-content');
    const replyFormContainer = postContent.querySelector('.reply-form-container');
    
    if (replyFormContainer.style.display === 'none') {
        replyFormContainer.style.display = 'block';
        replyFormContainer.querySelector('textarea').focus();
    } else {
        replyFormContainer.style.display = 'none';
    }
}

// Handle Liked Interactions via Fetch Async Requests
function toggleLike(postId, buttonElement) {
    fetch(`/forums/like/${postId}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            const countSpan = buttonElement.querySelector('.like-count');
            countSpan.textContent = data.likes_count;
            
            // Visual feedback toggle
            if (data.action === 'liked') {
                buttonElement.style.background = '#ffe066';
            } else {
                buttonElement.style.background = '#f0f0f0';
            }
        } else {
            alert(data.message);
        }
    })
    .catch(error => console.error('Error tracking interaction data query:', error));
}

// ==========================================================================
// THEMED REPORTING UI ENGINE
// ==========================================================================
// Encapsulate modal logic within the Global EggSheld namespace built in main orchestrator
var EggSheld = EggSheld || {};

(function () {
    const reportModal = document.getElementById('custom-report-modal');
    const modalConfirmBtn = document.getElementById('modal-confirm-btn');
    const modalCancelBtn = document.getElementById('modal-cancel-btn');
    
    let pendingReportPostId = null; // Tracks which post item requested authorization

    // Global hook so reportPost function can activate the window box view structure
    EggSheld.showReportConfirmation = function (postId) {
        pendingReportPostId = postId;
        reportModal.classList.remove('hidden');
    }

    function closeReportModal() {
        reportModal.classList.add('hidden');
        pendingReportPostId = null;
    }

    // Modal Closure Cancellations
    modalCancelBtn.addEventListener('click', closeReportModal);

    // Background Shroud Touches Closure Hook
    reportModal.addEventListener('click', function (e) {
        if (e.target === reportModal) {
            closeReportModal();
        }
    });

    // 🥚 Modal Confirmation Execution Logic
    modalConfirmBtn.addEventListener('click', function () {
        event.preventDefault();
        
        if (!pendingReportPostId) return;

        // Auto-collapse the popup context option menu layout before processing
        document.querySelectorAll('.post-menu').forEach(menu => menu.style.display = 'none');
        
        // Asynchronous backend transmission execution pipeline
        fetch(`/forums/report/${pendingReportPostId}`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            closeReportModal(); // Shut the confirmation gate view on the data packet trace return

            if (data.status === 'success') {
                window.location.reload(); // Quick refresh to clear reported post state
            } else {
                alert('Execution Failed: ' + data.message);
            }
        })
        .catch(error => {
            closeReportModal();
            console.error('Error handling administrative reporting pipeline network trace:', error);
            alert('A server authentication error trace occurred while submitting the operation.');
        });
    });

})();

// ==========================================================================
// INTEGRATED CUSTOM THEMED DELETION UI ENGINE
// ==========================================================================
(function () {
    const deleteModal = document.getElementById('custom-delete-modal');
    const modalConfirmBtn = document.getElementById('delete-modal-confirm-btn');
    const modalCancelBtn = document.getElementById('delete-modal-cancel-btn');
    
    let pendingDeletePostId = null; 

    // Global hook so deletePost function can activate the window box view structure
    EggSheld.showDeleteConfirmation = function (postId) {
        pendingDeletePostId = postId;
        deleteModal.classList.remove('hidden');
    }

    function closeDeleteModal() {
        deleteModal.classList.add('hidden');
        pendingDeletePostId = null;
    }

    // Modal Closure Cancellations
    modalCancelBtn.addEventListener('click', closeDeleteModal);

    // Background Shroud Touches Closure Hook
    deleteModal.addEventListener('click', function (e) {
        if (e.target === deleteModal) {
            closeDeleteModal();
        }
    });

    // Modal Confirmation Execution Logic
    modalConfirmBtn.addEventListener('click', function (event) {
        event.preventDefault();
        
        if (!pendingDeletePostId) return;

        // Auto-collapse options menu dropdown layout before processing
        document.querySelectorAll('.post-menu').forEach(menu => menu.style.display = 'none');
        
        // Asynchronous backend transmission execution pipeline
        fetch(`/forums/delete/${pendingDeletePostId}`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            closeDeleteModal(); 

            if (data.status === 'success') {
                window.location.reload(); // Quick refresh to reflect post removal instantly
            } else {
                alert('Execution Failed: ' + data.message);
            }
        })
        .catch(error => {
            closeDeleteModal();
            console.error('Error handling administrative deletion pipeline network trace:', error);
            alert('A server validation error trace occurred while submitting the operation.');
        });
    });
})();