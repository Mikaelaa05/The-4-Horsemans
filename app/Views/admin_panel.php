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
            <div class="admin-split-side post-management-side">
                <h1 class="admin-main-title">Post Management</h1>

                <div class="search-box-skew">
                    <input type="text" id="postSearch" placeholder="Search post...">
                    <span class="search-filter-icon">▼</span>
                </div>

                <div class="scroll-container-panel" id="postList">
                    <?php if (!empty($reported_posts)): ?>
                        <?php foreach ($reported_posts as $post): ?>
                            <?php
                            // Clean up and normalize the user/post status string for JavaScript configuration matching
                            $postStatus = !empty($post['status']) ? strtolower(trim($post['status'])) : 'active';
                            ?>
                            <div class="forum-admin-card" data-topic="<?= esc($post['topic']) ?>" data-id="<?= $post['id'] ?>">
                                <div class="card-meta-sidebar">
                                    <div class="admin-avatar-box">
                                        <img src="/assets/images/avatars/<?= (!empty($post['profile_picture']) && file_exists(FCPATH . 'assets/images/avatars/' . $post['profile_picture'])) ? esc($post['profile_picture']) : 'default.png' ?>"
                                            alt="Avatar" class="user-avatar-img">
                                    </div>
                                    <span class="admin-username-tag"><?= esc($post['username']) ?></span>

                                    <div class="admin-card-vertical-actions">
                                        <button class="btn-comic-panel btn-warn-post" data-status="<?= $postStatus ?>">
                                            <?= ($postStatus === 'warned') ? 'Unwarn' : 'Warning' ?>
                                        </button>
                                        <button class="btn-comic-panel btn-delete-post btn-danger-comic">Delete</button>
                                        <button class="btn-comic-panel btn-dismiss-post btn-neutral-comic">Dismiss</button>
                                    </div>
                                </div>

                                <div class="card-bubble-content">
                                    <div class="bubble-header-row">
                                        <h3 class="bubble-post-title"><?= esc($post['topic']) ?></h3>
                                        <span class="bubble-dots-menu">•••</span>
                                    </div>
                                    <p class="bubble-post-text"><?= esc($post['message']) ?></p>
                                    <div class="bubble-footer-row">
                                        <span class="bubble-timestamp">Posted on <?= esc($post['created_at']) ?></span>
                                        <div class="bubble-fake-stats">
                                            <span class="stat-reply-tag">+ Reply</span>
                                            <span class="stat-like-tag">👍 0</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="empty-panel-msg">No reported posts at this time.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="admin-split-side account-management-side">
                <h1 class="admin-main-title">Account Management</h1>

                <div class="search-box-skew">
                    <input type="text" id="accountSearch" placeholder="Search account...">
                </div>

                <div class="scroll-container-panel" id="accountList">
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <?php
                            // Clean up and normalize the account status string safely
                            $userStatus = !empty($user['status']) ? strtolower(trim($user['status'])) : 'active';
                            ?>
                            <div class="account-admin-card" data-username="<?= esc($user['username']) ?>"
                                data-id="<?= $user['id'] ?>">
                                <div class="account-profile-block">
                                    <div class="admin-avatar-box">
                                        <?php
                                        $avatarFile = !empty($user['profile_picture']) ? $user['profile_picture'] : '';
                                        if (empty($avatarFile) && !empty($user['avatar'])) {
                                            $avatarFile = $user['avatar'];
                                        } // adjustment just in case field names vary
                                        ?>
                                        <img src="/assets/images/avatars/<?= (!empty($avatarFile)) ? esc($avatarFile) : 'default.png' ?>"
                                            alt="Avatar" class="user-avatar-img">
                                    </div>
                                    <span class="admin-username-tag"><?= esc($user['username']) ?></span>
                                </div>

                                <div class="account-buttons-grid">
                                    <button class="btn-comic-panel btn-warn-user" data-status="<?= $userStatus ?>">
                                        <?= ($userStatus === 'warned') ? 'Unwarn' : 'Warning' ?>
                                    </button>
                                    <button class="btn-comic-panel btn-suspend-user" data-status="<?= $userStatus ?>">
                                        <?= ($userStatus === 'suspended') ? 'Unsuspend' : 'Suspend' ?>
                                    </button>
                                    <button class="btn-comic-panel btn-ban-user" data-status="<?= $userStatus ?>">
                                        <?= ($userStatus === 'banned') ? 'Unban' : 'Ban' ?>
                                    </button>
                                    <button class="btn-comic-panel btn-delete-user btn-danger-comic">Delete</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="empty-panel-msg">No registered accounts found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div id="adminModalOverlay" class="modal-overlay hidden">
            <div class="comic-modal-box">
                <div class="comic-modal-header" id="modalHeaderTitle">SYSTEM CONFIGURATION ACTION</div>

                <div id="modalFormScreen">
                    <div class="comic-modal-body">
                        <p id="modalPromptText">Specify parameters for execution:</p>

                        <div id="modalInputsContainer" class="hidden">
                            <div id="reasonInputGroup" class="comic-input-group hidden">
                                <label for="actionReason">Reason for Action <span style="color:red">*</span>:</label>
                                <input type="text" id="actionReason"
                                    placeholder="Type structural validation reason here...">
                            </div>
                            <div id="durationInputGroup" class="comic-input-group hidden">
                                <label>Suspension Term (Must specify duration) <span style="color:red">*</span>:</label>
                                <div class="comic-duration-fields">
                                    <input type="number" id="suspendDays" min="0" value="0"> <span>Days</span>
                                    <input type="number" id="suspendHours" min="0" max="23" value="0">
                                    <span>Hours</span>
                                    <input type="number" id="suspendMinutes" min="0" max="59" value="0">
                                    <span>Mins</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="comic-modal-footer">
                        <button id="modalBtnCancel" class="btn-modal-action action-cancel">CANCEL</button>
                        <button id="modalBtnNext" class="btn-modal-action action-ok">PROCEED</button>
                    </div>
                </div>

                <div id="modalConfirmScreen" class="hidden">
                    <div class="comic-modal-body text-center" style="text-align: center;">
                        <h2 style="color: #000; font-family: 'Luckiest Guy'; font-size: 2rem; margin-bottom: 15px;">ARE
                            YOU ABSOLUTELY SURE?</h2>
                        <p id="modalFinalConfirmText">Review execution pipeline parameters carefully before
                            confirmation.</p>
                    </div>
                    <div class="comic-modal-footer" style="justify-content: center; gap: 25px;">
                        <button id="modalBtnNo" class="btn-double-confirm double-no">🔴 NO</button>
                        <button id="modalBtnYes" class="btn-double-confirm double-yes">🟢 YES</button>
                    </div>
                </div>
            </div>
        </div>

        <?= $this->include('components/footer') ?>

        <script src="/assets/js/admin_panel.js"></script>
    </body>

</html>