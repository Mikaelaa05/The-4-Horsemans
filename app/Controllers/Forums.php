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

        // Select posts and aggregate total likes from the forum_likes table
        $builder->select('forum_posts.*, users.username, users.profile_picture, users.id as user_id, COUNT(forum_likes.id) as likes_count');
        $builder->join('users', 'users.id = forum_posts.user_id');
        $builder->join('forum_likes', 'forum_likes.post_id = forum_posts.id', 'left');

        $q = $this->request->getGet('q');
        if ($q) {
            $builder->groupStart()
                ->like('forum_posts.topic', $q)
                ->orLike('forum_posts.message', $q)
                ->groupEnd();
        }

        $builder->groupBy('forum_posts.id, users.id');
        $builder->orderBy('forum_posts.created_at', 'DESC');
        $posts = $builder->get()->getResult();

        return view('forums', [
            'posts' => $posts,
            'currentUserId' => $session->get('user_id'),
            'currentUsername' => $session->get('username'),
            'currentProfilePic' => $session->get('profile_picture'),
            'searchQuery' => $q
        ]);
    }

    public function post()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'You must be logged in to post.');
        }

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
            'created_at' => date('Y-m-d H:i:s'),
            'status' => 'active'
        ]);
        return redirect()->to('/forums')->with('success', 'Post added!');
    }

    public function reply()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'You must be logged in to reply.');
        }

        $rules = [
            'message' => 'required|min_length[1]',
            'parent_topic' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/forums')->with('error', 'Reply message cannot be empty.');
        }

        // Prepend "Re:: " to the original topic string
        $originalTopic = $this->request->getPost('parent_topic');
        $replyTopic = str_starts_with($originalTopic, 'Re:: ') ? $originalTopic : 'Re:: ' . $originalTopic;

        $db = \Config\Database::connect();
        $db->table('forum_posts')->insert([
            'user_id' => $session->get('user_id'),
            'topic' => $replyTopic,
            'message' => $this->request->getPost('message'),
            'created_at' => date('Y-m-d H:i:s'),
            'status' => 'active'
        ]);
        return redirect()->to('/forums')->with('success', 'Reply posted successfully!');
    }

    public function like($postId)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Login required']);
        }

        $db = \Config\Database::connect();
        $userId = $session->get('user_id');

        // Check if the user already liked this post
        $likeCheck = $db->table('forum_likes')
            ->where(['user_id' => $userId, 'post_id' => $postId])
            ->get()
            ->getRow();

        if ($likeCheck) {
            // Unlike if already present
            $db->table('forum_likes')->where(['user_id' => $userId, 'post_id' => $postId])->delete();
            $action = 'unliked';
        } else {
            // Add new entry if not liked yet
            $db->table('forum_likes')->insert([
                'user_id' => $userId,
                'post_id' => $postId
            ]);
            $action = 'liked';
        }

        // Get the updated count
        $count = $db->table('forum_likes')->where('post_id', $postId)->countAllResults();
        return $this->response->setJSON(['status' => 'success', 'action' => $action, 'likes_count' => $count]);
    }

    /**
     * 🔥 INTEGRATED ACTION METHOD TO ENFORCE POST REPORT TRACKING
     */
    public function report($postId)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Authentication required. Please log in to report content.'
            ]);
        }

        $db = \Config\Database::connect();

        // Confirm the targeted post item exists
        $postExists = $db->table('forum_posts')->where('id', $postId)->get()->getRow();
        if (!$postExists) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'The target post item could not be found.'
            ]);
        }

        // Transition status row data flag into 'reported' state
        $db->table('forum_posts')
            ->where('id', $postId)
            ->update(['status' => 'reported']);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Post safely reported to administration panel.'
        ]);
    }

    /**
     * 🔥 INTEGRATED ACTION METHOD TO ALLOW OWNERS TO DELETE CONTENT
     */
    public function delete($postId)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Authentication required. Please log in to delete content.'
            ]);
        }

        $db = \Config\Database::connect();
        $userId = $session->get('user_id');

        // Confirm the targeted post item exists and belongs to the current user
        $post = $db->table('forum_posts')->where('id', $postId)->get()->getRow();
        if (!$post) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'The target post item could not be found.'
            ]);
        }

        if ($post->user_id != $userId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized action. You can only delete your own posts.'
            ]);
        }

        // Permanently clear out associated likes first to prevent database constraints
        $db->table('forum_likes')->where('post_id', $postId)->delete();

        // Delete the post item row data
        $db->table('forum_posts')->where('id', $postId)->delete();

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Content successfully deleted.'
        ]);
    }
}