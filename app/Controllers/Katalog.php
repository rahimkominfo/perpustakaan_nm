<?php

namespace App\Controllers;

class Katalog extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Katalog Buku - Perpustakaan Masjid Nailul Maram'
        ];
        return view('katalog/index', $data);
    }
}
