<?php

namespace App\Models;

use CodeIgniter\Model;

class RolModel extends Model
{
    protected $table      = 'roles';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    // Los roles no se crean ni se editan desde la aplicación
    protected $allowedFields = [];

    // Los roles ordenados por id, para el select del formulario
    public function ordenados(): array
    {
        return $this->orderBy('id')->findAll();
    }

    // Dice si el rol es profesor (los profesores no llevan contraseña)
    public function esProfesor(int $id): bool
    {
        $rol = $this->find($id);

        if ($rol === null) {
            return false;
        }

        return $rol['nombre'] === 'profesor';
    }
}