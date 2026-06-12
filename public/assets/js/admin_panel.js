document.addEventListener('DOMContentLoaded', () => {

    // --- Search Mechanics ---
    const postSearch = document.getElementById('postSearch');
    if(postSearch) {
        postSearch.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase();
            document.querySelectorAll('#postList .forum-admin-card').forEach(card => {
                const topic = card.getAttribute('data-topic').toLowerCase();
                card.style.display = topic.includes(query) ? 'flex' : 'none';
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
    const promptText = document.getElementById('modalPromptText');
    const inputsContainer = document.getElementById('modalInputsContainer');
    const reasonGroup = document.getElementById('reasonInputGroup');
    const durationGroup = document.getElementById('durationInputGroup');
    
    const formScreen = document.getElementById('modalFormScreen');
    const confirmScreen = document.getElementById('modalConfirmScreen');
    const finalConfirmText = document.getElementById('modalFinalConfirmText');

    const btnNext = document.getElementById('modalBtnNext');
    const btnCancel = document.getElementById('modalBtnCancel');
    const btnYes = document.getElementById('modalBtnYes');
    const btnNo = document.getElementById('modalBtnNo');

    const txtReason = document.getElementById('actionReason');
    const numDays = document.getElementById('suspendDays');
    const numHours = document.getElementById('suspendHours');
    const numMinutes = document.getElementById('suspendMinutes');

    let currentActionContext = null;

    /**
     * Standard Open Modal Routing configuration setup
     */
    function openAdminModal(titleMessage, config = {}, contextPayload) {
        document.getElementById('modalHeaderTitle').textContent = titleMessage.toUpperCase();
        promptText.textContent = config.promptMsg || "Specify parameters for execution:";
        
        // Dynamic fields layout configuration reset
        inputsContainer.classList.add('hidden');
        reasonGroup.classList.add('hidden');
        durationGroup.classList.add('hidden');
        
        txtReason.value = '';
        numDays.value = 0; numHours.value = 0; numMinutes.value = 0;

        currentActionContext = { config, payload: contextPayload };

        if (config.showReason || config.showDuration) {
            inputsContainer.classList.remove('hidden');
            if (config.showReason) reasonGroup.classList.remove('hidden');
            if (config.showDuration) durationGroup.classList.remove('hidden');
            
            formScreen.classList.remove('hidden');
            confirmScreen.classList.add('hidden');
        } else {
            bypassToConfirmationScreen();
        }

        overlay.classList.remove('hidden');
    }

    function bypassToConfirmationScreen() {
        formScreen.classList.add('hidden');
        confirmScreen.classList.remove('hidden');
        
        const username = currentActionContext.payload.username || "Selected Target";
        const actionStr = currentActionContext.payload.action.toUpperCase();
        
        finalConfirmText.innerHTML = `You are about to execute action: <strong style="color:red;">${actionStr}</strong> on account <strong>${username}</strong>.<br>This will instantly synchronize with the core database systems.`;
    }

    function closeModal() {
        overlay.classList.add('hidden');
        formScreen.classList.add('hidden');
        confirmScreen.classList.add('hidden');
        currentActionContext = null;
    }

    btnNext.addEventListener('click', () => {
        if (!currentActionContext) return;
        const config = currentActionContext.config;

        if (config.showReason && !txtReason.value.trim()) {
            alert("Error: Reason input field is mandatory to trace admin accountability records.");
            txtReason.focus();
            return;
        }

        if (config.showDuration) {
            const d = parseInt(numDays.value) || 0;
            const h = parseInt(numHours.value) || 0;
            const m = parseInt(numMinutes.value) || 0;
            if (d === 0 && h === 0 && m === 0) {
                alert("Error: You must input a valid expiration timeframe window layout context (Days/Hours/Mins).");
                return;
            }
        }

        bypassToConfirmationScreen();
    });

    btnCancel.addEventListener('click', closeModal);
    btnNo.addEventListener('click', closeModal);

    // Final Core Dispatch Execution Processing Matrix
    btnYes.addEventListener('click', () => {
        if (!currentActionContext) return;

        const context = currentActionContext;
        const payload = context.payload;

        const formData = new URLSearchParams();
        formData.append('id', payload.id);
        formData.append('action', payload.action);
        formData.append('reason', txtReason.value.trim());
        formData.append('days', numDays.value);
        formData.append('hours', numHours.value);
        formData.append('minutes', numMinutes.value);

        fetch('/admin_panel/executeUserAction', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData.toString()
        })
        .then(res => {
            if (!res.ok) throw new Error("Network validation processing handshake failure event.");
            return res.json();
        })
        .then(data => {
            if (data.status === 'success') {
                closeModal();
                window.location.reload(); 
            } else {
                alert("Execution rejection notification: " + (data.messages ? JSON.stringify(data.messages) : "Internal system validation warning."));
            }
        })
        .catch(err => {
            console.error(err);
            alert("Administrative execution failure pipeline tracking error event mapping.");
        });
    });

    // --- Account Management Delegation Listener ---
    const accountList = document.getElementById('accountList');
    if (accountList) {
        accountList.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-comic-panel');
            if (!btn) return;

            const card = btn.closest('.account-admin-card');
            const id = card.getAttribute('data-id');
            const username = card.getAttribute('data-username');
            
            // Normalize status values gracefully to lowercase, fallback to 'active'
            const status = (btn.getAttribute('data-status') || 'active').trim().toLowerCase();

            if (btn.classList.contains('btn-warn-user')) {
                if (status === 'warned') {
                    openAdminModal("Cancel Warning", { showReason: false }, { id, username, action: 'unwarn', triggeredButton: btn });
                } else {
                    openAdminModal("Issue Warning", { showReason: true }, { id, username, action: 'warn', triggeredButton: btn });
                }
            } 
            else if (btn.classList.contains('btn-suspend-user')) {
                if (status === 'suspended') {
                    openAdminModal("Revoke Suspension", { showReason: false, showDuration: false }, { id, username, action: 'unsuspend', triggeredButton: btn });
                } else {
                    openAdminModal("Suspend Account", { showReason: true, showDuration: true }, { id, username, action: 'suspend', triggeredButton: btn });
                }
            } 
            else if (btn.classList.contains('btn-ban-user')) {
                if (status === 'banned') {
                    openAdminModal("Revoke Permanent Ban", { showReason: false }, { id, username, action: 'unban', triggeredButton: btn });
                } else {
                    openAdminModal("Permanent Account Ban", { showReason: true, showDuration: false }, { id, username, action: 'ban', triggeredButton: btn });
                }
            } 
            else if (btn.classList.contains('btn-delete-user')) {
                openAdminModal("Purge User Account", { showReason: false, showDuration: false }, { id, username, action: 'delete', triggeredButton: btn });
            }
        });
    }

    // --- FIX: Post Management Delegation Listener Added Here ---
    const postList = document.getElementById('postList');
    if (postList) {
        postList.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-comic-panel');
            if (!btn) return;

            const card = btn.closest('.forum-admin-card');
            const id = card.getAttribute('data-id');
            const username = card.querySelector('.admin-username-tag').textContent.trim();
            const status = (btn.getAttribute('data-status') || 'active').trim().toLowerCase();

            if (btn.classList.contains('btn-warn-post')) {
                if (status === 'warned') {
                    openAdminModal("Cancel Warning", { showReason: false }, { id, username, action: 'unwarn', triggeredButton: btn });
                } else {
                    openAdminModal("Issue Warning", { showReason: true }, { id, username, action: 'warn', triggeredButton: btn });
                }
            } 
            else if (btn.classList.contains('btn-delete-post')) {
                openAdminModal("Purge User Account", { showReason: false, showDuration: false }, { id, username, action: 'delete', triggeredButton: btn });
            }
            else if (btn.classList.contains('btn-dismiss-post')) {
                // Handle local post dismiss if needed, or link to status sync pipeline
                if(confirm("Dismiss report for this post?")) {
                    card.remove();
                }
            }
        });
    }
});