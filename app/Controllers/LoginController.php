<?php

namespace App\Controllers;

use App\Models\RolModel;
use App\Models\UsuarioModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Shield\Controllers\LoginController as ShieldLogin;

class LoginController extends ShieldLogin
{
    // Intentos fallidos permitidos y minutos que dura el bloqueo
    private int $maxIntentos    = 3;
    private int $minutosBloqueo = 2;

    // Revisa la cuenta antes del inicio de sesión de Shield y cuenta los fallos después
    public function loginAction(): RedirectResponse
    {
        $correo  = $this->request->getPost('email');
        $modelo  = model(UsuarioModel::class);
        $usuario = is_string($correo) && $correo !== '' ? $modelo->findByCredentials(['email' => $correo]) : null;

        if ($usuario !== null) {
            $rol = model(RolModel::class)->find($usuario->rol_id);

            // Los inactivos y los profesores no entran, con el mismo mensaje de siempre
            if (! $usuario->active || $rol['nombre'] === 'profesor') {
                return redirect()->route('login')->withInput()->with('error', lang('Auth.badAttempt'));
            }

            if ((string) $usuario->bloqueado_hasta > date('Y-m-d H:i:s')) {
                return redirect()->route('login')->withInput()
                    ->with('error', 'Cuenta bloqueada por varios intentos fallidos. Espera unos minutos.');
            }
        }

        $respuesta = parent::loginAction();

        if ($usuario !== null) {
            if (auth()->loggedIn()) {
                $modelo->guardarIntentos($usuario->id, 0, null);
            } else {
                $this->contarFallo($usuario->id, (int) $usuario->intentos_fallidos);
            }
        }

        return $respuesta;
    }

    // Suma un intento fallido y bloquea la cuenta al llegar al máximo
    private function contarFallo(int $usuarioId, int $anteriores): void
    {
        $intentos = $anteriores + 1;
        $hasta    = null;

        if ($intentos >= $this->maxIntentos) {
            $intentos = 0;
            $hasta    = date('Y-m-d H:i:s', strtotime("+{$this->minutosBloqueo} minutes"));
        }

        model(UsuarioModel::class)->guardarIntentos($usuarioId, $intentos, $hasta);
    }
}