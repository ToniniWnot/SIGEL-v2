<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class SesionFilter implements FilterInterface
{
    // Segundos sin actividad que cierran la sesión (30 minutos)
    private int $limite = 1800;

    public function before(RequestInterface $request, $arguments = null)
    {
        if (! auth()->loggedIn()) {
            session()->remove('ultima_actividad');

            return;
        }

        // Un usuario desactivado pierde la sesión de inmediato
        if (! auth()->user()->active) {
            auth()->logout();

            return redirect()->route('login')->with('error', 'Tu cuenta fue desactivada.');
        }

        $ultima = session('ultima_actividad');

        // Con "Recordarme" la sesión no vence por inactividad
        $recuerda = $request->getCookie('remember') !== null;

        if (! $recuerda && $ultima !== null && time() - $ultima > $this->limite) {
            session()->remove('ultima_actividad');
            auth()->logout();

            return redirect()->route('login')->with('error', 'Tu sesión venció por inactividad.');
        }

        session()->set('ultima_actividad', time());
    }

    // Corre después del controlador, aquí no hacemos nada
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}