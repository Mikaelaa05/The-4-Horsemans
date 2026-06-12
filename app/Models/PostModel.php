<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table = 'forum_posts';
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
     * Pulls reported posts alongside the author's metadata and aggregated total likes
     */
    public function getReportedPosts()
    {
        return $this->select('forum_posts.*, users.username, users.profile_picture, COUNT(forum_likes.id) as likes_count')
            ->join('users', 'users.id = forum_posts.user_id')
            ->join('forum_likes', 'forum_likes.post_id = forum_posts.id', 'left')
            ->where('forum_posts.status', 'reported')
            ->groupBy('forum_posts.id, users.id')
            ->orderBy('forum_posts.created_at', 'DESC')
            ->findAll();
    }
}