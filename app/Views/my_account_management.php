<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>My Account Management - The 4 Horsemans!</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/my_account_management.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@400;700&display=swap"
            rel="stylesheet">
    </head>

    <body>

        <?= $this->include('components/navbar') ?>

        <main class="account-mgmt-container">
            <h1 class="main-title text-center">My Account Management</h1>

            <div class="mgmt-grid-layout">

                <div class="mgmt-column">
                    <div class="mgmt-card">
                        <h2 class="card-heading">Change Username</h2>
                        <form action="/my-account/update-username" method="POST" class="mgmt-form">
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
                        <form action="/my-account/update-email" method="POST" class="mgmt-form">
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
                        <form action="/my-account/update-password" method="POST" class="mgmt-form">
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
                        <h2 class="card-heading">Forums Profile Picture</h2>
                        <form action="/my-account/update-avatar" method="POST" enctype="multipart/form-data"
                            class="mgmt-form width-100">
                            <div class="avatar-preview-box">
                                <img src="<?= esc($avatar) ?>" alt="Current Profile Avatar" id="avatar-preview-display">
                            </div>
                            <div class="file-upload-wrapper">
                                <label for="avatar-file-input" class="custom-file-btn">Choose Image File</label>
                                <input type="file" id="avatar-file-input" name="avatar" accept="image/*">
                                <div id="file-name-indicator" class="file-indicator-text">No file chosen</div>
                            </div>
                            <button type="submit" class="mgmt-btn confirm-btn margin-top-auto">Confirm Profile
                                Picture</button>
                        </form>
                    </div>

                    <div class="mgmt-card danger-zone-card">
                        <h2 class="card-heading text-red">Danger Zone</h2>
                        <p class="danger-notice-text">
                            Deleting your account is permanent. Doing so will completely wipe your user credentials
                            along with <strong>all forum posts</strong> you have submitted.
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
                    This action cannot be undone. Your profile records will be permanently erased, and all related posts
                    made across the boards will be completely removed.
                </p>
                <form action="/my-account/delete-profile" method="POST" class="modal-action-row">
                    <button type="button" id="close-modal-btn" class="modal-btn cancel-btn">Cancel</button>
                    <button type="submit" class="modal-btn confirm-destruction-btn">Yes, Delete Everything</button>
                </form>
            </div>
        </div>

        <?= $this->include('components/footer') ?>

        <script src="/assets/js/my_account_management.js"></script>
    </body>

</html>