<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <link rel="icon" type="image/png" href="/assets/img/eggsheld_logo.png">
        <title>My Account Management - EggSheld</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/my_account_management.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@400;700&display=swap"
            rel="stylesheet">
    </head>

    <body>

        <?= $this->include('components/navbar') ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="flash-alert flash-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="flash-alert flash-error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <main class="account-mgmt-container">

            <div class="mgmt-grid-layout">

                <div class="mgmt-column">
                    <div class="mgmt-card">
                        <h2 class="card-heading">Change Username</h2>
                        <form action="/my-account/update-username" method="POST" class="mgmt-form confirm-required-form"
                            data-message="Are you sure you want to change your username?" data-no-auto-load>
                            <div class="input-group">
                                <label for="username">New Username</label>
                                <input type="text" id="username" name="username" value="<?= esc($username) ?>" required
                                    autocomplete="off">
                            </div>
                            <button type="submit" class="mgmt-btn confirm-btn">Confirm Username</button>
                        </form>
                    </div>

                    <div class="mgmt-card">
                        <h2 class="card-heading">Change Email Address</h2>
                        <form action="/my-account/update-email" method="POST" class="mgmt-form confirm-required-form"
                            data-message="Are you sure you want to change your email address?" data-no-auto-load>
                            <div class="input-group">
                                <label for="email">New Email Address</label>
                                <input type="email" id="email" name="email" value="<?= esc($email) ?>" required
                                    autocomplete="off">
                            </div>
                            <button type="submit" class="mgmt-btn confirm-btn">Confirm Email</button>
                        </form>
                    </div>

                    <div class="mgmt-card">
                        <h2 class="card-heading">Change Password</h2>
                        <form action="/my-account/update-password" method="POST" class="mgmt-form confirm-required-form"
                            data-message="Are you sure you want to update your password?" data-no-auto-load>
                            <div class="input-group">
                                <label for="current_password">Current Password</label>
                                <input type="password" id="current_password" name="current_password" required>
                            </div>
                            <div class="input-group">
                                <label for="new_password">New Password</label>
                                <input type="password" id="new_password" name="new_password" required>
                            </div>
                            <button type="submit" class="mgmt-btn confirm-btn">Confirm Password</button>
                        </form>
                    </div>
                </div>

                <div class="mgmt-column">
                    <div class="mgmt-card center-contents">
                        <h2 class="card-heading">Change Profile Picture</h2>

                        <form id="avatar-settings-form" action="/my-account/update-avatar" method="POST"
                            class="mgmt-form width-100" data-no-auto-load>
                            <input type="hidden" id="selected-avatar-path" name="selected_avatar"
                                value="<?= esc($avatar) ?>">

                            <div class="avatar-selection-grid">

                                <div class="avatar-option-card <?= ($avatar == '/assets/img/Shelldon EggSheld Color.png' || empty($avatar) || $avatar === '/assets/img/blank-avatar.png') ? 'active-selection' : '' ?>"
                                    data-filename="/assets/img/Shelldon EggSheld Color.png">
                                    <div class="avatar-img-frame">
                                        <img src="/assets/img/Shelldon EggSheld Color.png" alt="Shelldon">
                                    </div>
                                    <div class="avatar-label-text">Shelldon</div>
                                </div>

                                <div class="avatar-option-card <?= ($avatar == '/assets/img/Eggsy EggSheld Color.png') ? 'active-selection' : '' ?>"
                                    data-filename="/assets/img/Eggsy EggSheld Color.png">
                                    <div class="avatar-img-frame">
                                        <img src="/assets/img/Eggsy EggSheld Color.png" alt="Eggsy">
                                    </div>
                                    <div class="avatar-label-text">Eggsy</div>
                                </div>

                                <div class="avatar-option-card <?= ($avatar == '/assets/img/Eggward EggSheld Color.png') ? 'active-selection' : '' ?>"
                                    data-filename="/assets/img/Eggward EggSheld Color.png">
                                    <div class="avatar-img-frame">
                                        <img src="/assets/img/Eggward EggSheld Color.png" alt="Eggward">
                                    </div>
                                    <div class="avatar-label-text">Eggward</div>
                                </div>

                                <div class="avatar-option-card <?= ($avatar == '/assets/img/Eggwin EggSheld Color.png') ? 'active-selection' : '' ?>"
                                    data-filename="/assets/img/Eggwin EggSheld Color.png">
                                    <div class="avatar-img-frame">
                                        <img src="/assets/img/Eggwin EggSheld Color.png" alt="Eggwin">
                                    </div>
                                    <div class="avatar-label-text">Eggwin</div>
                                </div>

                                <div class="avatar-option-card <?= ($avatar == '/assets/img/Megg EggSheld Color.png') ? 'active-selection' : '' ?>"
                                    data-filename="/assets/img/Megg EggSheld Color.png">
                                    <div class="avatar-img-frame">
                                        <img src="/assets/img/Megg EggSheld Color.png" alt="Megg">
                                    </div>
                                    <div class="avatar-label-text">Megg</div>
                                </div>

                                <div class="avatar-option-card <?= ($avatar == '/assets/img/Eggatha EggSheld Color.png') ? 'active-selection' : '' ?>"
                                    data-filename="/assets/img/Eggatha EggSheld Color.png">
                                    <div class="avatar-img-frame">
                                        <img src="/assets/img/Eggatha EggSheld Color.png" alt="Eggatha">
                                    </div>
                                    <div class="avatar-label-text">Eggatha</div>
                                </div>

                            </div>

                            <button type="submit" class="mgmt-btn confirm-btn margin-top-auto">Confirm Profile
                                Picture</button>
                        </form>
                    </div>

                    <div class="mgmt-card danger-zone-card">
                        <h2 class="card-heading text-red">Danger Zone</h2>
                        <p class="danger-notice-text">
                            Deleting your account is permanent. Doing so will completely wipe your personal credentials,
                            but your <strong>forum posts will remain</strong> under the name "deleted-user".
                        </p>
                        <button type="button" id="trigger-delete-modal-btn" class="mgmt-btn delete-btn">Delete
                            Account</button>
                    </div>
                </div>

            </div>
        </main>

        <div class="modal-overlay hidden" id="account-deletion-modal">
            <div class="modal-window-box">
                <h3 class="modal-title">Are you absolutely sure?</h3>
                <p class="modal-warning-body">
                    This action cannot be undone. Your profile credentials will be permanently erased.
                    Your posts and replies will remain on the boards but will be anonymized under "deleted-user".
                </p>
                <form action="/my-account/delete-account" method="POST" class="modal-action-row" data-no-auto-load
                    id="deletion-form">
                    <button type="button" id="close-modal-btn" class="modal-btn cancel-btn">Cancel</button>
                    <button type="submit" class="modal-btn confirm-destruction-btn">Yes, Delete My Account</button>
                </form>
            </div>
        </div>

        <div id="custom-confirm-modal" class="custom-modal-overlay style-reset-hidden" style="display: none;">
            <div class="custom-modal-box">
                <h3 id="custom-modal-title-text" class="custom-modal-heading">CHANGE PROFILE PICTURE?</h3>
                <p id="custom-modal-body-msg" class="custom-modal-body">Are you sure you want to update your current
                    avatar selection?</p>
                <div class="custom-modal-actions">
                    <button id="modal-confirm-btn" class="custom-modal-btn confirm">OK</button>
                    <button id="modal-cancel-btn" class="custom-modal-btn cancel">CANCEL</button>
                </div>
            </div>
        </div>

        <?= $this->include('components/footer') ?>

        <script src="/assets/js/my_account_management.js"></script>
    </body>

</html>