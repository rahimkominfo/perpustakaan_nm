<?php

namespace App\Models;

use CodeIgniter\Model;

class TulisanModel extends Model
{
    protected $table            = 'tulisan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'user_id', 'category_id', 'title', 'slug', 'excerpt',
        'content', 'content_type', 'pdf_file', 'thumbnail',
        'status', 'rejection_note', 'published_at', 'views_count',
    ];

    /**
     * Get published tulisan with optional filtering and pagination.
     */
    public function getPublished(int $limit = 0, int $offset = 0, ?int $categoryId = null, ?string $contentType = null, ?string $search = null)
    {
        $builder = $this->select('tulisan.*, users.full_name as author_name, categories.name as category_name')
                        ->join('users', 'users.id = tulisan.user_id', 'left')
                        ->join('categories', 'categories.id = tulisan.category_id', 'left')
                        ->where('tulisan.status', 'published')
                        ->orderBy('tulisan.published_at', 'DESC');

        if ($categoryId) {
            $builder->where('tulisan.category_id', $categoryId);
        }
        if ($contentType) {
            $builder->where('tulisan.content_type', $contentType);
        }
        if ($search) {
            $builder->groupStart()
                    ->like('tulisan.title', $search)
                    ->orLike('tulisan.excerpt', $search)
                    ->orLike('users.full_name', $search)
                    ->groupEnd();
        }

        if ($limit > 0) {
            return $builder->findAll($limit, $offset);
        }
        return $builder->findAll();
    }

    /**
     * Get a single tulisan by slug (for detail page).
     */
    public function getBySlug(string $slug): ?array
    {
        return $this->select('tulisan.*, users.full_name as author_name, users.avatar as author_avatar, categories.name as category_name, categories.slug as category_slug')
                    ->join('users', 'users.id = tulisan.user_id', 'left')
                    ->join('categories', 'categories.id = tulisan.category_id', 'left')
                    ->where('tulisan.slug', $slug)
                    ->first();
    }

    /**
     * Get tulisan by user ID (for member dashboard).
     */
    public function getByUser(int $userId, int $limit = 0, int $offset = 0)
    {
        $builder = $this->select('tulisan.*, categories.name as category_name')
                        ->join('categories', 'categories.id = tulisan.category_id', 'left')
                        ->where('tulisan.user_id', $userId)
                        ->orderBy('tulisan.created_at', 'DESC');

        if ($limit > 0) {
            return $builder->findAll($limit, $offset);
        }
        return $builder->findAll();
    }

    /**
     * Get pending tulisan for admin moderation.
     */
    public function getPending()
    {
        return $this->select('tulisan.*, users.full_name as author_name')
                    ->join('users', 'users.id = tulisan.user_id', 'left')
                    ->where('tulisan.status', 'pending')
                    ->orderBy('tulisan.created_at', 'ASC')
                    ->findAll();
    }

    /**
     * Count tulisan by status.
     */
    public function countByStatus(?string $status = null): int
    {
        if ($status) {
            return $this->where('status', $status)->countAllResults();
        }
        return $this->countAllResults();
    }

    /**
     * Count tulisan by user and optional status.
     */
    public function countByUser(int $userId, ?string $status = null): int
    {
        $builder = $this->where('user_id', $userId);
        if ($status) {
            $builder->where('status', $status);
        }
        return $builder->countAllResults();
    }

    /**
     * Count published tulisan for public stats.
     */
    public function countPublished(): int
    {
        return $this->where('status', 'published')->countAllResults();
    }

    /**
     * Generate unique slug from title.
     */
    public function generateSlug(string $title, ?int $excludeId = null): string
    {
        $slug = url_title($title, '-', true);
        $existing = $this->where('slug', $slug);
        if ($excludeId) {
            $existing->where('id !=', $excludeId);
        }
        if ($existing->countAllResults() > 0) {
            $slug .= '-' . time();
        }
        return $slug;
    }

    /**
     * Increment view count.
     */
    public function incrementViews(int $id): void
    {
        $this->set('views_count', 'views_count + 1', false)
             ->where('id', $id)
             ->update();
    }

    /**
     * Get related tulisan (same category, excluding current).
     */
    public function getRelated(int $categoryId, int $excludeId, int $limit = 3): array
    {
        return $this->select('tulisan.*, users.full_name as author_name')
                    ->join('users', 'users.id = tulisan.user_id', 'left')
                    ->where('tulisan.category_id', $categoryId)
                    ->where('tulisan.id !=', $excludeId)
                    ->where('tulisan.status', 'published')
                    ->orderBy('RAND()')
                    ->findAll($limit);
    }
}
