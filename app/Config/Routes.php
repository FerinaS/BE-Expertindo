<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

// ========================
//  GROUP API
// ========================
$routes->group('api', ['namespace' => 'App\Controllers'], static function ($routes) {

    // 🔐 AUTH
    $routes->get('auth', 'AuthController::index');
    $routes->post('auth/register', 'AuthController::register');
    $routes->post('auth/login', 'AuthController::login');
    $routes->post('auth/logout', 'AuthController::logout');

    // 📚 Artikel
    $routes->resource('artikel', [
        'controller' => 'Artikel',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);

    // 🏫 In House Training
    $routes->resource('in-house-training', [
        'controller' => 'InHouseTraining',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);

    // 🗓 Jadwal
    $routes->resource('jadwal', [
        'controller' => 'Jadwal',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);

    // 👨‍🏫 Staff Ahli
    $routes->resource('staff-ahli', [
        'controller' => 'StaffAhli',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);

    // 💬 Testimoni
    $routes->resource('testimoni', [
        'controller' => 'Testimoni',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);
});
