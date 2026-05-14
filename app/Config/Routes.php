<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/mahasiswa', 'MahasiswaController::index');

$routes->get('/mahasiswa/tambah', 'MahasiswaController::form_tambah');

$routes->post('/mahasiswa/tambah', 'MahasiswaController::tambah');

$routes->get('/mahasiswa/edit/(:num)', 'MahasiswaController::edit/$1');
$routes->post('/mahasiswa/update/(:num)', 'MahasiswaController::update/$1');
$routes->get('/mahasiswa/hapus/(:num)', 'MahasiswaController::hapus/$1');

$routes->get('/dosen', 'DosenController::index');
$routes->get('/dosen/tambah', 'DosenController::form_tambah');
$routes->post('/dosen/tambah', 'DosenController::tambah');

$routes->get('/dosen/edit/(:num)', 'DosenController::edit/$1');
$routes->post('/dosen/update/(:num)', 'DosenController::update/$1');
$routes->get('/dosen/hapus/(:num)', 'DosenController::hapus/$1');