<?php
namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;

class Sign_Up extends BaseController
{
    public function index()
    {
        helper(['form']);
        echo view('sign_up', ['validation' => null]);
    }

    public function submit()
    {
        helper(['form']);
        $validation = \Config\Services::validation();

        $rules = [
            'username' => 'required|min_length[3]|max_length[32]|is_unique[users.username]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]'
        ];

        // Custom user-friendly label names to look nice in the error box
        $errors = [
            'username' => [
                'required' => 'The Username field is required.',
                'min_length' => 'The Username must be at least 3 characters long.',
                'max_length' => 'The Username cannot exceed 32 characters.',
                'is_unique' => 'That username is already taken.'
            ],
            'email' => [
                'required' => 'The Email Address field is required.',
                'valid_email' => 'Please provide a valid email address.',
                'is_unique' => 'That email address is already registered.'
            ],
            'password' => [
                'required' => 'The Password field is required.',
                'min_length' => 'The Password must be at least 6 characters long.'
            ],
            'confirm_password' => [
                'required' => 'The Confirm Password field is required.',
                'matches' => 'The password fields do not match.'
            ]
        ];

        // Set the rules and custom errors directly to the system validation service instance
        $validation->setRules($rules, $errors);

        // Run the validation explicitly against the incoming POST data array
        if (!$validation->run($this->request->getPost())) {
            return view('sign_up', [
                'validation' => $validation
            ]);
        }

        $db = \Config\Database::connect();
        $builder = $db->table('users');
        $builder->insert([
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'account_type' => 'user',
            'status' => 'active'
        ]);

        return redirect()->to('/login')->with('success', 'Account created! Please log in.');
    }
}