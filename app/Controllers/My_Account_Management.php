<?php

namespace App\Controllers;

use App\Models\UserModel;

class My_Account_Management extends BaseController
{
    protected $session;
    protected $userId;

    public function __construct()
    {
        $this->session = session();
    }

    /**
     * Route Gate: Enforces authentication and reroutes guests to the Home page
     */
    private function enforceAuthentication()
    {
        // Check if the user's logged-in session context flag is active
        if (!$this->session->get('isLoggedIn')) {
            // Cut execution and reroute unauthenticated visitors to the Home page immediately
            response()->redirect(base_url('/'))->send();
            exit();
        }

        // Safely extract the verified session user ID
        $this->userId = $this->session->get('user_id');
    }

    public function index()
    {
        // Intercept unauthenticated visitors
        $this->enforceAuthentication();

        // Re-query the database so the management panel always reflects real-time accuracy
        $userModel = new UserModel();
        $user = $userModel->find($this->userId);

        if (!$user) {
            $this->session->destroy();
            return redirect()->to('/')->with('error', 'User account record no longer exists.');
        }

        $userData = [
            'username' => $user['username'] ?? $this->session->get('username') ?? 'user1',
            'email' => $user['email'] ?? $this->session->get('email') ?? 'user1@example.com',
            'avatar' => $user['profile_picture'] ?? $this->session->get('avatar') ?? '/assets/img/Shelldon EggSheld Color.png'
        ];

        return view('my_account_management', $userData);
    }

    // 1. UPDATE USERNAME
    public function updateUsername()
    {
        $this->enforceAuthentication();
        $newUsername = $this->request->getPost('username');

        if (!empty($newUsername)) {
            $userModel = new UserModel();
            $userModel->update($this->userId, ['username' => $newUsername]);

            // Sync down context state changes live across application session spaces
            $this->session->set('username', $newUsername);
            return redirect()->to('/my-account')->with('success', 'Username updated successfully!');
        }

        return redirect()->to('/my-account')->with('error', 'Username cannot be blank.');
    }

    // 2. UPDATE EMAIL
    public function updateEmail()
    {
        $this->enforceAuthentication();
        $newEmail = $this->request->getPost('email');

        if (!empty($newEmail) && filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $userModel = new UserModel();
            $userModel->update($this->userId, ['email' => $newEmail]);

            $this->session->set('email', $newEmail);
            return redirect()->to('/my-account')->with('success', 'Email updated successfully!');
        }

        return redirect()->to('/my-account')->with('error', 'Please submit a valid email address.');
    }

    // 3. UPDATE PASSWORD
    public function updatePassword()
    {
        $this->enforceAuthentication();
        $currentPassword = $this->request->getPost('current_password');
        $newPassword = $this->request->getPost('new_password');

        if (empty($currentPassword) || empty($newPassword)) {
            return redirect()->to('/my-account')->with('error', 'All password fields are required.');
        }

        $userModel = new UserModel();
        $user = $userModel->find($this->userId);

        // NOTE: Your seeder utility handles encryption natively inside PostgreSQL via `crypt()`
        // password_verify natively processes standard Blowfish hashes built by crypt()
        if ($user && password_verify($currentPassword, $user['password_hash'])) {
            $newHashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $userModel->update($this->userId, ['password_hash' => $newHashedPassword]);

            return redirect()->to('/my-account')->with('success', 'Password updated successfully!');
        }

        return redirect()->to('/my-account')->with('error', 'Current password was incorrect.');
    }

    // 4. UPDATE AVATAR SELECTION
    public function updateAvatar()
    {
        $this->enforceAuthentication();
        $selectedAvatar = $this->request->getPost('selected_avatar');

        $allowedAvatars = [
            '/assets/img/Shelldon EggSheld Color.png',
            '/assets/img/Eggsy EggSheld Color.png',
            '/assets/img/Eggward EggSheld Color.png',
            '/assets/img/Eggwin EggSheld Color.png',
            '/assets/img/Megg EggSheld Color.png',
            '/assets/img/Eggatha EggSheld Color.png'
        ];

        if (in_array($selectedAvatar, $allowedAvatars)) {
            $userModel = new UserModel();

            // Map directly into the structural 'profile_picture' slot matching your .sql
            $userModel->update($this->userId, ['profile_picture' => $selectedAvatar]);

            $this->session->set('avatar', $selectedAvatar);
            return redirect()->to('/my-account')->with('success', 'Profile picture updated!');
        }

        return redirect()->to('/my-account')->with('error', 'Invalid profile option selection.');
    }

    // 5. DELETE ACCOUNT
    public function deleteAccount()
    {
        $this->enforceAuthentication();
        $userModel = new UserModel();

        /* REDDIT-STYLE DELETION (Soft Scrub):
           We leave the record in place to preserve foreign key chains (posts, replies), 
           but scrub everything identifiable and map the neutral blank avatar asset path.
        */
        $userModel->update($this->userId, [
            'username' => 'deleted-user',
            // Appending time and ID prevents any accidental email clash while freeing their old email address
            'email' => 'deleted_' . time() . '_' . $this->userId . '@deleted.com',
            'password_hash' => 'DELETED_' . bin2hex(random_bytes(16)),
            'profile_picture' => '/assets/img/blank-avatar.png',
            'status' => 'deleted'
        ]);

        // Wipe session context completely
        $this->session->destroy();

        return redirect()->to('/')->with('success', 'Your account has been deleted. Your forum posts have been anonymized.');
    }
}