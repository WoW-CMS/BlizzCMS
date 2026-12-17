<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setDefaultNamespace('App\\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(true);
$routes->set404Override();
$routes->setAutoRoute(false);

$routes->get('/', 'Home::index');
$routes->get('lang/(:segment)', 'Home::lang/$1');
$routes->get('news', 'News::index');
$routes->get('news/(:num)/(:segment)', 'News::show/$1/$2');

$routes->get('store', 'Shop::index');
$routes->get('store/cart', 'Shop::cart');
$routes->post('store/add/(:num)', 'Shop::add/$1');
$routes->post('store/remove/(:num)', 'Shop::remove/$1');
$routes->post('store/checkout', 'Shop::checkout');

$routes->get('user', 'User::index');
$routes->match(['get', 'post'], 'user/profile', 'User::profile');
$routes->get('user/security', 'Security::index');
$routes->match(['get', 'post'], 'user/security/email', 'Security::email');
$routes->match(['get', 'post'], 'user/security/password', 'Security::password');

$routes->get('admin', 'Admin::index');
$routes->get('admin/store/products', 'AdminStore::products');
$routes->match(['get', 'post'], 'admin/store/products/create', 'AdminStore::createProduct');
$routes->post('admin/store/products/delete/(:num)', 'AdminStore::deleteProduct/$1');
$routes->get('admin/store/orders', 'AdminStore::orders');
$routes->post('admin/store/orders/review/(:num)', 'AdminStore::reviewOrder/$1');

// Public account lifecycle.
$routes->match(['get', 'post'], 'login', 'Auth::login');
$routes->get('logout', 'Auth::logout');
$routes->match(['get', 'post'], 'register', 'Auth::register');
$routes->match(['get', 'post'], 'forgot-password', 'Auth::forgotPassword');
$routes->match(['get', 'post'], 'reset-password', 'Auth::resetPassword');

// Public content routes are added as their CI3 controllers are ported.
