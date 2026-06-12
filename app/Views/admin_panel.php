<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Admin Panel - System Moderation Console</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/admin_panel.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@700&display=swap"
            rel="stylesheet">
    </head>

    <body>
        <?= $this->include('components/navbar') ?>

        <div class="admin-container">

            <div class="admin-split-side post-management-side">
                <h2 class="admin-main-title">POST MANAGEMENT</h2>

                <div class="search-box-skew">
                    <input type="text" id="postSearch" placeholder="Filter posts by topic description...">
                    <span class="search-filter-icon">🔍</span>
                </div>

                <div class="scroll-container-panel" id="postList">
                    <?php if (!empty($reported_posts)): ?>
                        <?php foreach ($reported_posts as $post): ?>
                            <div class="post-management-wrapper" data-id="<?= $post['id'] ?>"
                                data-topic="<?= esc($post['topic']) ?>">

                                <div class="forum-admin-card">

                                    <div class="card-meta-sidebar">
                                        <div class="admin-avatar-box">
                                            <img class="user-avatar-img"
                                                src="<?= (!empty($post['profile_picture'])) ? esc($post['profile_picture']) : '/assets/img/Eggatha EggSheld New No BG.png' ?>"
                                                alt="User Avatar">
                                        </div>
                                        <div class="admin-username-tag"><?= esc($post['username']) ?></div>
                                    </div>

                                    <div class="card-bubble-content">
                                        <div class="bubble-header-row">
                                            <div class="bubble-post-title">
                                                <?= esc($post['topic']) ?>
                                            </div>
                                        </div>
                                        <div class="bubble-post-text-area">
                                            <div class="bubble-post-text">
                                                <?= nl2br(esc($post['message'])) ?>
                                            </div>

                                            <div class="bubble-post-footer">
                                                <div class="post-footer-date">
                                                    <?= date('F j, Y, g:i a', strtotime($post['created_at'])) ?>
                                                </div>
                                                <div class="post-footer-likes">
                                                    👍 <span
                                                        class="like-counter-val"><?= isset($post['likes_count']) ? (int) $post['likes_count'] : 0 ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="admin-detached-actions-row" data-id="<?= $post['id'] ?>">
                                    <button class="btn-detached-mod btn-detached-dismiss btn-dismiss-post">Dismiss</button>
                                    <button class="btn-detached-mod btn-detached-delete btn-delete-post">Delete</button>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-panel-msg">No platform content flag records found matches.</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="admin-split-side account-management-side">
                <h2 class="admin-main-title">USER MODERATION</h2>

                <div class="search-box-skew">
                    <input type="text" id="accountSearch" placeholder="Search accounts by username...">
                    <span class="search-filter-icon">👤</span>
                </div>

                <div class="scroll-container-panel" id="accountList">
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <?php if (isset($currentUserId) && $user['id'] == $currentUserId)
                                continue; ?>

                            <div class="account-admin-card" data-id="<?= $user['id'] ?>"
                                data-username="<?= esc($user['username']) ?>">
                                <div class="account-profile-block">
                                    <div class="admin-avatar-box" style="width: 50px; height: 50px;">
                                        <img class="user-avatar-img"
                                            src="<?= $user['profile_picture'] ? esc($user['profile_picture']) : '/assets/img/Eggatha EggSheld New No BG.png' ?>"
                                            alt="Avatar">
                                    </div>
                                    <div class="admin-username-tag"><?= esc($user['username']) ?></div>
                                </div>

                                <div style="width: 45%;">
                                    <button class="btn-account-delete-single btn-delete-user">Delete Account</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-panel-msg">No community accounts discovered under query constraints.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="modal-overlay hidden" id="adminModalOverlay">
            <div class="comic-modal-box">
                <div class="comic-modal-header" id="modalHeaderTitle">MODERATION PANEL</div>

                <div id="modalFormScreen" class="hidden">
                    <div class="comic-modal-body">
                        <p id="modalPromptText">Specify parameters for execution:</p>
                        <div id="modalInputsContainer" class="hidden">
                            <div class="comic-input-group hidden" id="reasonInputGroup">
                                <label for="actionReason">📋 System Tracking Reason Log:</label>
                                <input type="text" id="actionReason"
                                    placeholder="State rule breach specifications details...">
                            </div>
                        </div>
                    </div>
                    <div class="comic-modal-footer">
                        <button class="btn-modal-action action-cancel" id="modalBtnCancel">CANCEL</button>
                        <button class="btn-modal-action action-ok" id="modalBtnNext">NEXT STEP</button>
                    </div>
                </div>

                <div id="modalConfirmScreen" class="hidden">
                    <div class="comic-modal-body text-center">
                        <p id="modalFinalConfirmText">Are you certain you want to commit this administrative action
                            profile update?</p>
                    </div>
                    <div class="comic-modal-footer" style="justify-content: center; gap: 20px;">
                        <button class="btn-double-confirm double-no" id="modalBtnNo">NO</button>
                        <button class="btn-double-confirm double-yes" id="modalBtnYes">YES</button>
                    </div>
                </div>
            </div>
        </div>

        <?= $this->include('components/footer') ?>
        <script src="/assets/js/admin_panel.js"></script>
    </body>

</html>