<?php

namespace App\Services;

use App\Models\EquipoModel;
use App\Models\PrestamoModel;

class CalendarioService
{
    // Arma la semana de la fecha dada: los 7 días y una fila por equipo
    public function semana(string $fecha, int $categoriaId = 0): array
    {
        $lunes = strtotime('monday this week', strtotime($fecha) ?: time());
        $dias  = [];

        for ($i = 0; $i < 7; $i++) {
            $dias[] = date('Y-m-d', strtotime("+$i days", $lunes));
        }

        // Las reservas se leen una sola vez para toda la semana
        $reservas = model(PrestamoModel::class)->reservasEntre($dias[0] . ' 00:00:00', $dias[6] . ' 23:59:59');
        $filas    = [];

        foreach (model(EquipoModel::class)->paraCalendario($categoriaId) as $equipo) {
            $celdas = [];

            foreach ($dias as $dia) {
                $celdas[$dia] = $this->estadoDelDia($equipo, $dia, $reservas);
            }

            $filas[] = ['equipo' => $equipo, 'celdas' => $celdas];
        }

        return ['dias' => $dias, 'filas' => $filas];
    }

    // Dice cómo está un equipo en un día
    private function estadoDelDia(array $equipo, string $dia, array $reservas): string
    {
        if ($equipo['estado'] !== 'disponible') {
            return 'no_disponible';
        }

        foreach ($reservas as $reserva) {
            if ((int) $reserva['equipo_id'] === (int) $equipo['id']
                && $reserva['fecha_inicio'] <= $dia . ' 23:59:59'
                && $reserva['fecha_fin'] > $dia . ' 00:00:00') {
                return 'reservado';
            }
        }

        if ($dia < date('Y-m-d')) {
            return 'pasado';
        }

        return 'libre';
    }
}