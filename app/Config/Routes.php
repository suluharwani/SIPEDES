<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'PublicSite::home');
$routes->post('permintaan-surat', 'PublicSite::submitSuratRequest');
$routes->get('cek-permohonan', 'PublicSite::cekPermohonan');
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
    $routes->get('warga', 'Admin\\Warga::index');
    $routes->get('warga/datatables', 'Admin\\Warga::datatables');
    $routes->get('warga/baru', 'Admin\\Warga::create');
    $routes->post('warga', 'Admin\\Warga::store');
    $routes->get('warga/(:num)', 'Admin\\Warga::show/$1');
    $routes->get('warga/(:num)/edit', 'Admin\\Warga::edit/$1');
    $routes->post('warga/(:num)', 'Admin\\Warga::update/$1');
    $routes->get('surat', 'Admin\\Surat::index');
    $routes->get('surat/datatables', 'Admin\\Surat::datatables');
    $routes->get('surat/baru', 'Admin\\Surat::create');
    $routes->post('surat', 'Admin\\Surat::store');
    $routes->get('surat/api/warga', 'Admin\\Surat::searchWarga');
    $routes->get('surat/api/nik', 'Admin\\Surat::findWarga');
    $routes->get('surat/(:num)/cetak', 'Admin\\Surat::print/$1');

    $routes->get('permohonan-surat', 'Admin\\PermohonanSurat::index');
    $routes->get('permohonan-surat/datatables', 'Admin\\PermohonanSurat::datatables');
    $routes->get('permohonan-surat/(:num)', 'Admin\\PermohonanSurat::show/$1');
    $routes->post('permohonan-surat/(:num)/approve', 'Admin\\PermohonanSurat::approve/$1');
    $routes->post('permohonan-surat/(:num)/reject', 'Admin\\PermohonanSurat::reject/$1');
    $routes->post('permohonan-surat/(:num)/mark-wa-sent', 'Admin\\PermohonanSurat::markWaSent/$1');
});
