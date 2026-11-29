<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AgregarCamposUsuarios extends Migration
{
    // Agrega a la tabla de Shield los datos propios de SIGEL
    public function up()
    {
        $this->forge->addColumn('users', [
            'rol_id' => [
                'type' => 'INT',
                'null' => false,
            ],
            'nombre' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
            ],
            // Bloqueo por intentos fallidos
            'intentos_fallidos' => [
                'type'    => 'INT',
                'default' => 0,
                'null'    => false,
            ],
            'bloqueado_hasta' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addForeignKey('rol_id', 'roles', 'id');
        $this->forge->processIndexes('users');
    }

    // Quita solo lo que agregó up() y la tabla de Shield se queda
    public function down()
    {
        $this->forge->dropForeignKey('users', 'users_rol_id_foreign');
        $this->forge->dropColumn('users', ['rol_id', 'nombre', 'intentos_fallidos', 'bloqueado_hasta']);
    }
}
