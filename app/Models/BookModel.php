<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    protected $table            = 'books';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'category_id', 'title', 'author', 'publisher', 'year',
        'isbn', 'cover_image', 'description', 'shelf_location', 'status',
    ];

    /**
     * Get books with optional status filter and search.
     */
    public function getFiltered(?string $status = null, ?string $search = null, int $limit = 0, int $offset = 0)
    {
        $builder = $this->select('books.*, categories.name as category_name')
                        ->join('categories', 'categories.id = books.category_id', 'left')
                        ->orderBy('books.created_at', 'DESC');

        if ($status) {
            $builder->where('books.status', $status);
        }
        if ($search) {
            $builder->groupStart()
                    ->like('books.title', $search)
                    ->orLike('books.author', $search)
                    ->orLike('books.isbn', $search)
                    ->groupEnd();
        }

        if ($limit > 0) {
            return $builder->findAll($limit, $offset);
        }
        return $builder->findAll();
    }

    /**
     * Get latest books for homepage.
     */
    public function getLatest(int $limit = 4): array
    {
        return $this->select('books.*, categories.name as category_name')
                    ->join('categories', 'categories.id = books.category_id', 'left')
                    ->orderBy('books.created_at', 'DESC')
                    ->findAll($limit);
    }

    /**
     * Count by status.
     */
    public function countByStatus(?string $status = null): int
    {
        if ($status) {
            return $this->where('status', $status)->countAllResults();
        }
        return $this->countAllResults();
    }
}
