<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    // Corre antes del controlador
    public function before(RequestInterface $request, $arguments = null)
    {
        // Si no inicia sesión el usuario, lo mandamos al login
        if (! auth()->loggedIn()) {
            return redirect()->route('login');
        }
    }

    // Corre despues del controlador, aqui no hacemos nada
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {
        
    }
}