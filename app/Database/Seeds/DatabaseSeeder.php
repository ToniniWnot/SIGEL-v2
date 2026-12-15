<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Carga todos los datos iniciales en el orden correcto
    public function run()
    {
        $this->call('RolesSeeder');
        $this->call('ConfiguracionSeeder');
        // Los usuarios necesitan que los roles ya existan
        $this->call('UsuariosSeeder');
        $this->call('CatalogoSeeder');
        $this->call('PrestamosSeeder');
    }
}
