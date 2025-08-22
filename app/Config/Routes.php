<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/animales', 'AnimalesController::index');
$routes->get('/animales/crear', 'AnimalesController::crear');
$routes->post('/animales/guardar', 'AnimalesController::guardar');

