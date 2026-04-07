<?php

namespace App\Controllers;

use App\Models\TulisanModel;
use App\Models\CategoryModel;

class Member extends BaseController
{
    public function dashboard(): string
    {
        $tulisanModel = new TulisanModel();
        $userId = $this->session->get('user_id');

        $data = [
            'title' => 'Dashboard Member',
            'stats' => [
                'total'     => $tulisanModel->countByUser($userId),
                'pending'   => $tulisanModel->countByUser($userId, 'pending'),
                'published' => $tulisanModel->countByUser($userId, 'published'),
            ],
            'recent_tulisan' => $tulisanModel->getByUser($userId, 5),
        ];

        return view('member/dashboard', $data);
    }

    public function tulisan_list(): string
    {
        $tulisanModel = new TulisanModel();
        $userId = $this->session->get('user_id');

        $data = [
            'title'   => 'Tulisan Saya',
            'tulisan' => $tulisanModel->getByUser($userId),
        ];

        return view('member/tulisan_list', $data);
    }

    public function tulisan_form(): string
    {
        $categoryModel = new CategoryModel();

        $data = [
            'title'      => 'Buat Tulisan Baru',
            'categories' => $categoryModel->getByType('tulisan'),
        ];

        return view('member/tulisan_form', $data);
    }

    public function tulisan_store()
    {
        $rules = [
            'judul'    => 'required|min_length[5]|max_length[255]',
            'kategori' => 'required|numeric',
            'tipe'     => 'required|in_list[artikel,pdf]',
        ];

        $tipe = $this->request->getPost('tipe');
        if ($tipe === 'artikel') {
            $rules['konten'] = 'required';
        } else {
            $rules['pdf_file'] = 'uploaded[pdf_file]|max_size[pdf_file,10240]|ext_in[pdf_file,pdf]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tulisanModel = new TulisanModel();
        $userId = $this->session->get('user_id');
        $title  = $this->request->getPost('judul');

        $insertData = [
            'user_id'      => $userId,
            'category_id'  => $this->request->getPost('kategori'),
            'title'        => $title,
            'slug'         => $tulisanModel->generateSlug($title),
            'content_type' => $tipe,
            'status'       => $this->request->getPost('action') === 'draft' ? 'draft' : 'pending',
        ];

        if ($tipe === 'artikel') {
            $content = $this->request->getPost('konten');
            $insertData['content'] = $content;
            $insertData['excerpt'] = character_limiter(strip_tags($content), 200);
        } else {
            $pdfFile = $this->request->getFile('pdf_file');
            if ($pdfFile && $pdfFile->isValid() && !$pdfFile->hasMoved()) {
                $newName = $pdfFile->getRandomName();
                $pdfFile->move(FCPATH . 'uploads/pdfs', $newName);
                $insertData['pdf_file'] = 'uploads/pdfs/' . $newName;
            }
        }

        // Handle thumbnail upload
        $thumbnail = $this->request->getFile('thumbnail');
        if ($thumbnail && $thumbnail->isValid() && !$thumbnail->hasMoved()) {
            $newName = $thumbnail->getRandomName();
            $thumbnail->move(FCPATH . 'uploads/thumbnails', $newName);
            $insertData['thumbnail'] = 'uploads/thumbnails/' . $newName;
        }

        $tulisanModel->insert($insertData);

        return redirect()->to(base_url('member/tulisan'))->with('success', 'Tulisan berhasil disimpan!');
    }

    public function tulisan_edit($id): string
    {
        $tulisanModel  = new TulisanModel();
        $categoryModel = new CategoryModel();
        $userId = $this->session->get('user_id');

        $tulisan = $tulisanModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$tulisan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'      => 'Edit Tulisan',
            'tulisan'    => $tulisan,
            'categories' => $categoryModel->getByType('tulisan'),
        ];

        return view('member/tulisan_form', $data);
    }

    public function tulisan_update($id)
    {
        $tulisanModel = new TulisanModel();
        $userId = $this->session->get('user_id');

        $tulisan = $tulisanModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$tulisan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'judul'    => 'required|min_length[5]|max_length[255]',
            'kategori' => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title = $this->request->getPost('judul');
        $updateData = [
            'category_id'  => $this->request->getPost('kategori'),
            'title'        => $title,
            'slug'         => $tulisanModel->generateSlug($title, $id),
            'status'       => $this->request->getPost('action') === 'draft' ? 'draft' : 'pending',
        ];

        if ($tulisan['content_type'] === 'artikel') {
            $content = $this->request->getPost('konten');
            $updateData['content'] = $content;
            $updateData['excerpt'] = character_limiter(strip_tags($content), 200);
        } else {
            $pdfFile = $this->request->getFile('pdf_file');
            if ($pdfFile && $pdfFile->isValid() && !$pdfFile->hasMoved()) {
                // Delete old PDF
                if ($tulisan['pdf_file'] && file_exists(FCPATH . $tulisan['pdf_file'])) {
                    unlink(FCPATH . $tulisan['pdf_file']);
                }
                $newName = $pdfFile->getRandomName();
                $pdfFile->move(FCPATH . 'uploads/pdfs', $newName);
                $updateData['pdf_file'] = 'uploads/pdfs/' . $newName;
            }
        }

        // Handle thumbnail upload
        $thumbnail = $this->request->getFile('thumbnail');
        if ($thumbnail && $thumbnail->isValid() && !$thumbnail->hasMoved()) {
            if ($tulisan['thumbnail'] && file_exists(FCPATH . $tulisan['thumbnail'])) {
                unlink(FCPATH . $tulisan['thumbnail']);
            }
            $newName = $thumbnail->getRandomName();
            $thumbnail->move(FCPATH . 'uploads/thumbnails', $newName);
            $updateData['thumbnail'] = 'uploads/thumbnails/' . $newName;
        }

        $tulisanModel->update($id, $updateData);

        return redirect()->to(base_url('member/tulisan'))->with('success', 'Tulisan berhasil diperbarui!');
    }

    public function tulisan_delete($id)
    {
        $tulisanModel = new TulisanModel();
        $userId = $this->session->get('user_id');

        $tulisan = $tulisanModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$tulisan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Delete associated files
        if ($tulisan['pdf_file'] && file_exists(FCPATH . $tulisan['pdf_file'])) {
            unlink(FCPATH . $tulisan['pdf_file']);
        }
        if ($tulisan['thumbnail'] && file_exists(FCPATH . $tulisan['thumbnail'])) {
            unlink(FCPATH . $tulisan['thumbnail']);
        }

        $tulisanModel->delete($id);

        return redirect()->to(base_url('member/tulisan'))->with('success', 'Tulisan berhasil dihapus.');
    }

    public function profil(): string
    {
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($this->session->get('user_id'));

        $data = [
            'title' => 'Profil Saya',
            'user'  => $user,
        ];

        return view('member/profil', $data);
    }

    public function profil_update()
    {
        $userId = $this->session->get('user_id');
        $userModel = new \App\Models\UserModel();

        $rules = [
            'full_name' => 'required|min_length[3]|max_length[150]',
            'email'     => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'username'  => "required|min_length[3]|max_length[50]|is_unique[users.username,id,{$userId}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'full_name' => $this->request->getPost('full_name'),
            'email'     => $this->request->getPost('email'),
            'username'  => $this->request->getPost('username'),
            'bio'       => $this->request->getPost('bio'),
        ];

        // Password change (optional)
        $newPassword = $this->request->getPost('password');
        if ($newPassword && strlen($newPassword) >= 6) {
            $updateData['password'] = $newPassword; // Hashed by model callback
        }

        // Avatar upload
        $avatar = $this->request->getFile('avatar');
        if ($avatar && $avatar->isValid() && !$avatar->hasMoved()) {
            $user = $userModel->find($userId);
            if ($user['avatar'] && file_exists(FCPATH . $user['avatar'])) {
                unlink(FCPATH . $user['avatar']);
            }
            $newName = $avatar->getRandomName();
            $avatar->move(FCPATH . 'uploads/avatars', $newName);
            $updateData['avatar'] = 'uploads/avatars/' . $newName;

            // Update session avatar
            $this->session->set('avatar', $updateData['avatar']);
        }

        $userModel->update($userId, $updateData);

        // Update session name
        $this->session->set('user_name', $updateData['full_name']);

        return redirect()->to(base_url('member/profil'))->with('success', 'Profil berhasil diperbarui!');
    }
}
