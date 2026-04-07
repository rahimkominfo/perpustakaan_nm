<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ── Public Pages ──
$routes->get('/', 'Home::index');
$routes->get('/tulisan', 'Home::tulisan_list');
$routes->get('/tulisan/detail/(:segment)', 'Home::tulisan_detail/$1');
$routes->get('/katalog-buku', 'Home::katalog_buku');

$routes->group('arsip', function($routes) {
    $routes->get('gambar', 'Home::galeri_gambar');
    $routes->get('video', 'Home::galeri_video');
    $routes->get('audio', 'Home::galeri_audio');
});

// ── Auth ──
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::attemptLogin');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::attemptRegister');
$routes->get('/logout', 'Auth::logout');

// ── Member Dashboard ──
$routes->group('member', function($routes) {
    $routes->get('dashboard', 'Member::dashboard');
    $routes->get('tulisan', 'Member::tulisan_list');
    $routes->get('tulisan/create', 'Member::tulisan_form');
    $routes->post('tulisan/store', 'Member::tulisan_store');
    $routes->get('tulisan/edit/(:num)', 'Member::tulisan_edit/$1');
    $routes->post('tulisan/update/(:num)', 'Member::tulisan_update/$1');
    $routes->post('tulisan/delete/(:num)', 'Member::tulisan_delete/$1');
    $routes->get('profil', 'Member::profil');
    $routes->post('profil/update', 'Member::profil_update');
});

// ── Admin Dashboard ──
$routes->group('admin', function($routes) {
    $routes->get('dashboard', 'Admin::dashboard');
    $routes->get('moderasi', 'Admin::moderasi');
    $routes->post('tulisan/approve/(:num)', 'Admin::approve/$1');
    $routes->post('tulisan/reject/(:num)', 'Admin::reject/$1');
    $routes->get('buku', 'Admin::buku_list');
    $routes->get('buku/create', 'Admin::buku_form');
    $routes->post('buku/store', 'Admin::buku_store');
    $routes->get('buku/edit/(:num)', 'Admin::buku_edit/$1');
    $routes->post('buku/update/(:num)', 'Admin::buku_update/$1');
    $routes->post('buku/delete/(:num)', 'Admin::buku_delete/$1');
    $routes->get('users', 'Admin::user_list');
    $routes->get('users/create', 'Admin::user_form');
    $routes->post('users/store', 'Admin::user_store');
    $routes->post('users/toggle/(:num)', 'Admin::user_toggle/$1');
    $routes->group('arsip', function($routes) {
        $routes->get('gambar', 'Admin::galeri_gambar');
        $routes->post('gambar/store', 'Admin::galeri_gambar_store');
        $routes->post('gambar/delete/(:num)', 'Admin::galeri_gambar_delete/$1');
        $routes->get('video', 'Admin::galeri_video');
        $routes->post('video/store', 'Admin::galeri_video_store');
        $routes->post('video/delete/(:num)', 'Admin::galeri_video_delete/$1');
        $routes->get('audio', 'Admin::galeri_audio');
        $routes->post('audio/store', 'Admin::galeri_audio_store');
        $routes->post('audio/delete/(:num)', 'Admin::galeri_audio_delete/$1');
    });
    $routes->get('settings', 'Admin::settings');
    $routes->post('settings/update', 'Admin::settings_update');
});
