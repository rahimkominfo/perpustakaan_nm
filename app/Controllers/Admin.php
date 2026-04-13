<?php

namespace App\Controllers;

use App\Models\TulisanModel;
use App\Models\BookModel;
use App\Models\CategoryModel;
use App\Models\UserModel;
use App\Models\GalleryImageModel;
use App\Models\GalleryVideoModel;
use App\Models\GalleryAudioModel;
use App\Models\ActivityLogModel;

class Admin extends BaseController
{
    // ─── Dashboard ─────────────────────────────────────────
    public function dashboard(): string
    {
        $tulisanModel = new TulisanModel();
        $bookModel    = new BookModel();
        $videoModel   = new GalleryVideoModel();
        $audioModel   = new GalleryAudioModel();
        $imageModel   = new GalleryImageModel();
        $userModel    = new UserModel();
        $logModel     = new ActivityLogModel();

        $data = [
            'title' => 'Admin Dashboard',
            'stats' => [
                'tulisan' => $tulisanModel->countAllResults(),
                'books'   => $bookModel->countAllResults(),
                'media'   => $videoModel->countAllResults() + $audioModel->countAllResults() + $imageModel->countAllResults(),
                'users'   => $userModel->countActive(),
            ],
            'pending_tulisan' => $tulisanModel->getPending(),
            'recent_activity' => $logModel->getRecent(10),
        ];

        return view('admin/dashboard', $data);
    }

    // ─── Moderasi Tulisan ──────────────────────────────────
    public function moderasi(): string
    {
        $tulisanModel = new TulisanModel();

        $data = [
            'title'   => 'Moderasi Tulisan',
            'tulisan' => $tulisanModel->getPending(),
        ];

        return view('admin/moderasi', $data);
    }

    public function approve($id)
    {
        $tulisanModel = new TulisanModel();
        $tulisan = $tulisanModel->find($id);

        if (!$tulisan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $tulisanModel->update($id, [
            'status'       => 'published',
            'published_at' => date('Y-m-d H:i:s'),
        ]);

        $logModel = new ActivityLogModel();
        $logModel->log($this->session->get('user_id'), 'Menyetujui tulisan: "' . $tulisan['title'] . '"', 'tulisan', $id);

        return redirect()->to(base_url('admin/moderasi'))->with('success', 'Tulisan berhasil disetujui!');
    }

    public function reject($id)
    {
        $tulisanModel = new TulisanModel();
        $tulisan = $tulisanModel->find($id);

        if (!$tulisan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $tulisanModel->update($id, [
            'status'         => 'rejected',
            'rejection_note' => $this->request->getPost('rejection_note'),
        ]);

        $logModel = new ActivityLogModel();
        $logModel->log($this->session->get('user_id'), 'Menolak tulisan: "' . $tulisan['title'] . '"', 'tulisan', $id);

        return redirect()->to(base_url('admin/moderasi'))->with('success', 'Tulisan telah ditolak.');
    }

    // ─── Manajemen Buku ────────────────────────────────────
    public function buku_list(): string
    {
        $bookModel = new BookModel();

        $data = [
            'title' => 'Manajemen Katalog Buku',
            'books' => $bookModel->getFiltered(),
        ];

        return view('admin/buku_list', $data);
    }

    public function buku_form(): string
    {
        $categoryModel = new CategoryModel();

        $data = [
            'title'      => 'Tambah Buku Baru',
            'categories' => $categoryModel->getByType('buku'),
        ];

        return view('admin/buku_form', $data);
    }

    public function buku_store()
    {
        $rules = [
            'title'  => 'required|max_length[255]',
            'author' => 'required|max_length[150]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $bookModel = new BookModel();

        $insertData = [
            'category_id'    => $this->request->getPost('category_id') ?: null,
            'title'          => $this->request->getPost('title'),
            'author'         => $this->request->getPost('author'),
            'publisher'      => $this->request->getPost('publisher'),
            'year'           => $this->request->getPost('year') ?: null,
            'isbn'           => $this->request->getPost('isbn'),
            'description'    => $this->request->getPost('description'),
            'shelf_location' => $this->request->getPost('shelf_location'),
            'status'         => $this->request->getPost('status') ?? 'tersedia',
        ];

        // Cover image
        $cover = $this->request->getFile('cover_image');
        if ($cover && $cover->isValid() && !$cover->hasMoved()) {
            $newName = $cover->getRandomName();
            $cover->move(FCPATH . 'uploads/books', $newName);
            $insertData['cover_image'] = 'uploads/books/' . $newName;
        }

        $bookModel->insert($insertData);

        $logModel = new ActivityLogModel();
        $logModel->log($this->session->get('user_id'), 'Menambahkan buku: "' . $insertData['title'] . '"', 'book', $bookModel->getInsertID());

        return redirect()->to(base_url('admin/buku'))->with('success', 'Buku berhasil ditambahkan!');
    }

    public function buku_edit($id): string
    {
        $bookModel     = new BookModel();
        $categoryModel = new CategoryModel();

        $book = $bookModel->find($id);
        if (!$book) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'      => 'Edit Buku',
            'book'       => $book,
            'categories' => $categoryModel->getByType('buku'),
        ];

        return view('admin/buku_form', $data);
    }

    public function buku_update($id)
    {
        $bookModel = new BookModel();
        $book = $bookModel->find($id);

        if (!$book) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'title'  => 'required|max_length[255]',
            'author' => 'required|max_length[150]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'category_id'    => $this->request->getPost('category_id') ?: null,
            'title'          => $this->request->getPost('title'),
            'author'         => $this->request->getPost('author'),
            'publisher'      => $this->request->getPost('publisher'),
            'year'           => $this->request->getPost('year') ?: null,
            'isbn'           => $this->request->getPost('isbn'),
            'description'    => $this->request->getPost('description'),
            'shelf_location' => $this->request->getPost('shelf_location'),
            'status'         => $this->request->getPost('status') ?? 'tersedia',
        ];

        $cover = $this->request->getFile('cover_image');
        if ($cover && $cover->isValid() && !$cover->hasMoved()) {
            if ($book['cover_image'] && file_exists(FCPATH . $book['cover_image'])) {
                unlink(FCPATH . $book['cover_image']);
            }
            $newName = $cover->getRandomName();
            $cover->move(FCPATH . 'uploads/books', $newName);
            $updateData['cover_image'] = 'uploads/books/' . $newName;
        }

        $bookModel->update($id, $updateData);

        return redirect()->to(base_url('admin/buku'))->with('success', 'Buku berhasil diperbarui!');
    }

    public function buku_delete($id)
    {
        $bookModel = new BookModel();
        $book = $bookModel->find($id);

        if (!$book) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($book['cover_image'] && file_exists(FCPATH . $book['cover_image'])) {
            unlink(FCPATH . $book['cover_image']);
        }

        $bookModel->delete($id);

        return redirect()->to(base_url('admin/buku'))->with('success', 'Buku berhasil dihapus.');
    }

    // ─── Manajemen Galeri Gambar ───────────────────────────
    public function galeri_gambar(): string
    {
        $imageModel = new GalleryImageModel();

        $data = [
            'title'  => 'Manajemen Galeri Gambar',
            'images' => $imageModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/galeri_gambar', $data);
    }

    public function galeri_gambar_store()
    {
        $rules = [
            'title'    => 'required|max_length[255]',
            'file'     => 'uploaded[file]|max_size[file,5120]|is_image[file]',
            'category' => 'required|in_list[kegiatan,infografis,poster,lainnya]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('file');
        $newName = $file->getRandomName();
        $file->move(FCPATH . 'uploads/gallery/images', $newName);

        $imageModel = new GalleryImageModel();
        $imageModel->insert([
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'file_path'   => 'uploads/gallery/images/' . $newName,
            'category'    => $this->request->getPost('category'),
            'uploaded_by' => $this->session->get('user_id'),
        ]);

        return redirect()->to(base_url('admin/arsip/gambar'))->with('success', 'Gambar berhasil diupload!');
    }

    public function galeri_gambar_delete($id)
    {
        $imageModel = new GalleryImageModel();
        $image = $imageModel->find($id);

        if ($image && $image['file_path'] && file_exists(FCPATH . $image['file_path'])) {
            unlink(FCPATH . $image['file_path']);
        }

        $imageModel->delete($id);

        return redirect()->to(base_url('admin/arsip/gambar'))->with('success', 'Gambar berhasil dihapus.');
    }

    // ─── Manajemen Galeri Video ────────────────────────────
    public function galeri_video(): string
    {
        $videoModel = new GalleryVideoModel();

        $data = [
            'title'  => 'Manajemen Galeri Video',
            'videos' => $videoModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/galeri_video', $data);
    }

    public function galeri_video_store()
    {
        $rules = [
            'title' => 'required|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $insertData = [
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'video_url'   => $this->request->getPost('video_url'),
            'duration'    => $this->request->getPost('duration'),
            'uploaded_by' => $this->session->get('user_id'),
        ];

        // Thumbnail upload
        $thumbnail = $this->request->getFile('thumbnail');
        if ($thumbnail && $thumbnail->isValid() && !$thumbnail->hasMoved()) {
            $newName = $thumbnail->getRandomName();
            $thumbnail->move(FCPATH . 'uploads/gallery/videos', $newName);
            $insertData['thumbnail'] = 'uploads/gallery/videos/' . $newName;
        }

        // Video file upload (optional if YouTube URL given)
        $videoFile = $this->request->getFile('video_file');
        if ($videoFile && $videoFile->isValid() && !$videoFile->hasMoved()) {
            $newName = $videoFile->getRandomName();
            $videoFile->move(FCPATH . 'uploads/gallery/videos', $newName);
            $insertData['file_path'] = 'uploads/gallery/videos/' . $newName;
        }

        $videoModel = new GalleryVideoModel();
        $videoModel->insert($insertData);

        return redirect()->to(base_url('admin/arsip/video'))->with('success', 'Video berhasil ditambahkan!');
    }

    public function galeri_video_delete($id)
    {
        $videoModel = new GalleryVideoModel();
        $video = $videoModel->find($id);

        if ($video) {
            if ($video['file_path'] && file_exists(FCPATH . $video['file_path'])) {
                unlink(FCPATH . $video['file_path']);
            }
            if ($video['thumbnail'] && file_exists(FCPATH . $video['thumbnail'])) {
                unlink(FCPATH . $video['thumbnail']);
            }
        }

        $videoModel->delete($id);

        return redirect()->to(base_url('admin/arsip/video'))->with('success', 'Video berhasil dihapus.');
    }

    // ─── Manajemen Galeri Audio ────────────────────────────
    public function galeri_audio(): string
    {
        $audioModel = new GalleryAudioModel();
        $category = $this->request->getGet('category');
        $search = $this->request->getGet('search');

        $data = [
            'title'    => 'Manajemen Galeri Audio',
            'audios'   => $audioModel->getFiltered($category, $search),
            'filter'   => $category,
            'search'   => $search,
        ];

        return view('admin/galeri_audio', $data);
    }

    public function galeri_audio_store()
    {
        $category = $this->request->getPost('category');
        
        $rules = [
            'title'    => 'required|max_length[255]',
            'category' => 'required|in_list[murottal,kajian,podcast,lainnya]',
        ];

        if ($category === 'murottal') {
            $rules['dropbox_link'] = 'required';
        } else {
            $rules['file'] = 'uploaded[file]|max_size[file,20480]|ext_in[file,mp3,wav,ogg]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $filePath = '';
        if ($category === 'murottal') {
            $dropboxLink = $this->request->getPost('dropbox_link');
            // Ubah link Dropbox agar bisa di-stream langsung (ganti dl=0 jadi raw=1)
            $filePath = str_replace('dl=0', 'raw=1', $dropboxLink);
            if (!str_contains($filePath, 'raw=1') && !str_contains($filePath, 'dl=1')) {
                $filePath .= (str_contains($filePath, '?') ? '&' : '?') . 'raw=1';
            }
        } else {
            $file = $this->request->getFile('file');
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/gallery/audios', $newName);
            $filePath = 'uploads/gallery/audios/' . $newName;
        }

        $audioModel = new GalleryAudioModel();
        $audioModel->insert([
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'narrator'    => $this->request->getPost('narrator'),
            'file_path'   => $filePath,
            'duration'    => $this->request->getPost('duration'),
            'category'    => $category,
            'uploaded_by' => $this->session->get('user_id'),
        ]);

        return redirect()->to(base_url('admin/arsip/audio'))->with('success', 'Audio berhasil disimpan!');
    }

    public function galeri_audio_delete($id)
    {
        $audioModel = new GalleryAudioModel();
        $audio = $audioModel->find($id);

        if ($audio && $audio['file_path'] && !str_starts_with($audio['file_path'], 'http')) {
            $fullPath = FCPATH . $audio['file_path'];
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }

        $audioModel->delete($id);

        return redirect()->to(base_url('admin/arsip/audio'))->with('success', 'Audio berhasil dihapus.');
    }

    // ─── Manajemen Pengguna ────────────────────────────────
    public function user_list(): string
    {
        $userModel = new UserModel();

        $data = [
            'title' => 'Manajemen Pengguna',
            'users' => $userModel->findAll(),
        ];

        return view('admin/user_list', $data);
    }

    public function user_form(): string
    {
        return view('admin/user_form', [
            'title' => 'Tambah Pengguna Baru'
        ]);
    }

    public function user_store()
    {
        $rules = [
            'full_name' => 'required|min_length[3]|max_length[100]',
            'username'  => 'required|min_length[3]|max_length[30]|is_unique[users.username]',
            'email'     => 'required|valid_email|is_unique[users.email]',
            'password'  => 'required|min_length[6]',
            'role'      => 'required|in_list[admin,member]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userModel->insert([
            'full_name' => $this->request->getPost('full_name'),
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'password'  => $this->request->getPost('password'), // Hashed by model beforeInsert
            'role'      => $this->request->getPost('role'),
            'is_active' => 1,
        ]);

        $logModel = new ActivityLogModel();
        $logModel->log($this->session->get('user_id'), 'Menambahkan pengguna baru: ' . $this->request->getPost('full_name'), 'user', $userModel->getInsertID());

        return redirect()->to(base_url('admin/users'))->with('success', 'Pengguna berhasil ditambahkan!');
    }

    public function user_toggle($id)
    {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Prevent admin from deactivating themselves
        if ($id == $this->session->get('user_id')) {
            return redirect()->to(base_url('admin/users'))->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }

        $newStatus = $user['is_active'] ? 0 : 1;
        $userModel->update($id, ['is_active' => $newStatus]);

        $action = $newStatus ? 'mengaktifkan' : 'menonaktifkan';
        $logModel = new ActivityLogModel();
        $logModel->log($this->session->get('user_id'), ucfirst($action) . ' pengguna: ' . $user['full_name'], 'user', $id);

        return redirect()->to(base_url('admin/users'))->with('success', 'Pengguna berhasil di' . $action . '.');
    }

    // ─── Pengaturan Sistem ─────────────────────────────────
    public function settings(): string
    {
        $settingModel = new \App\Models\SettingModel();
        
        $data = [
            'title'    => 'Pengaturan Sistem',
            'settings' => [
                'app_name'         => $settingModel->get('app_name', 'Perpustakaan Masjid Nailul Maram'),
                'app_description'  => $settingModel->get('app_description', 'Pusat ilmu pengetahuan dan arsip digital terpadu untuk kemaslahatan umat di lingkungan Masjid Jami Nailul Maram.'),
                'contact_facebook' => $settingModel->get('contact_facebook', ''),
                'contact_phone'    => $settingModel->get('contact_phone', ''),
                'contact_email'    => $settingModel->get('contact_email', ''),
                'footer_text'      => $settingModel->get('footer_text', '© 2024 Masjid Jami Nailul Maram. All rights reserved.'),
            ],
        ];

        return view('admin/settings', $data);
    }

    public function settings_update()
    {
        $settingModel = new \App\Models\SettingModel();
        
        $fields = [
            'app_name',
            'app_description',
            'contact_facebook',
            'contact_phone',
            'contact_email',
            'footer_text'
        ];

        foreach ($fields as $field) {
            $settingModel->updateSetting($field, $this->request->getPost($field));
        }

        $logModel = new ActivityLogModel();
        $logModel->log($this->session->get('user_id'), 'Memperbarui pengaturan sistem', 'settings', 0);

        return redirect()->to(base_url('admin/settings'))->with('success', 'Pengaturan sistem berhasil diperbarui!');
    }
}
