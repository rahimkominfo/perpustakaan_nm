<?php

namespace App\Models;

use CodeIgniter\Model;

class GalleryImageModel extends Model
{
    protected $table            = 'gallery_images';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'title', 'description', 'file_path', 'category', 'uploaded_by',
    ];

    public function getByCategory(?string $category = null, int $limit = 0, int $offset = 0)
    {
        $builder = $this->orderBy('created_at', 'DESC');
        if ($category) {
            $builder->where('category', $category);
        }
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
