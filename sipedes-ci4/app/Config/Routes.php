<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'PublicSite::home');
$routes->get('halaman/(:segment)', 'PublicSite::page/$1');
$routes->get('berita', 'PublicSite::posts');
$routes->get('berita/(:segment)', 'PublicSite::post/$1');
$routes->get('masuk', 'Auth::login');
$routes->post('masuk', 'Auth::attempt');
$routes->post('keluar', 'Auth::logout', ['filter' => 'auth']);
$routes->group('admin', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Admin\\Dashboard::index');
    $routes->get('halaman', 'Admin\\Pages::index'); $routes->get('halaman/baru', 'Admin\\Pages::create'); $routes->post('halaman', 'Admin\\Pages::store'); $routes->get('halaman/(:num)/edit', 'Admin\\Pages::edit/$1'); $routes->post('halaman/(:num)', 'Admin\\Pages::update/$1'); $routes->post('halaman/(:num)/hapus', 'Admin\\Pages::delete/$1');
    $routes->get('berita', 'Admin\\Posts::index'); $routes->get('berita/baru', 'Admin\\Posts::create'); $routes->post('berita', 'Admin\\Posts::store'); $routes->get('berita/(:num)/edit', 'Admin\\Posts::edit/$1'); $routes->post('berita/(:num)', 'Admin\\Posts::update/$1'); $routes->post('berita/(:num)/hapus', 'Admin\\Posts::delete/$1');
    $routes->get('media', 'Admin\\Media::index'); $routes->post('media', 'Admin\\Media::upload'); $routes->post('media/(:num)/hapus', 'Admin\\Media::delete/$1');
});
