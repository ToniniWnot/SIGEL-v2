<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CrearCategorias extends Migration
{
    // Crear la tabla de categorías
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'nombre' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
            ],
            // Limita cuántos días puede durar un préstamo
            'dias_max_prestamo' => [
                'type'    => 'INT',
                'default' => 7,
            ],
            // Borrado lógico: NULL significa que sigue activa
            'eliminado_en' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('nombre');
        $this->forge->createTable('categorias');
    }

    // Deshace lo que hizo up()
    public function down()
    {
        $this->forge->dropTable('categorias');
    }
}
