<?php

namespace App\Models;

use CodeIgniter\Model;

class PrestamoModel extends Model
{
    protected $table = 'prestamos';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    // El estado no está en la lista al propio, no 
    // se puede mandar desde un formulario
    protected $allowedFields = [
        'usuario_id',
        'operador_id',
        'fecha_inicio',
        'fecha_fin',
    ];
}