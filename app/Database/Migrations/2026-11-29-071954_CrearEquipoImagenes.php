<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CrearEquipoImagenes extends Migration
{
    // Crear la tabla de imágenes de equipos, un equipo puede tener varias imágenes
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'equipo_id' => [
                'type' => 'INT',
            ],
            // Nombre del archivo, no la imagen en sí
            'ruta' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('equipo_id', 'equipos', 'id');
        $this->forge->createTable('equipo_imagenes');
    }

    public function down()
    {
        $this->forge->dropTable('equipo_imagenes');
    }
}
