<?php

namespace App\Models;

use CodeIgniter\Model;

class EquipoModel extends Model
{
    protected $table      = 'equipos';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    //Campos que se pueden guardar desde el formulario
    protected $allowedFields = ['categoria_id', 'proveedor_id', 'codigo', 'nombre', 'estado'];

    //Borrado lógico
    protected $useSoftDeletes = true;
    protected $deletedField   = 'eliminado_en';
}