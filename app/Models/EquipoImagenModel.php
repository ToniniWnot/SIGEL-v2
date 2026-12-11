<?php

namespace App\Models;

class EquipoImagenModel extends ModeloConBitacora
{
    protected string $entidad = 'equipo_imagen';
    protected $table      = 'equipo_imagenes';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    // La ruta es solo el nombre del archivo, no la imagen en sí
    protected $allowedFields = ['equipo_id', 'ruta'];

    //Las imagenes de un equipo
    public function deEquipo(int $equipoId): array
    {
        return $this->where('equipo_id', $equipoId)->findAll();
    }

    // Cuántas imágenes tiene un equipo
    public function cuantasDe(int $equipoId): int
    {
        return $this->where('equipo_id', $equipoId)->countAllResults();
    }
}