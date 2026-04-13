<?php

namespace App\Models;

use CodeIgniter\Model;

class GalleryVideoModel extends Model
{
    protected $table            = 'gallery_videos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'title', 'description', 'video_url', 'file_path',
        'thumbnail', 'duration', 'uploaded_by',
    ];

    public function getAll(int $limit = 0, int $offset = 0)
    {
        $builder = $this->orderBy('created_at', 'DESC');
        if ($limit > 0) {
            return $builder->findAll($limit, $offset);
        }
        return $builder->findAll();
    }

    public function getLatest(int $limit = 6): array
    {
        return $this->orderBy('created_at', 'DESC')->findAll($limit);
    }
}
