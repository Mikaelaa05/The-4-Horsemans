<?php
// app/Controllers/Logout.php

namespace App\Controllers;

class Logout extends BaseController
{
    public function index()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Logged out successfully!');
    }
}