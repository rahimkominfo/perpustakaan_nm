<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/tulisan', 'Tulisan::index');
$routes->get('/tulisan/(:segment)', 'Tulisan::detail/$1');
$routes->get('/katalog-buku', 'Katalog::index');
