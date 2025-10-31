<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Main::index');
$routes->get("carousel", "Main::carousel");
$routes->get("tabulka", "Main::tabulka");
$routes->get("hraci", "Main::hraci");