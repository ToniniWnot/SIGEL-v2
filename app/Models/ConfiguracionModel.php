<?php

namespace App\Models;

use CodeIgniter\Model;

class ConfiguracionModel extends Model
{
    protected $table      = 'configuracion';
    protected $primaryKey = 'clave';
    protected $returnType = 'array';

    // Máximo de equipos que puede llevar un préstamo (regla 11)
    public function maxEquiposPrestamo(): int
    {
        $fila = $this->find('max_equipos_prestamo');

        // Sin la fila no se presta nada: mejor rechazar que no tener límite
        if ($fila === null) {
            return 0;
        }

        return (int) $fila['valor'];
    }
}