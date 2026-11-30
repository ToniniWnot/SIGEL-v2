<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('categorias', 'CategoriasController::index', ['as' => 'categorias.index']);
$routes->get('categorias/nueva', 'CategoriasController::nueva', ['as' => 'categorias.nueva']);
$routes->post('categorias', 'CategoriasController::crear', ['as' => 'categorias.crear']);

service('auth')->routes($routes);
