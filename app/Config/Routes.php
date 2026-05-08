<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');

$routes->group('admin', ['filter' => 'auth:admin'], function ($routes) {
    $routes->get('users', 'Admin\UserController::index');
    $routes->post('users', 'Admin\UserController::store');
    $routes->post('users/update/(:num)', 'Admin\UserController::update/$1');
    $routes->get('users/delete/(:num)', 'Admin\UserController::delete/$1');

    $routes->get('tarif', 'Admin\TarifController::index');
    $routes->post('tarif', 'Admin\TarifController::store');
    $routes->post('tarif/update/(:num)', 'Admin\TarifController::update/$1');
    $routes->get('tarif/delete/(:num)', 'Admin\TarifController::delete/$1');

    $routes->get('area', 'Admin\AreaController::index');
    $routes->post('area', 'Admin\AreaController::store');
    $routes->post('area/update/(:num)', 'Admin\AreaController::update/$1');
    $routes->get('area/delete/(:num)', 'Admin\AreaController::delete/$1');

    $routes->get('kendaraan', 'Admin\KendaraanController::index');
    $routes->post('kendaraan', 'Admin\KendaraanController::store');
    $routes->post('kendaraan/update/(:num)', 'Admin\KendaraanController::update/$1');
    $routes->get('kendaraan/delete/(:num)', 'Admin\KendaraanController::delete/$1');

    $routes->get('logs', 'Admin\LogController::index');
});

$routes->group('petugas', ['filter' => 'auth:petugas'], function ($routes) {
    $routes->get('transaksi', 'TransaksiController::index');
    $routes->post('get-checkout-data', 'TransaksiController::get_checkout_data');
    $routes->post('proses-keluar', 'TransaksiController::proses_keluar');
    $routes->post('check-member', 'TransaksiController::check_member');
    $routes->get('kendaraan-masuk', 'TransaksiController::masuk');
    $routes->post('cek-kendaraan', 'TransaksiController::cek_kendaraan');
    $routes->post('proses-masuk', 'TransaksiController::proses_masuk');
});
$routes->group('owner', ['filter' => 'auth:owner'], function ($routes) {
    $routes->get('laporan', 'Owner\LaporanController::index');
});

