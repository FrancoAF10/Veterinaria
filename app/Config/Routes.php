<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/animales', 'AnimalesController::index');
$routes->get('/animales/listarcatalogo', 'AnimalesController::listarcatalogo');

$routes->get('/animales/crear', 'AnimalesController::crear');
$routes->post('/animales/guardar', 'AnimalesController::guardar');

$routes->get('/animales/editar/(:num)','AnimalesController::editar/$1');
$routes->post('/animales/actualizar', 'AnimalesController::actualizar');

$routes->get('/animales/eliminar/(:num)', 'AnimalesController::eliminar/$1');

