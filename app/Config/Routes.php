<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('categorias', 'CategoriasController::index', ['as' => 'categorias.index']);
$routes->get('categorias/nueva', 'CategoriasController::nueva', ['as' => 'categorias.nueva']);
$routes->post('categorias', 'CategoriasController::crear', ['as' => 'categorias.crear']);
$routes->get('categorias/([0-9]{1,9})/editar', 'CategoriasController::editar/$1', ['as' => 'categorias.editar']);
$routes->post('categorias/([0-9]{1,9})', 'CategoriasController::actualizar/$1', ['as' => 'categorias.actualizar']);

service('auth')->routes($routes);
