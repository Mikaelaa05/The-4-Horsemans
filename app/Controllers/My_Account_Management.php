<?php

namespace App\Controllers;

class My_Account_Management extends BaseController
{
    public function index()
    {
        // Fetch current logged-in data from session (with fallbacks if dummy testing)
        $session = session();

        $userData = [
            'username' => $session->get('username') ?? 'ShelldonFan99',
            'email' => $session->get('email') ?? 'shelldon.survivor@eggsheld.com',
            'avatar' => $session->get('avatar') ?? '/assets/img/Shelldon EggSheld Color No BG.png'
        ];

        return view('my_account_management', $userData);
    }

    // Placeholder actions for handling requests via JS Fetch or standard Form POSTs
    public function updateUsername()
    { /* Logic to update username */
    }
    public function updateEmail()
    { /* Logic to update email */
    }
    public function updatePassword()
    { /* Logic to update password hashing */
    }
    public function updateAvatar()
    { /* Logic to process file uploads */
    }
    public function deleteAccount()
    { /* Logic to drop account row + cascading drop on user's forum posts */
    }
}