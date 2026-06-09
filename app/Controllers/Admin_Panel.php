<?php

namespace App\Controllers;

use App\Models\PostModel;
use App\Models\UserModel;

class Admin_Panel extends BaseController
{
    public function index()
    {
        $postModel = new PostModel();
        $userModel = new UserModel();

        // Fetches posts flagged as reported or warned with user names attached
        $data['reported_posts'] = $postModel->getReportedPosts();

        // Fetches all users from your 'users' table
        $data['users'] = $userModel->findAll();

        return view('admin_panel', $data);
    }
}