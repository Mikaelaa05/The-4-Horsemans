document.addEventListener('DOMContentLoaded', () => {

    // --- Search Mechanics ---
    const postSearch = document.getElementById('postSearch');
    postSearch.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase();
        document.querySelectorAll('#postList .forum-card').forEach(card => {
            const topic = card.getAttribute('data-topic').toLowerCase();
            card.style.display = topic.includes(query) ? 'block' : 'none';
        });
    });

    const accountSearch = document.getElementById('accountSearch');
    accountSearch.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase();
        document.querySelectorAll('#accountList .account-card').forEach(card => {
            const username = card.getAttribute('data-username').toLowerCase();
            card.style.display = username.includes(query) ? 'flex' : 'none';
        });
    });

    // --- Modal Configuration Context Engine ---
    const overlay = document.getElementById('adminModalOverlay');
    const promptText = document.getElementById('modalPromptText');
    const inputsContainer = document.getElementById('modalInputsContainer');
    const reasonGroup = document.getElementById('reasonInputGroup');
    const durationGroup = document.getElementById('durationInputGroup');
    const btnOk = document.getElementById('modalBtnOk');
    const btnCancel = document.getElementById('modalBtnCancel');

    const txtReason = document.getElementById('actionReason');
    const numDays = document.getElementById('suspendDays');
    const numHours = document.getElementById('suspendHours');
    const numMinutes = document.getElementById('suspendMinutes');

    let activeCallback = null;

    function openModal(message, config = {}, onConfirm) {
        promptText.textContent = message;
        inputsContainer.classList.add('hidden');
        reasonGroup.classList.add('hidden');
        durationGroup.classList.add('hidden');
        txtReason.value = '';
        numDays.value = 0; numHours.value = 0; numMinutes.value = 0;

        if (config.showReason || config.showDuration) {
            inputsContainer.classList.remove('hidden');
            if (config.showReason) reasonGroup.classList.remove('hidden');
            if (config.showDuration) durationGroup.classList.remove('hidden');
        }

        activeCallback = onConfirm;
        overlay.classList.remove('hidden');
    }

    function closeModal() {
        overlay.classList.add('hidden');
        activeCallback = null;
    }

    btnCancel.addEventListener('click', closeModal);
    btnOk.addEventListener('click', () => {
        if (activeCallback) {
            activeCallback({
                reason: txtReason.value,
                duration: {
                    days: parseInt(numDays.value) || 0,
                    hours: parseInt(numHours.value) || 0,
                    minutes: parseInt(numMinutes.value) || 0
                }
            });
        }
        closeModal();
    });

    // --- Event Action Delegations ---

    // Post Management
    document.getElementById('postList').addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-admin');
        if (!btn) return;

        const card = btn.closest('.forum-card');
        const id = card.getAttribute('data-id');
        const topic = card.getAttribute('data-topic');
        const status = btn.getAttribute('data-status');

        if (btn.classList.contains('btn-warn-post')) {
            const isWarned = (status === 'warned');
            const msg = isWarned ? `Are you sure you want to unwarn the post "${topic}"?` : `Are you sure you want to warn the post "${topic}"?`;
            
            openModal(msg, {}, () => {
                const nextStatus = isWarned ? 'reported' : 'warned';
                btn.setAttribute('data-status', nextStatus);
                btn.textContent = isWarned ? 'Warning' : 'Unwarn';
                console.log(`DB Update: forum_posts SET status = '${nextStatus}' WHERE id = ${id}`);
            });
        } 
        else if (btn.classList.contains('btn-delete-post')) {
            openModal(`Are you sure you want to delete the post "${topic}"?`, {}, () => {
                card.remove();
                console.log(`DB Update: forum_posts SET status = 'deleted' WHERE id = ${id}`);
            });
        } 
        else if (btn.classList.contains('btn-dismiss-post')) {
            openModal(`Are you sure you want to dismiss reports for "${topic}"?`, {}, () => {
                card.remove();
                console.log(`DB Update: forum_posts SET status = 'active' WHERE id = ${id}`);
            });
        }
    });

    // Account Management
    document.getElementById('accountList').addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-admin');
        if (!btn) return;

        const card = btn.closest('.account-card');
        const id = card.getAttribute('data-id');
        const username = card.getAttribute('data-username');
        const status = btn.getAttribute('data-status');

        if (btn.classList.contains('btn-warn-user')) {
            const isWarned = (status === 'warned');
            if (isWarned) {
                openModal(`Are you sure you want to unwarn player ${username}?`, {}, () => {
                    btn.setAttribute('data-status', 'active');
                    btn.textContent = 'Warning';
                });
            } else {
                openModal(`Are you sure you want to issue a warning to ${username}?`, { showReason: true }, (data) => {
                    btn.setAttribute('data-status', 'warned');
                    btn.textContent = 'Unwarn';
                    console.log(`Log Action: insert into admin_actions info for user ${id}, reason: ${data.reason}`);
                });
            }
        } 
        else if (btn.classList.contains('btn-suspend-user')) {
            const isSuspended = (status === 'suspended');
            if (isSuspended) {
                openModal(`Are you sure you want to unsuspend player ${username}?`, {}, () => {
                    btn.setAttribute('data-status', 'active');
                    btn.textContent = 'Suspend';
                });
            } else {
                openModal(`Suspend Account Management: ${username}`, { showReason: true, showDuration: true }, (data) => {
                    btn.setAttribute('data-status', 'suspended');
                    btn.textContent = 'Unsuspend';
                });
            }
        } 
        else if (btn.classList.contains('btn-ban-user')) {
            const isBanned = (status === 'banned');
            if (isBanned) {
                openModal(`Are you sure you want to unban player ${username}?`, {}, () => {
                    btn.setAttribute('data-status', 'active');
                    btn.textContent = 'Ban';
                });
            } else {
                openModal(`Permanently Ban Account: ${username}?`, { showReason: true }, (data) => {
                    btn.setAttribute('data-status', 'banned');
                    btn.textContent = 'Unban';
                });
            }
        } 
        else if (btn.classList.contains('btn-delete-user')) {
            openModal(`Are you sure you want to permanently delete the account belonging to ${username}?`, {}, () => {
                card.remove();
                console.log(`DB Update: users SET status = 'deleted' WHERE id = ${id}`);
            });
        }
    });
});