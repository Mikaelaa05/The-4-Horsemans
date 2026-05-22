<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Login extends BaseController
{
    public function index()
    {
        helper(['form']);
        echo view('login', ['validation' => null]);
    }

    public function submit()
    {
        helper(['form']);
        $validation = \Config\Services::validation();

        $rules = [
            'username_or_email' => 'required',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return view('login', [
                'validation' => $this->validator
            ]);
        }

        $db = \Config\Database::connect();
        $builder = $db->table('users');
        $user = $builder
            ->where('username', $this->request->getPost('username_or_email'))
            ->orWhere('email', $this->request->getPost('username_or_email'))
            ->get()
            ->getRow();

        if ($user && password_verify($this->request->getPost('password'), $user->password_hash)) {
            // Set session
            $session = session();
            $session->set([
                'user_id' => $user->id, // or $user->user_id depending on your schema
                'username' => $user->username,
                'account_type' => $user->account_type,
                'isLoggedIn' => true
            ]);
            return redirect()->to('/')->with('success', 'Logged in successfully!');
        } else {
            return view('login', [
                'validation' => null,
                'error' => 'Invalid username/email or password.'
            ]);
        }
    }
}