<?php

namespace App\Models;

use CodeIgniter\Model;

class ProveedorModel extends Model
{
    protected $table      = 'proveedores';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    //Campos que se pueden guardar desde el formulario
    protected $allowedFields = ['nombre', 'contacto_nombre', 'correo', 'telefono', 'descripcion'];

    //Borrado lógico
    protected $useSoftDeletes = true;
    protected $deletedField   = 'eliminado_en';

    // Los proveedores activos ordenados por nombre, para el select del formulario
    public function ordenados(): array
    {
        return $this->orderBy('nombre')->findAll();
    }
}