<?php

namespace App\Controllers;

use App\Models\TulisanModel;
use App\Models\BookModel;
use App\Models\GalleryImageModel;
use App\Models\GalleryVideoModel;
use App\Models\GalleryAudioModel;
use App\Models\CategoryModel;
use App\Models\UserModel;

class Home extends BaseController
{
    public function index(): string
    {
        $tulisanModel = new TulisanModel();
        $bookModel    = new BookModel();
        $imageModel   = new GalleryImageModel();
        $videoModel   = new GalleryVideoModel();
        $audioModel   = new GalleryAudioModel();
        $userModel    = new UserModel();

        $data = [
            'title' => 'Beranda - Perpustakaan Masjid Nailul Maram',
            'stats' => [
                'books'   => $bookModel->countAllResults(),
                'tulisan' => $tulisanModel->countPublished(),
                'videos'  => $videoModel->countAllResults(),
                'audios'  => $audioModel->countAllResults(),
            ],
            'latest_tulisan' => $tulisanModel->getPublished(3),
            'latest_books'   => $bookModel->getLatest(4),
            'latest_images'  => $imageModel->getLatest(6),
            'latest_videos'  => $videoModel->getLatest(6),
            'latest_audios'  => $audioModel->getLatest(6),
        ];

        return view('public/home', $data);
    }

    public function tulisan_list(): string
    {
        $tulisanModel  = new TulisanModel();
        $categoryModel = new CategoryModel();

        $categoryId  = $this->request->getGet('category');
        $categoryId  = ($categoryId !== null && $categoryId !== '') ? (int) $categoryId : null;
        $contentType = $this->request->getGet('type');
        $search      = $this->request->getGet('search');
        $page        = (int) ($this->request->getGet('page') ?? 1);
        $perPage     = 10;
        $offset      = ($page - 1) * $perPage;

        $tulisan = $tulisanModel->getPublished($perPage, $offset, $categoryId, $contentType, $search);
        $total   = $tulisanModel->select('tulisan.id')
                                ->join('users', 'users.id = tulisan.user_id', 'left')
                                ->where('tulisan.status', 'published');
        if ($categoryId) $total->where('tulisan.category_id', $categoryId);
        if ($contentType) $total->where('tulisan.content_type', $contentType);
        if ($search) {
            $total->groupStart()
                  ->like('tulisan.title', $search)
                  ->orLike('tulisan.excerpt', $search)
                  ->orLike('users.full_name', $search)
                  ->groupEnd();
        }
        $totalCount = $total->countAllResults();

        $data = [
            'title'      => 'Tulisan & Artikel',
            'tulisan'    => $tulisan,
            'categories' => $categoryModel->getByType('tulisan'),
            'totalPages' => ceil($totalCount / $perPage),
            'currentPage'=> $page,
            'filters'    => [
                'category' => $categoryId,
                'type'     => $contentType,
                'search'   => $search,
            ],
        ];

        return view('public/tulisan_list', $data);
    }

    public function tulisan_detail($slug): string
    {
        $tulisanModel = new TulisanModel();
        $tulisan = $tulisanModel->getBySlug($slug);

        if (!$tulisan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Tulisan dengan slug tersebut tidak ditemukan.');
        }

        $isAuthor = (session()->get('user_id') == $tulisan['user_id']);
        $role     = session()->get('user_role');
        $isAdmin  = ($role === 'admin');

        if ($tulisan['status'] !== 'published' && !$isAuthor && !$isAdmin) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Anda tidak memiliki akses (Status: {$tulisan['status']}, Role: {$role}).");
        }

        // Increment views only for published articles and if not admin/author
        if ($tulisan['status'] === 'published' && !$isAuthor && !$isAdmin) {
            $tulisanModel->incrementViews($tulisan['id']);
        }

        // Get related articles
        $related = [];
        if ($tulisan['category_id']) {
            $related = $tulisanModel->getRelated($tulisan['category_id'], $tulisan['id'], 3);
        }

        $data = [
            'title'   => $tulisan['title'],
            'tulisan' => $tulisan,
            'related' => $related,
        ];

        return view('public/tulisan_detail', $data);
    }

    public function katalog_buku(): string
    {
        $bookModel = new BookModel();

        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');
        $page   = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 12;
        $offset  = ($page - 1) * $perPage;

        $books = $bookModel->getFiltered($status, $search, $perPage, $offset);

        $totalBuilder = $bookModel;
        if ($status) $totalBuilder = $totalBuilder->where('status', $status);
        if ($search) {
            $totalBuilder = $totalBuilder->groupStart()
                ->like('title', $search)
                ->orLike('author', $search)
                ->groupEnd();
        }
        $totalCount = $totalBuilder->countAllResults();

        $data = [
            'title'       => 'Katalog Buku',
            'books'       => $books,
            'totalPages'  => ceil($totalCount / $perPage),
            'currentPage' => $page,
            'filters'     => [
                'status' => $status,
                'search' => $search,
            ],
        ];

        return view('public/katalog_buku', $data);
    }

    public function galeri_gambar(): string
    {
        $imageModel = new GalleryImageModel();
        $category   = $this->request->getGet('category');

        $data = [
            'title'  => 'Galeri Gambar',
            'images' => $imageModel->getByCategory($category),
            'filter' => $category,
        ];

        return view('public/galeri_gambar', $data);
    }

    public function galeri_video(): string
    {
        $videoModel = new GalleryVideoModel();

        $data = [
            'title'  => 'Galeri Video',
            'videos' => $videoModel->getAll(),
        ];

        return view('public/galeri_video', $data);
    }

    public function galeri_audio(): string
    {
        $audioModel = new GalleryAudioModel();
        $category   = $this->request->getGet('category');
        $search     = $this->request->getGet('search');

        $data = [
            'title'  => 'Galeri Audio',
            'audios' => $audioModel->getFiltered($category, $search),
            'filter' => $category,
            'search' => $search,
        ];

        return view('public/galeri_audio', $data);
    }
}
