<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('/users', 'Users::index', ['filter' => 'auth']);

$routes->get('/users/create', 'Users::create', ['filter' => 'hr']);

$routes->post('/users/store', 'Users::store', ['filter' => 'hr']);

$routes->get('/users/edit/(:num)', 'Users::edit/$1', ['filter' => 'hr']);

$routes->post('/users/update/(:num)', 'Users::update/$1', ['filter' => 'hr']);

$routes->get('/users/delete/(:num)', 'Users::delete/$1', ['filter' => 'hr']);

$routes->get('/departments', 'Departments::index', ['filter' => 'hr']);

$routes->get('/departments/create', 'Departments::create', ['filter' => 'hr']);

$routes->post('/departments/store', 'Departments::store', ['filter' => 'hr']);

$routes->get('/departments/delete/(:num)', 'Departments::delete/$1', ['filter' => 'hr']);

$routes->get('/login', 'Auth::login');

$routes->post('/login', 'Auth::authenticate');

$routes->get('/logout', 'Auth::logout');

$routes->get('/profile', 'Users::profile', ['filter' => 'auth']);

$routes->get('/attendance', 'Attendance::index', ['filter' => 'auth']);

$routes->post('/attendance/mark-present', 'Attendance::markPresent', ['filter' => 'auth']);

$routes->get('/salaries', 'Salaries::index', ['filter' => 'auth']);

$routes->get('/salaries/create', 'Salaries::create', ['filter' => 'hr']);

$routes->post('/salaries/store', 'Salaries::store', ['filter' => 'hr']);

$routes->get('/salaries/edit/(:num)', 'Salaries::edit/$1', ['filter' => 'hr']);

$routes->post('/salaries/update/(:num)', 'Salaries::update/$1', ['filter' => 'hr']);

$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);
