<?php

namespace App\Controllers;

use App\Models\UserModel;

class Forgot_Pass extends BaseController
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }

    public function index()
    {
        // Render the form view interface
        return view('forgot_pass');
    }

    /**
     * Process the recovery request parameters safely
     */
    public function changePassword()
    {
        $username = $this->request->getPost('username');
        $email = $this->request->getPost('email');
        $newPass = $this->request->getPost('new_password');
        $confPass = $this->request->getPost('confirm_password');

        // 1. Structural matching verification check
        if (empty($username) || empty($email) || empty($newPass) || empty($confPass)) {
            return redirect()->to('/forgot-password')->with('error', 'Change unsuccessful');
        }

        if ($newPass !== $confPass) {
            return redirect()->to('/forgot-password')->with('error', 'Change unsuccessful');
        }

        // 2. Fetch user matching BOTH criteria configurations simultaneously
        $userModel = new UserModel();
        $user = $userModel->where('username', $username)
            ->where('email', $email)
            ->first();

        // 3. Fallback error trigger if pair does not match active records
        if (!$user || $user['status'] === 'deleted') {
            return redirect()->to('/forgot-password')->with('error', 'Change unsuccessful');
        }

        // 4. Secure the new password and commit update
        $newHashedPassword = password_hash($newPass, PASSWORD_DEFAULT);
        $userModel->update($user['id'], [
            'password_hash' => $newHashedPassword
        ]);

        return redirect()->to('/forgot-password')->with('success', 'Password updated!');
    }
}