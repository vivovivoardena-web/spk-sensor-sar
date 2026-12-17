<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/login', 'AuthController::index');
$routes->post('/auth/proses-login', 'AuthController::login');
$routes->get('/logout', 'AuthController::logout');

$routes->get('/', 'SpkController::index');
$routes->post('/spk/hitung', 'SpkController::hitungSaw');
$routes->get('/spk/riwayat', 'SpkController::riwayat');
$routes->get('/spk/riwayat/(:num)', 'SpkController::detailRiwayat/$1');
$routes->get('/spk/pdf/(:num)', 'SpkController::cetakPdf/$1');

// Manajemen Data Master Sensor
$routes->get('/sensor', 'SpkController::daftarSensor');
$routes->get('/sensor/tambah', 'SpkController::formTambahSensor');
$routes->post('/sensor/simpan', 'SpkController::simpanSensor');
$routes->post('/sensor/hapus/(:num)', 'SpkController::hapusSensor/$1');