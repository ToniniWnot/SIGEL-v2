<?php

namespace App\Models;

use CodeIgniter\Model;

class EquipoImagenModel extends Model
{
    protected $table      = 'equipo_imagenes';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    // La ruta es solo el nombre del archivo, no la imagen en sí
    protected $allowedFields = ['equipo_id', 'ruta'];
}