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

function reportPost(postId) {
    event.preventDefault();
    alert('Report functionality coming soon! Post ID: ' + postId);
}

// Hide menus when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.classList.contains('post-menu-btn')) {
        document.querySelectorAll('.post-menu').forEach(menu => menu.style.display = 'none');
    }
});