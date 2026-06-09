<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Admin Panel - The 4 Horsemans!</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/admin_panel.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@700&display=swap"
            rel="stylesheet">
    </head>

    <body>

        <?= $this->include('components/navbar') ?>

        <div class="admin-container">
            <div class="admin-section post-management">
                <h2 class="section-title">Post Management</h2>
                <div class="search-wrapper">
                    <input type="text" id="postSearch" placeholder="Search post topic...">
                    <span class="search-icon">🔍</span>
                </div>

                <div class="scrollable-list" id="postList">
                    <?php if (!empty($reported_posts)): ?>
                        <?php foreach ($reported_posts as $post): ?>
                            <div class="forum-card" data-topic="<?= esc($post['topic']) ?>" data-id="<?= $post['id'] ?>">
                                <div class="forum-card-header">
                                    <span class="user-badge"><?= esc($post['username']) ?></span>
                                    <span class="post-date">Posted on <?= esc($post['created_at']) ?></span>
                                </div>
                                <div class="forum-card-body">
                                    <h3 class="post-topic"><?= esc($post['topic']) ?></h3>
                                    <p class="post-text"><?= esc($post['message']) ?></p>
                                </div>
                                <div class="admin-actions-row">
                                    <button class="btn-admin btn-warn-post" data-status="<?= esc($post['status']) ?>">
                                        <?= ($post['status'] === 'warned') ? 'Unwarn' : 'Warning' ?>
                                    </button>
                                    <button class="btn-admin btn-delete-post">Delete</button>
                                    <button class="btn-admin btn-dismiss-post">Dismiss</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="empty-msg">No reported posts at this time.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="admin-section account-management">
                <h2 class="section-title">Account Management</h2>
                <div class="search-wrapper">
                    <input type="text" id="accountSearch" placeholder="Search account...">
                    <span class="search-icon">🔍</span>
                </div>

                <div class="scrollable-list" id="accountList">
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <div class="account-card" data-username="<?= esc($user['username']) ?>"
                                data-id="<?= $user['id'] ?>">
                                <div class="account-info">
                                    <div class="avatar-placeholder">❓</div>
                                    <span class="account-name"><?= esc($user['username']) ?></span>
                                </div>
                                <div class="account-actions">
                                    <button class="btn-admin btn-warn-user" data-status="<?= esc($user['status']) ?>">
                                        <?= ($user['status'] === 'warned') ? 'Unwarn' : 'Warning' ?>
                                    </button>
                                    <button class="btn-admin btn-suspend-user" data-status="<?= esc($user['status']) ?>">
                                        <?= ($user['status'] === 'suspended') ? 'Unsuspend' : 'Suspend' ?>
                                    </button>
                                    <button class="btn-admin btn-ban-user" data-status="<?= esc($user['status']) ?>">
                                        <?= ($user['status'] === 'banned') ? 'Unban' : 'Ban' ?>
                                    </button>
                                    <button class="btn-admin btn-delete-user">Delete</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="empty-msg">No registered accounts found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div id="adminModalOverlay" class="modal-overlay hidden">
            <div class="modal-box">
                <div class="modal-header">localhost:8080 says</div>
                <div class="modal-body">
                    <p id="modalPromptText">Are you sure?</p>

                    <div id="modalInputsContainer" class="hidden">
                        <div id="reasonInputGroup" class="input-group hidden">
                            <label for="actionReason">Reason:</label>
                            <input type="text" id="actionReason" placeholder="Type reason here...">
                        </div>
                        <div id="durationInputGroup" class="input-group hidden">
                            <label>Duration:</label>
                            <div class="duration-fields">
                                <input type="number" id="suspendDays" min="0" value="0"> <span>Days</span>
                                <input type="number" id="suspendHours" min="0" max="23" value="0"> <span>Hours</span>
                                <input type="number" id="suspendMinutes" min="0" max="59" value="0"> <span>Min</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="modalBtnOk" class="modal-btn btn-ok">OK</button>
                    <button id="modalBtnCancel" class="modal-btn btn-cancel">Cancel</button>
                </div>
            </div>
        </div>

        <?= $this->include('components/footer') ?>

        <script src="/assets/js/admin_panel.js"></script>
    </body>

</html>