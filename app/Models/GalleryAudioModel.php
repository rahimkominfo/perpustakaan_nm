<?php

namespace App\Models;

use CodeIgniter\Model;

class GalleryAudioModel extends Model
{
    protected $table            = 'gallery_audios';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'title', 'description', 'narrator', 'file_path',
        'duration', 'category', 'uploaded_by',
    ];

    public function getByCategory(?string $category = null)
    {
        return $this->getFiltered($category);
    }

    public function getFiltered(?string $category = null, ?string $search = null)
    {
        $builder = $this->orderBy('created_at', 'DESC');
        if ($category) {
            $builder->where('category', $category);
        }
        if ($search) {
            $builder->groupStart()
                    ->like('title', $search)
                    ->orLike('narrator', $search)
                    ->orLike('description', $search)
                    ->groupEnd();
        }
        return $builder->findAll();
    }

    public function getLatest(int $limit = 6): array
    {
        return $this->orderBy('created_at', 'DESC')->findAll($limit);
    }
}
