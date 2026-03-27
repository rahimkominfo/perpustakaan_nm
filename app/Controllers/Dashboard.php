<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Member Dashboard'
        ];

        return view('dashboard/index', $data);
    }
}
