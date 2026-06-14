document.addEventListener('DOMContentLoaded', () => {

    // --- Search Mechanics ---
    const postSearch = document.getElementById('postSearch');
    if(postSearch) {
        postSearch.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase();
            document.querySelectorAll('#postList .post-management-wrapper').forEach(wrapper => {
                const topic = wrapper.getAttribute('data-topic').toLowerCase();
                wrapper.style.display = topic.includes(query) ? 'block' : 'none';
            });
        });
    }

    const accountSearch = document.getElementById('accountSearch');
    if(accountSearch) {
        accountSearch.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase();
            document.querySelectorAll('#accountList .account-admin-card').forEach(card => {
                const username = card.getAttribute('data-username').toLowerCase();
                card.style.display = username.includes(query) ? 'flex' : 'none';
            });
        });
    }

    // --- Modal Architecture Elements Engine ---
    const overlay = document.getElementById('adminModalOverlay');
    const finalConfirmText = document.getElementById('modalFinalConfirmText');

    const btnYes = document.getElementById('modalBtnYes');
    const btnNo = document.getElementById('modalBtnNo');

    let currentActionContext = null;

    function openAdminModal(titleMessage, config = {}, contextPayload) {
        document.getElementById('modalHeaderTitle').textContent = titleMessage.toUpperCase();
        currentActionContext = { config, payload: contextPayload };

        // Force execution bypass straight to the direct confirmation view layout panel
        bypassToConfirmationScreen();
        overlay.classList.remove('hidden');
    }

    function bypassToConfirmationScreen() {
        const username = currentActionContext.payload.username || "Selected Target";
        const actionStr = currentActionContext.payload.action.toUpperCase();
        
        finalConfirmText.innerHTML = `You are about to execute action: <strong style="color:red;">${actionStr}</strong> on target <strong>${username}</strong>.<br>This will instantly synchronize with the database systems.`;
        document.getElementById('modalConfirmScreen').classList.remove('hidden');
    }

    function closeModal() {
        overlay.classList.add('hidden');
        document.getElementById('modalConfirmScreen').classList.add('hidden');
        currentActionContext = null;
    }

    btnNo.addEventListener('click', closeModal);

    btnYes.addEventListener('click', () => {
        if (!currentActionContext) return;

        const payload = currentActionContext.payload;
        const formData = new URLSearchParams();
        formData.append('id', payload.id);
        formData.append('action', payload.action);
        formData.append('reason', 'Administrative decision'); // Fallback system verification string log

        let targetEndpoint = '/admin_panel/executeUserAction';
        if (payload.isPostAction) {
            targetEndpoint = '/admin_panel/executePostAction';
        }

        fetch(targetEndpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData.toString()
        })
        .then(res => {
            if (!res.ok) throw new Error("Network validation handshake error.");
            return res.json();
        })
        .then(data => {
            if (data.status === 'success') {
                closeModal();
                window.location.reload(); 
            } else {
                alert("Execution rejection notification: " + (data.message ? data.message : "Internal error."));
            }
        })
        .catch(err => {
            console.error(err);
            alert("Administrative execution failure pipeline tracking error.");
        });
    });

    // --- Account Management: Single Red Delete Button Click Handler ---
    const accountList = document.getElementById('accountList');
    if (accountList) {
        accountList.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-delete-user');
            if (!btn) return;

            const card = btn.closest('.account-admin-card');
            const id = card.getAttribute('data-id');
            const username = card.getAttribute('data-username');

            openAdminModal("Delete User Account", { showReason: false }, { id, username, action: 'delete' });
        });
    }

    // --- Post Management: Floating Underneath Click Handler ---
    const postList = document.getElementById('postList');
    if (postList) {
        postList.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-detached-mod');
            if (!btn) return;

            const actionsRow = btn.closest('.admin-detached-actions-row');
            const id = actionsRow.getAttribute('data-id');

            if (btn.classList.contains('btn-delete-post')) {
                openAdminModal("Delete Flagged Post", { showReason: false }, { id, username: 'Post #' + id, action: 'delete', isPostAction: true });
            } 
            else if (btn.classList.contains('btn-dismiss-post')) {
                openAdminModal("Dismiss Report Flags", { showReason: false }, { id, username: 'Post #' + id, action: 'dismiss', isPostAction: true });
            }
        });
    }

    // --- Dynamic Live Like Counter Synchronizer Engine ---
    function syncLiveCounters() {
        fetch('/admin_panel/getLiveCounters', {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => {
            if (res.ok) return res.json();
        })
        .then(data => {
            if (data && data.status === 'success' && data.counters) {
                Object.keys(data.counters).forEach(postId => {
                    const wrapper = document.querySelector(`.post-management-wrapper[data-id="${postId}"]`);
                    if (wrapper) {
                        const countSpan = wrapper.querySelector('.like-counter-val');
                        if (countSpan && parseInt(countSpan.textContent) !== data.counters[postId]) {
                            countSpan.textContent = data.counters[postId];
                        }
                    }
                });
            }
        })
        .catch(err => console.error("Dynamic counter sync tracking error:", err));
    }

    setInterval(syncLiveCounters, 5000);
});