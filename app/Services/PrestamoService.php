<?php 

namespace App\Services;

use App\Models\UsuarioModel;

class PrestamoService
{
    // Revisa el profesor y las fechas, devuelve null si están bien o el mensaje de error
    private function revisarDatos(array $datos): ?string {
        $profesores = model(UsuarioModel::class)->profesores();

        if (! in_array($datos['profesor_id'], array_column($profesores, 'id'))) {
            return 'El profesor elegido no es válido.';
        }

        $inicio = strtotime($datos['fecha_inicio']);
        $fin = strtotime($datos['fecha_fin']);

        if ($fin <= $inicio) {
            return 'La devolución debe ser después del inicio.';
        }

        // 'today' me indica que es el dia de hoy a las 00:00
        if ($inicio < strtotime('today')) {
            return 'El préstamo no puede empezar en un día que ya pasó.';
        }

        return null;
    }
}