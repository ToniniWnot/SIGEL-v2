<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RolesSeeder extends Seeder
{
    // Inserta los tres roles del sistema
    public function run()
    {
        $roles = [
            ['nombre' => 'administrador'],
            ['nombre' => 'operador'],
            ['nombre' => 'profesor'],
        ];

        // ignore, si el rol ya existe se omite, así se puede repetir
        $this->db->table('roles')->ignore(true)->insertBatch($roles);
    }
}
