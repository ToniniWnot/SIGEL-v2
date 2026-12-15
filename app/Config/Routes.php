<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index', ['filter' => 'auth']);

//Bitácora, solo para consultar
$routes->get('bitacora', 'BitacoraController::index', ['as' => 'bitacora.index', 'filter' => 'rol:administrador']);

//Calendario: lo consultan el administrador y el operador
$routes->get('calendario', 'CalendarioController::index', ['as' => 'calendario.index', 'filter' => 'rol:administrador,operador']);

//Rutas para categorías
$routes->group('categorias', ['filter' => 'rol:administrador'], static function ($routes) {
    $routes->get('', 'CategoriasController::index', ['as' => 'categorias.index']);
    $routes->get('nueva', 'CategoriasController::nueva', ['as' => 'categorias.nueva']);
    $routes->post('', 'CategoriasController::crear', ['as' => 'categorias.crear']);
    $routes->get('(:num)/editar', 'CategoriasController::editar/$1', ['as' => 'categorias.editar']);
    $routes->post('(:num)', 'CategoriasController::actualizar/$1', ['as' => 'categorias.actualizar']);
    $routes->post('(:num)/eliminar', 'CategoriasController::eliminar/$1', ['as' => 'categorias.eliminar']);
});

//Rutas para equipos e imágenes que también puede consultar el operador
$routes->get('equipos', 'EquiposController::index', ['as' => 'equipos.index', 'filter' => 'rol:administrador,operador']);
$routes->get('equipos/(:num)/imagenes', 'EquipoImagenesController::index/$1', ['as' => 'equipos.imagenes', 'filter' => 'rol:administrador,operador']);
$routes->get('imagenes/(:num)', 'EquipoImagenesController::ver/$1', ['as' => 'imagenes.ver', 'filter' => 'rol:administrador,operador']);

//Rutas para equipos (solo administrador)
$routes->group('equipos', ['filter' => 'rol:administrador'], static function ($routes) {
    $routes->get('nuevo', 'EquiposController::nuevo', ['as' => 'equipos.nuevo']);
    $routes->post('/', 'EquiposController::crear', ['as' => 'equipos.crear']);
    $routes->get('(:num)/editar', 'EquiposController::editar/$1', ['as' => 'equipos.editar']);
    $routes->post('(:num)', 'EquiposController::actualizar/$1', ['as' => 'equipos.actualizar']);
    $routes->post('(:num)/eliminar', 'EquiposController::eliminar/$1', ['as' => 'equipos.eliminar']);
    $routes->post('(:num)/imagenes', 'EquipoImagenesController::subir/$1', ['as' => 'equipos.imagenes.subir']);
});

//Rutas para imágenes de equipos (solo administrador)
$routes->group('imagenes', ['filter' => 'rol:administrador'], static function ($routes) {
    $routes->post('(:num)/eliminar', 'EquipoImagenesController::eliminar/$1', ['as' => 'imagenes.eliminar']);
});

//Rutas para usuarios
$routes->group('usuarios', ['filter' => 'rol:administrador'], static function ($routes) {
    $routes->get('/', 'UsuariosController::index', ['as' => 'usuarios.index']);
    $routes->get('nuevo', 'UsuariosController::nuevo', ['as' => 'usuarios.nuevo']);
    $routes->post('/', 'UsuariosController::crear', ['as' => 'usuarios.crear']);
    $routes->get('(:num)/editar', 'UsuariosController::editar/$1', ['as' => 'usuarios.editar']);
    $routes->post('(:num)', 'UsuariosController::actualizar/$1', ['as' => 'usuarios.actualizar']);
    $routes->post('(:num)/eliminar', 'UsuariosController::eliminar/$1', ['as' => 'usuarios.eliminar']);
});

//Rutas para préstamos solo para el operador
$routes->group('prestamos', ['filter' => 'rol:operador'], static function ($routes) {
    $routes->get('/', 'PrestamosController::index', ['as' => 'prestamos.index']);
    $routes->get('nuevo', 'PrestamosController::nuevo', ['as' => 'prestamos.nuevo']);
    $routes->post('/', 'PrestamosController::crear', ['as' => 'prestamos.crear']);
    $routes->post('(:num)/aprobar', 'PrestamosController::aprobar/$1', ['as' => 'prestamos.aprobar']);
    $routes->post('(:num)/entregar', 'PrestamosController::entregar/$1', ['as' => 'prestamos.entregar']);
    $routes->post('(:num)/cancelar', 'PrestamosController::cancelar/$1', ['as' => 'prestamos.cancelar']);
    $routes->get('(:num)/devolver', 'PrestamosController::devolver/$1', ['as' => 'prestamos.devolver']);
    $routes->post('(:num)/devolver', 'PrestamosController::registrarDevolucion/$1', ['as' => 'prestamos.devolver.guardar']);
});

//Rutas para proveedores
$routes->group('proveedores', ['filter' => 'rol:administrador'], static function ($routes) {
    $routes->get('/', 'ProveedoresController::index', ['as' => 'proveedores.index']);
    $routes->get('nuevo', 'ProveedoresController::nuevo', ['as' => 'proveedores.nuevo']);
    $routes->post('/', 'ProveedoresController::crear', ['as' => 'proveedores.crear']);
    $routes->get('(:num)/editar', 'ProveedoresController::editar/$1', ['as' => 'proveedores.editar']);
    $routes->post('(:num)', 'ProveedoresController::actualizar/$1', ['as' => 'proveedores.actualizar']);
    $routes->post('(:num)/eliminar', 'ProveedoresController::eliminar/$1', ['as' => 'proveedores.eliminar']);
});

//Rutas para reportes
$routes->group('reportes', ['filter' => 'rol:administrador'], static function ($routes) {
    $routes->get('mayor-uso', 'ReportesController::mayorUso', ['as' => 'reportes.uso']);
    $routes->get('mayor-uso/imprimir', 'ReportesController::imprimirMayorUso', ['as' => 'reportes.uso.imprimir']);
    $routes->get('mayor-uso/csv', 'ReportesController::csvMayorUso', ['as' => 'reportes.uso.csv']);
    $routes->get('reservas', 'ReportesController::reservas', ['as' => 'reportes.reservas']);
    $routes->get('reservas/imprimir', 'ReportesController::imprimirReservas', ['as' => 'reportes.reservas.imprimir']);
    $routes->get('reservas/csv', 'ReportesController::csvReservas', ['as' => 'reportes.reservas.csv']);
});

// El inicio de sesión usa nuestro controlador, que agrega el bloqueo por intentos
$routes->get('login', 'LoginController::loginView', ['as' => 'login']);
$routes->post('login', 'LoginController::loginAction');

service('auth')->routes($routes, ['except' => ['login']]);
