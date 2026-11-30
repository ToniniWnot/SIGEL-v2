<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ConfiguracionSeeder extends Seeder
{
    // Inserta los valores iniciales de configuración
    public function run()
    {
        $ajustes = [
            // Regla #11, máximo de equipos por préstamo
            ['clave' => 'max_equipos_prestamo', 'valor' => '5'],
        ];

        // Si la clave ya existe se conserva el valor que tenga
        $this->db->table('configuracion')->ignore(true)->insertBatch($ajustes);
    }
}
