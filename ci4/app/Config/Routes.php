<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * Initial CI4 route map.
 * Only the home route is active in this first migration slice. Other routes
 * will be enabled as their CI4 controllers are ported.
 *
 * @var RouteCollection $routes
 */
$routes->setDefaultNamespace('App\\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

$routes->get('/', 'Home::index');
