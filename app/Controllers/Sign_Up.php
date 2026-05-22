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

        if (!$this->validate($rules)) {
            return view('sign_up', [
                'validation' => $this->validator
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