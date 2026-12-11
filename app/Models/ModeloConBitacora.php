<?php

namespace App\Models;

use CodeIgniter\Model;

// Los modelos que heredan de este anotan solos en la bitácora
class ModeloConBitacora extends Model
{
    // Cada modelo pone aquí su nombre: categoria, equipo...
    protected string $entidad = '';

    // Cómo estaba el registro antes de cambiarlo
    private ?array $antes = null;

    // Callbacks: qué método se ejecuta antes o después de cada operación
    protected $afterInsert  = ['anotarCreacion'];
    protected $beforeUpdate = ['guardarAntes'];
    protected $afterUpdate  = ['anotarEdicion'];
    protected $beforeDelete = ['guardarAntes'];
    protected $afterDelete  = ['anotarEliminacion'];

    protected function guardarAntes(array $datos): array
    {
        // Al editar y eliminar, el id llega dentro de un arreglo.
        // Se asume un solo id: update($id, ...) y delete($id), como en todo el proyecto
        $this->antes = $this->filaActual((int) $datos['id'][0]);

        return $datos;
    }

    protected function anotarCreacion(array $datos): array
    {
        $id = (int) $datos['id'];
        model(BitacoraModel::class)->registrar('crear', $this->entidad, $id, null, $this->filaActual($id));

        return $datos;
    }

    protected function anotarEdicion(array $datos): array
    {
        $id = (int) $datos['id'][0];
        model(BitacoraModel::class)->registrar('editar', $this->entidad, $id, $this->antes, $this->filaActual($id));

        return $datos;
    }

    protected function anotarEliminacion(array $datos): array
    {
        $id = (int) $datos['id'][0];
        model(BitacoraModel::class)->registrar('eliminar', $this->entidad, $id, $this->antes);

        return $datos;
    }

    // Lee la fila tal como está en la tabla
    private function filaActual(int $id): ?array
    {
        return $this->db->table($this->table)->where($this->primaryKey, $id)->get()->getRowArray();
    }
}