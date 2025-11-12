<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// 📦 Group routes API Expertindo
$routes->group('api', ['namespace' => 'App\Controllers'], static function($routes) {

    // Artikel
    $routes->resource('artikel', [
        'controller' => 'Artikel',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);

    // In House Training
    $routes->resource('in-house-training', [
        'controller' => 'InHouseTraining',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);

    // Jadwal
    $routes->resource('jadwal', [
        'controller' => 'Jadwal',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);

    // Staff Ahli
    $routes->resource('staff-ahli', [
        'controller' => 'StaffAhli',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);

    // Testimoni
    $routes->resource('testimoni', [
        'controller' => 'Testimoni',
        'only' => ['index', 'show', 'create', 'update', 'delete']
    ]);

    // User
    $routes->group('api', function($routes) {
    $routes->resource('user', ['controller' => 'UserController']);
    $routes->post('user/login', 'AuthController::login');
    $routes->post('user/register', 'AuthController::register');
});

    
    $routes->post('user/login', 'User::login');

});
