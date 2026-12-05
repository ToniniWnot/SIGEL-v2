<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

//Rutas para categorías
$routes->group('categorias', ['filter' => 'rol:administrador'], static function ($routes) {
    $routes->get('/', 'CategoriasController::index', ['as' => 'categorias.index']);
    $routes->get('nueva', 'CategoriasController::nueva', ['as' => 'categorias.nueva']);
    $routes->post('/', 'CategoriasController::crear', ['as' => 'categorias.crear']);
    $routes->get('(:num)/editar', 'CategoriasController::editar/$1', ['as' => 'categorias.editar']);
    $routes->post('(:num)', 'CategoriasController::actualizar/$1', ['as' => 'categorias.actualizar']);
    $routes->post('(:num)/eliminar', 'CategoriasController::eliminar/$1', ['as' => 'categorias.eliminar']);
});

//Rutas para equipos
$routes->group('equipos', ['filter' => 'rol:administrador'], static function ($routes) {
    $routes->get('/', 'EquiposController::index', ['as' => 'equipos.index']);
    $routes->get('nuevo', 'EquiposController::nuevo', ['as' => 'equipos.nuevo']);
    $routes->post('/', 'EquiposController::crear', ['as' => 'equipos.crear']);
    $routes->get('(:num)/editar', 'EquiposController::editar/$1', ['as' => 'equipos.editar']);
    $routes->post('(:num)', 'EquiposController::actualizar/$1', ['as' => 'equipos.actualizar']);
    $routes->post('(:num)/eliminar', 'EquiposController::eliminar/$1', ['as' => 'equipos.eliminar']);
});
