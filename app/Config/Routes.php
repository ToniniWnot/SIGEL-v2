<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('categorias', 'CategoriasController::index', ['as' => 'categorias.index']);

service('auth')->routes($routes);
