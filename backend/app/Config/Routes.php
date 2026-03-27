<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public routes
$routes->post('api/register', 'AuthController::register');
$routes->post('api/login',    'AuthController::login');

// Protected routes (JWT filter applied)
$routes->group('api', ['filter' => 'jwt'], function ($routes) {
    $routes->get('profile',              'AuthController::profile');
    $routes->get('users',                'UserController::index');
    $routes->get('teachers',             'TeacherController::index');
    $routes->get('teachers-with-users',  'TeacherController::withUsers');
    $routes->post('teachers/create-with-user', 'TeacherController::createWithUser');
});
