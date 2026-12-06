<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

//Rutas para categorías
$routes->get('categorias', 'CategoriasController::index', ['as' => 'categorias.index']);
$routes->get('categorias/nueva', 'CategoriasController::nueva', ['as' => 'categorias.nueva']);
$routes->post('categorias', 'CategoriasController::crear', ['as' => 'categorias.crear']);
$routes->get('categorias/([0-9]{1,9})/editar', 'CategoriasController::editar/$1', ['as' => 'categorias.editar']);
$routes->post('categorias/([0-9]{1,9})', 'CategoriasController::actualizar/$1', ['as' => 'categorias.actualizar']);
$routes->post('categorias/([0-9]{1,9})/eliminar', 'CategoriasController::eliminar/$1', ['as' => 'categorias.eliminar']);

//Rutas para equipos
$routes->group('equipos', ['filter' => 'rol:administrador'], static function ($routes) {
    $routes->get('/', 'EquiposController::index', ['as' => 'equipos.index']);
    $routes->get('nuevo', 'EquiposController::nuevo', ['as' => 'equipos.nuevo']);
    $routes->post('/', 'EquiposController::crear', ['as' => 'equipos.crear']);
    $routes->get('(:num)/editar', 'EquiposController::editar/$1', ['as' => 'equipos.editar']);
    $routes->post('(:num)', 'EquiposController::actualizar/$1', ['as' => 'equipos.actualizar']);
    $routes->post('(:num)/eliminar', 'EquiposController::eliminar/$1', ['as' => 'equipos.eliminar']);
    $routes->get('(:num)/imagenes', 'EquipoImagenesController::index/$1', ['as' => 'equipos.imagenes']);
    $routes->post('(:num)/imagenes', 'EquipoImagenesController::subir/$1', ['as' => 'equipos.imagenes.subir']);
});

//Rutas para imágenes de equipos
$routes->group('imagenes', ['filter' => 'rol:administrador'], static function ($routes) {
    $routes->get('(:num)', 'EquipoImagenesController::ver/$1', ['as' => 'imagenes.ver']);
    $routes->post('(:num)/eliminar', 'EquipoImagenesController::eliminar/$1', ['as' => 'imagenes.eliminar']);
});

service('auth')->routes($routes);
