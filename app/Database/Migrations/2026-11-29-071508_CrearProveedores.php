<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CrearProveedores extends Migration
{
    // Crear la tabla de proveedores de equipos
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'nombre' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            // Información de contacto
            'contacto_nombre' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'correo' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'telefono' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
            ],
            // Información general, texto libre
            'descripcion' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            // Borrado lógico
            'eliminado_en' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('nombre');
        $this->forge->createTable('proveedores');
    }

    // Deshace lo que hizo up()
    public function down()
    {
        $this->forge->dropTable('proveedores');
    }
}
