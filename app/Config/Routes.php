<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =============================
// PUBLIC ROUTES
// =============================

$routes->get('/', 'Home::index');

$routes->get('registration', 'Registration::index');
$routes->post('registration/store', 'Registration::store');

// Serve uploaded files (spark serve doesn't handle static subdirectories)
$routes->get('uploads/(.+)', 'Uploads::serve/$1');
$routes->get('payments/(.+)', 'Uploads::serve/payments/$1');
$routes->get('logos/(.+)', 'Uploads::serve/logos/$1');
$routes->get('Images/(.+)', 'Uploads::servePublic/$1');

// Participant Panel
$routes->get('participant/(:alphanum)', 'Participant::index/$1');


// =============================
// AUTH ROUTES
// =============================

// Login (lebih mudah)
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::authenticate');

// Login lama (tetap bisa)
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/authenticate', 'Auth::authenticate');

$routes->get('logout', 'Auth::logout');
$routes->get('auth/logout', 'Auth::logout');


// =============================
// ADMIN ROUTES
// =============================

$routes->group('admin', function ($routes) {

    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');

    // Teams
    $routes->get('teams', 'Teams::index');
    $routes->get('teams/view/(:num)', 'Teams::view/$1');
    $routes->post('teams/approve/(:num)', 'Teams::approve/$1');
    $routes->post('teams/reject/(:num)', 'Teams::reject/$1');
    $routes->post('teams/verify-payment/(:num)', 'Teams::verifyPayment/$1');
    $routes->get('teams/edit/(:num)', 'Teams::edit/$1');
    $routes->post('teams/update/(:num)', 'Teams::update/$1');
    $routes->get('teams/export', 'Teams::export');
    $routes->post('teams/delete/(:num)', 'Teams::delete/$1');


    // Tournament
    $routes->get('tournament', 'Tournament::index');
    $routes->post('tournament/generate-bracket', 'Tournament::generateBracket');
    $routes->post('tournament/submit-result', 'Tournament::submitResult');


    // Checkin
    $routes->get('checkin', 'Checkin::index');
    $routes->post('checkin/toggle', 'Checkin::toggle');
    $routes->post('checkin/confirm/(:num)', 'Checkin::confirm/$1');


    // Announcements
    $routes->get('announcements', 'Announcements::index');
    $routes->post('announcements/store', 'Announcements::store');
    $routes->post('announcements/delete/(:num)', 'Announcements::delete/$1');

});


// =============================
// API ROUTES
// =============================

$routes->group('api', function ($routes) {

    $routes->get('stats', 'Api::stats');
    $routes->get('teams', 'Api::teams');
    $routes->get('bracket', 'Api::bracket');
    $routes->get('announcements', 'Api::announcements');

    $routes->post('checkin/(:alphanum)', 'Api::checkin/$1');

});