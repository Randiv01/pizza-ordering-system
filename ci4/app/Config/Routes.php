<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('shop', 'Pages\Shop::index');
$routes->get('about', 'Pages\About::index');
$routes->get('/shop/testdb', 'Pages\Shop::testDB');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::authenticate');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::registerProcess');
$routes->get('logout', 'Auth::logout');

// Pizza Management
$routes->get('admin/pizza/store', 'Admin\Pizza::index');
$routes->get('admin/pizza/add', 'Admin\Pizza::add');
$routes->post('admin/pizza/store', 'Admin\Pizza::store');
$routes->get('admin/pizza/delete/(:num)', 'Admin\Pizza::delete/$1');
$routes->get('admin/pizza/edit/(:num)', 'Admin\Pizza::edit/$1');
$routes->post('admin/pizza/update/(:num)', 'Admin\Pizza::update/$1');
