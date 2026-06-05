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

        <!-- Main Account Management Wrapper Section -->
        <main class="account-mgmt-container">
            <h1 class="main-title text-center">My Account Management</h1>

            <div class="mgmt-grid-layout">
                
                <!-- Left Column: Primary Data Inputs -->
                <div class="mgmt-column">
                    <!-- Update Username Card -->
                    <div class="mgmt-card">
                        <h2 class="card-heading">Change Username</h2>
                        <form action="/my-account/update-username" method="POST" class="mgmt-form">
                            <div class="input-group">
                                <label for="username">New Username</label>
                                <input type="text" id="username" name="username" value="<?= esc($username) ?>" required autocomplete="off">
                            </div>
                            <button type="submit" class="mgmt-btn confirm-btn">Confirm Username</button>
                        </form>
                    </div>

                    <!-- Update Email Card -->
                    <div class="mgmt-card">
                        <h2 class="card-heading">Change Email Address</h2>
                        <form action="/my-account/update-email" method="POST" class="mgmt-form">
                            <div class="input-group">
                                <label for="email">New Email Address</label>
                                <input type="email" id="email" name="email" value="<?= esc($email) ?>" required autocomplete="off">
                            </div>
                            <button type="submit" class="mgmt-btn confirm-btn">Confirm Email</button>
                        </form>
                    </div>

                    <!-- Update Password Card -->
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

                <!-- Right Column: Curated Character Profile Selection & Critical Settings Actions -->
                <div class="mgmt-column">
                    <!-- Forum Profile Picture Selector Card -->
                    <div class="mgmt-card center-contents">
                        <h2 class="card-heading">Select an EggSheld character!</h2>
                        
                        <form action="/my-account/update-avatar" method="POST" class="mgmt-form width-100">
                            <!-- Hidden tracking element containing the final selected state string value -->
                            <input type="hidden" id="selected-avatar-path" name="selected_avatar" value="<?= esc($avatar) ?>">
                            
                            <!-- Profile Grid Alignment Mapping -->
                            <div class="avatar-selection-grid">
                                
                                <!-- Shelldon Card -->
                                <div class="avatar-option-card <?= ($avatar == '/assets/img/Shelldon EggSheld Color.png') ? 'active-selection' : '' ?>" 
                                     data-filename="/assets/img/Shelldon EggSheld Color.png">
                                    <div class="avatar-img-frame">
                                        <img src="/assets/img/Shelldon EggSheld Color.png" alt="Shelldon">
                                    </div>
                                    <div class="avatar-label-text">Shelldon</div>
                                </div>

                                <!-- Eggsy Card -->
                                <div class="avatar-option-card <?= ($avatar == '/assets/img/Eggsy EggSheld Color.png') ? 'active-selection' : '' ?>" 
                                     data-filename="/assets/img/Eggsy EggSheld Color.png">
                                    <div class="avatar-img-frame">
                                        <img src="/assets/img/Eggsy EggSheld Color.png" alt="Eggsy">
                                    </div>
                                    <div class="avatar-label-text">Eggsy</div>
                                </div>

                                <!-- Eggward Card -->
                                <div class="avatar-option-card <?= ($avatar == '/assets/img/Eggward EggSheld Color.png') ? 'active-selection' : '' ?>" 
                                     data-filename="/assets/img/Eggward EggSheld Color.png">
                                    <div class="avatar-img-frame">
                                        <img src="/assets/img/Eggward EggSheld Color.png" alt="Eggward">
                                    </div>
                                    <div class="avatar-label-text">Eggward</div>
                                </div>

                                <!-- Eggwin Card -->
                                <div class="avatar-option-card <?= ($avatar == '/assets/img/Eggwin EggSheld Color.png') ? 'active-selection' : '' ?>" 
                                     data-filename="/assets/img/Eggwin EggSheld Color.png">
                                    <div class="avatar-img-frame">
                                        <img src="/assets/img/Eggwin EggSheld Color.png" alt="Eggwin">
                                    </div>
                                    <div class="avatar-label-text">Eggwin</div>
                                </div>

                                <!-- Megg Card -->
                                <div class="avatar-option-card <?= ($avatar == '/assets/img/Megg EggSheld Color.png') ? 'active-selection' : '' ?>" 
                                     data-filename="/assets/img/Megg EggSheld Color.png">
                                    <div class="avatar-img-frame">
                                        <img src="/assets/img/Megg EggSheld Color.png" alt="Megg">
                                    </div>
                                    <div class="avatar-label-text">Megg</div>
                                </div>

                                <!-- Eggatha Card -->
                                <div class="avatar-option-card <?= ($avatar == '/assets/img/Eggatha EggSheld New.png') ? 'active-selection' : '' ?>" 
                                     data-filename="/assets/img/Eggatha EggSheld Color.png">
                                    <div class="avatar-img-frame">
                                        <img src="/assets/img/Eggatha EggSheld Color.png" alt="Eggatha">
                                    </div>
                                    <div class="avatar-label-text">Eggatha</div>
                                </div>

                            </div>
                            
                            <button type="submit" class="mgmt-btn confirm-btn margin-top-auto">Confirm Profile Picture</button>
                        </form>
                    </div>

                    <!-- Danger Zone Account Erasure Card -->
                    <div class="mgmt-card danger-zone-card">
                        <h2 class="card-heading text-red">Danger Zone</h2>
                        <p class="danger-notice-text">
                            Deleting your account is permanent. Doing so will completely wipe your user credentials along with <strong>all forum posts</strong> you have submitted.
                        </p>
                        <button type="button" id="trigger-delete-modal-btn" class="mgmt-btn delete-btn">Delete Account</button>
                    </div>
                </div>

            </div>
        </main>

        <!-- Dynamic Modal Window overlay for validation loop verification on accounts removal -->
        <div class="modal-overlay hidden" id="account-deletion-modal">
            <div class="modal-window-box">
                <h3 class="modal-title">Are you absolutely sure?</h3>
                <p class="modal-warning-body">
                    This action cannot be undone. Your profile records will be permanently erased, and all related posts made across the boards will be completely removed.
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