<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table            = 'categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = ['name', 'slug', 'type'];

    public function getByType(string $type = 'all'): array
    {
        if ($type === 'all') {
            return $this->findAll();
        }
        return $this->whereIn('type', [$type, 'all'])->findAll();
    }

    public function getBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)->first();
    }
}
