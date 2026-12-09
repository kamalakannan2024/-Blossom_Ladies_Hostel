<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Customer website
$routes->get('/', 'Site::home');
$routes->get('sitemap.xml', 'Site::sitemap');
$routes->get('robots.txt', 'Site::robots');
$routes->get('about', 'Site::about');
$routes->get('rooms', 'Site::rooms');
$routes->get('gallery', 'Site::gallery');
$routes->get('contact', 'Site::contact');

// Admin panel: sign in
$routes->get('admin/login', 'Admin\Auth::login');
$routes->post('admin/login', 'Admin\Auth::attempt');

// Admin panel: password recovery
$routes->get('admin/forgot', 'Admin\Auth::forgot');
$routes->post('admin/forgot', 'Admin\Auth::sendReset');
$routes->get('admin/reset/(:segment)', 'Admin\Auth::reset/$1');
$routes->post('admin/reset/(:segment)', 'Admin\Auth::resetPassword/$1');

// Admin panel: signed in only
$routes->group('admin', ['filter' => 'adminauth', 'namespace' => 'App\Controllers\Admin'], static function (RouteCollection $routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->post('logout', 'Auth::logout');

    $routes->get('content/(:segment)', 'Content::edit/$1');
    $routes->post('content/(:segment)', 'Content::update/$1');

    $routes->get('rooms', 'Rooms::index');
    $routes->post('rooms', 'Rooms::create');
    $routes->post('rooms/(:num)', 'Rooms::update/$1');
    $routes->post('rooms/(:num)/delete', 'Rooms::delete/$1');

    $routes->get('photos', 'Photos::index');
    $routes->post('photos', 'Photos::create');
    $routes->post('photos/(:num)', 'Photos::update/$1');
    $routes->post('photos/(:num)/delete', 'Photos::delete/$1');


    $routes->get('password', 'Password::edit');
    $routes->post('password', 'Password::update');
    $routes->post('password/email', 'Password::email');
});
