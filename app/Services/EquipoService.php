<?php

namespace App\Services;

use App\Models\EquipoModel;

class EquipoService
{
    // Devuelve null si se eliminó, o el mensaje de error
    public function eliminar(int $id): ?string
    {
        $db = db_connect();
        // Si una consulta falla, se lanza la excepción y se deshace todo
        $db->transException(true)->transStart();

        // FOR UPDATE bloquea la fila mientras se revisa y se elimina
        $equipo = $db->query(
            'SELECT id FROM equipos WHERE id = ? AND eliminado_en IS NULL FOR UPDATE',
            [$id]
        )->getRow();

        $error = null;

        if ($equipo === null) {
            $error = 'El equipo no existe.';
        } elseif ($this->estaEnPrestamo($id)) {
            $error = 'No se puede eliminar: el equipo está en un préstamo sin terminar.';
        } else {
            model(EquipoModel::class)->delete($id);
        }

        $db->transComplete();

        return $error;
    }

    // Un préstamo sin terminar es cualquiera que no esté devuelto ni cancelado
    private function estaEnPrestamo(int $id): bool
    {
        return db_connect()->table('prestamo_detalle')
            ->join('prestamos', 'prestamos.id = prestamo_detalle.prestamo_id')
            ->where('prestamo_detalle.equipo_id', $id)
            ->whereNotIn('prestamos.estado', ['devuelto', 'cancelado'])
            ->countAllResults() > 0;
    }
}