<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CrearRoles extends Migration
{
    // Crear el catálogo de roles, administrador, operador y profesor
    public function up()
    {
        $this->forge->addField([
                'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
                'nombre' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('nombre');
        $this->forge->createTable('roles');
    }

    // Deshace lo que hizo up()
    public function down()
    {
        $this->forge->dropTable('roles');
    }
}
