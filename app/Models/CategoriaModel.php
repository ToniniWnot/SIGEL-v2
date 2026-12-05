<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoriaModel extends Model
{
    protected $table = 'categorias';
    protected $returnType = 'array';

    //Solo estos campos se pueden insertar o actualizar
    protected $allowedFields = ['nombre', 'dias_max_prestamo'];

    //Activar borrado lógico
    protected $useSoftDeletes = true;
    protected $deletedField = 'eliminado_en';
}