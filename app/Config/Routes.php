<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index', ['filter' => 'auth']);

//Rutas para categorías
$routes->group('categorias', ['filter' => 'rol:administrador'], static function ($routes) {
    $routes->get('', 'CategoriasController::index', ['as' => 'categorias.index']);
    $routes->get('nueva', 'CategoriasController::nueva', ['as' => 'categorias.nueva']);
    $routes->post('', 'CategoriasController::crear', ['as' => 'categorias.crear']);
    $routes->get('(:num)/editar', 'CategoriasController::editar/$1', ['as' => 'categorias.editar']);
    $routes->post('(:num)', 'CategoriasController::actualizar/$1', ['as' => 'categorias.actualizar']);
    $routes->post('(:num)/eliminar', 'CategoriasController::eliminar/$1', ['as' => 'categorias.eliminar']);
});

service('auth')->routes($routes);
