<?php
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// Routing Auth
$routes->get('login', 'AuthController::index');
$routes->post('login/process', 'AuthController::process');
$routes->get('logout', 'AuthController::logout');

$routes->get('/profil', 'Home::profil');
$routes->get('/berita', 'Home::berita');
$routes->get('berita/baca/(:any)', 'Home::baca/$1');

// Kelompok rute khusus Admin
$routes->group('admin', function($routes) {
    $routes->get('dashboard', 'AdminController::index');
    
    // Kelola Akun
    $routes->get('users', 'AdminController::users');
    $routes->post('users/store', 'AdminController::storeUser');
    $routes->post('users/update', 'AdminController::updateUser');
    $routes->get('users/delete/(:num)', 'AdminController::deleteUser/$1');

    // PASTIKAN BARIS INI ADA DI SINI:
    $routes->get('siswa', 'AdminSiswaController::index');
    $routes->post('siswa/store', 'AdminSiswaController::store');
    $routes->post('siswa/update', 'AdminSiswaController::update');
    $routes->get('siswa/delete/(:num)', 'AdminSiswaController::delete/$1');
});

// Rute sementara untuk Guru & Siswa
$routes->get('admin/guru', 'AdminGuruController::index');
$routes->post('admin/guru/store', 'AdminGuruController::store');
$routes->post('admin/guru/update', 'AdminGuruController::update');
$routes->get('admin/guru/delete/(:num)', 'AdminGuruController::delete/$1');

$routes->get('admin/berita', 'AdminBeritaController::index');
$routes->post('admin/berita/store', 'AdminBeritaController::store');
$routes->post('admin/berita/update', 'AdminBeritaController::update');
$routes->get('admin/berita/delete/(:num)', 'AdminBeritaController::delete/$1');
$routes->post('admin/berita/uploadImage', 'AdminBeritaController::uploadImage');
$routes->group('admin', function($routes) {
    $routes->get('prestasi', 'AdminPrestasiController::index');
    $routes->get('prestasi/approve/(:num)', 'AdminPrestasiController::approve/$1');
    $routes->get('prestasi/reject/(:num)', 'AdminPrestasiController::reject/$1');
});

$routes->get('admin/users/searchNomorInduk', 'AdminController::searchNomorInduk');

$routes->group('siswa', function($routes) {
    $routes->get('dashboard', 'SiswaController::index');
    $routes->post('prestasi/store', 'SiswaController::storePrestasi');
});

$routes->group('guru', function($routes) {
    $routes->get('dashboard', 'GuruController::index');
});
$routes->get('guru/berita', 'GuruBeritaController::index');
$routes->post('guru/berita/store', 'GuruBeritaController::store');
$routes->post('guru/berita/update', 'GuruBeritaController::update');
$routes->get('guru/berita/delete/(:num)', 'GuruBeritaController::delete/$1');
$routes->post('guru/berita/uploadImage', 'GuruBeritaController::uploadImage');

$routes->get('benchmark', 'Home::benchmark');