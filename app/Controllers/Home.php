<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Perpustakaan Masjid Nailul Maram'
        ];
        return view('home/index', $data);
    }
}
