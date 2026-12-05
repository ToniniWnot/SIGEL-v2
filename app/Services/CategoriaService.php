<?php

namespace App\Services;

use App\Models\CategoriaModel;

class CategoriaService
{
    // Devuelve null si se eliminó, o el mensaje de error
    public function eliminar(int $id): ?string
    {
        $db = db_connect();
        // Si una consulta falla, se lanza la excepción y se deshace todo
        $db->transException(true)->transStart();

        // FOR UPDATE bloquea la fila mientras se revisa y se elimina
        $categoria = $db->query(
            'SELECT id FROM categorias WHERE id = ? AND eliminado_en IS NULL FOR UPDATE',
            [$id]
        )->getRow();

        $error = null;

        if ($categoria === null) {
            $error = 'La categoría no existe.';
        } elseif ($this->tieneEquipos($id)) {
            $error = 'No se puede eliminar: la categoría todavía tiene equipos.';
        } else {
            model(CategoriaModel::class)->delete($id);
        }

        $db->transComplete();

        return $error;
    }

    // Cuenta solo los equipos que no están eliminados
    private function tieneEquipos(int $id): bool
    {
        return db_connect()->table('equipos')
            ->where('categoria_id', $id)
            ->where('eliminado_en', null)
            ->countAllResults() > 0;
    }
}