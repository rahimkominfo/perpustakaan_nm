<?php

namespace App\Controllers;

class Tulisan extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Tulisan & Artikel - Perpustakaan Masjid Nailul Maram'
        ];
        return view('tulisan/index', $data);
    }

    public function detail($slug): string
    {
        $data = [
            'title' => 'Urgensi Memahami Thaharah dalam Ibadah Harian - Perpustakaan Masjid Nailul Maram',
            'slug' => $slug
        ];
        return view('tulisan/detail', $data);
    }
}
