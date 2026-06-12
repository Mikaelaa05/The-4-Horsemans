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
    
    if (!confirm("Are you sure you want to report this forum post to administration?")) {
        return;
    }

    // Direct asynchronous backend transmission execution
    fetch(`/forums/report/${postId}`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Success! This post has been transferred over to Post Management review.');
            
            // Clean up: Auto-collapse the popup context utility option menu layout
            document.querySelectorAll('.post-menu').forEach(menu => menu.style.display = 'none');
        } else {
            alert('Execution Failed: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error handling administrative reporting pipeline network trace:', error);
        alert('An server authentication error trace occurred while submitting the operation.');
    });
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