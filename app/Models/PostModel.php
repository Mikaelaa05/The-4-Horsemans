<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table = 'forum_posts'; // Matches SQL
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    protected $allowedFields = [
        'user_id',
        'topic',
        'message',
        'created_at',
        'updated_at',
        'status' // 'active', 'reported', 'warned', 'deleted'
    ];

    /**
     * Pulls only reported posts alongside the author's username and profile picture metadata
     */
    public function getReportedPosts()
    {
        return $this->select('forum_posts.*, users.username, users.profile_picture')
            ->join('users', 'users.id = forum_posts.user_id')
            ->where('forum_posts.status', 'reported') // 🔥 INTEGRATED FILTER DEFINITION FOR REPORT CONTAINER
            ->orderBy('forum_posts.created_at', 'DESC')
            ->findAll();
    }
}