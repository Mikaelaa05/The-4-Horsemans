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
     * Pulls only reported or warned posts alongside the author's username
     */
    public function getReportedPosts()
    {
        return $this->select('forum_posts.*, users.username')
            ->join('users', 'users.id = forum_posts.user_id')
            ->whereIn('forum_posts.status', ['reported', 'warned'])
            ->findAll();
    }
}