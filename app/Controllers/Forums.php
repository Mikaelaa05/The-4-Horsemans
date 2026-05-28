<?php

namespace App\Controllers;

class Forums extends BaseController
{
    public function index()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'You must be logged in to access the forums.');
        }

        $db = \Config\Database::connect();
        $builder = $db->table('forum_posts');
        $builder->select('forum_posts.*, users.username, users.profile_picture, users.id as user_id');
        $builder->join('users', 'users.id = forum_posts.user_id');
        $q = $this->request->getGet('q');
        if ($q) {
            $builder->groupStart()
                ->like('forum_posts.topic', $q)
                ->orLike('forum_posts.message', $q)
                ->groupEnd();
        }
        $builder->orderBy('forum_posts.created_at', 'DESC');
        $posts = $builder->get()->getResult();

        return view('forums', [
            'posts' => $posts,
            'currentUserId' => $session->get('user_id'),
            'currentUsername' => $session->get('username'),
            'currentProfilePic' => $session->get('profile_picture'),
            'searchQuery' => $q // <-- Add this line
        ]);
    }
    public function post()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'You must be logged in to post.');
        }

        $validation = \Config\Services::validation();
        $rules = [
            'topic' => 'required|min_length[3]|max_length[255]',
            'message' => 'required|min_length[1]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/forums')->withInput()->with('validation', $this->validator);
        }

        $db = \Config\Database::connect();
        $db->table('forum_posts')->insert([
            'user_id' => $session->get('user_id'),
            'topic' => $this->request->getPost('topic'),
            'message' => $this->request->getPost('message'),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/forums')->with('success', 'Post added!');
    }
}
