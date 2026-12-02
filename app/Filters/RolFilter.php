<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RolFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Si no inició sesión, va al login
        if (! auth()->loggedIn()) {
            return redirect()->route('login');
        }

        // Buscamos el nombre del rol del usuario logueado
        $usuario = auth()->user();
        $rol = db_connect()->table('roles')->where('id', $usuario->rol_id)->get()->getRow();

        // Los roles permitidos vienen de la ruta, roles administrador y operador
        if ($rol === null || ! in_array($rol->nombre, $arguments)) {
            return redirect()->to('/')->with('error', 'No tienes permiso para acceder a esta página.');
        }
    }

    // Corre despues del controlador, aqui no hacemos nada
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {
        
    }
}