<?php

/**
 * CodeIgniter 4 Routes Configuration
 * File: app/Config/Routes.php
 */

// LANDING PAGE
$routes->get('/', 'AuthController::index');

// AUTH ROUTES
$routes->get('/login',  'AuthController::login');
$routes->post('/login', 'AuthController::loginPost');
$routes->get('/register',  'AuthController::register');
$routes->post('/register', 'AuthController::registerPost');
$routes->get('/forgot-password',  'AuthController::forgotPassword');
$routes->post('/forgot-password', 'AuthController::forgotPasswordPost');
$routes->get('/logout', 'AuthController::logout');

// STUDENT CRUD ROUTES
$routes->get('/students',                'Students::index');
$routes->get('/students/create',         'Students::create');
$routes->post('/students/store',         'Students::store');
$routes->get('/students/edit/(:num)',    'Students::edit/$1');
$routes->post('/students/update/(:num)', 'Students::update/$1');
$routes->get('/students/delete/(:num)', 'Students::delete/$1');
