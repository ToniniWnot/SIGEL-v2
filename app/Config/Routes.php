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
$routes->get('equipos', 'EquiposController::index', ['as' => 'equipos.index']);
$routes->get('equipos/nuevo', 'EquiposController::nuevo', ['as' => 'equipos.nuevo']);
$routes->post('equipos', 'EquiposController::crear', ['as' => 'equipos.crear']);
$routes->get('equipos/([0-9]{1,9})/editar', 'EquiposController::editar/$1', ['as' => 'equipos.editar']);
$routes->post('equipos/([0-9]{1,9})', 'EquiposController::actualizar/$1', ['as' => 'equipos.actualizar']);
$routes->post('equipos/([0-9]{1,9})/eliminar', 'EquiposController::eliminar/$1', ['as' => 'equipos.eliminar']);
$routes->get('equipos/([0-9]{1,9})/imagenes', 'EquipoImagenesController::index/$1', ['as' => 'equipos.imagenes']);
$routes->post('equipos/([0-9]{1,9})/imagenes', 'EquipoImagenesController::subir/$1', ['as' => 'equipos.imagenes.subir']);
$routes->get('imagenes/([0-9]{1,9})', 'EquipoImagenesController::ver/$1', ['as' => 'imagenes.ver']);
$routes->post('imagenes/([0-9]{1,9})/eliminar', 'EquipoImagenesController::eliminar/$1', ['as' => 'imagenes.eliminar']);

service('auth')->routes($routes);
