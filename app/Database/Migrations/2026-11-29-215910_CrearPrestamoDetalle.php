<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CrearPrestamoDetalle extends Migration
{
    // Crea la tabla con los equipos que incluye cada préstamo
    public function up()
    {
        $this->forge->addField([
            'prestamo_id' => [
                'type' => 'INT',
            ],
            'equipo_id' => [
                'type' => 'INT',
            ],
            // NULL mientras el equipo no se haya devuelto
            'fecha_devolucion' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            // Regla #9: bueno o danado, se llena al devolver
            'condicion_devolucion' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => true,
            ],
        ]);

        // Llave compuesta: un equipo no se repite en el mismo préstamo
        $this->forge->addPrimaryKey(['prestamo_id', 'equipo_id']);
        $this->forge->addForeignKey('prestamo_id', 'prestamos', 'id');
        $this->forge->addForeignKey('equipo_id', 'equipos', 'id');
        $this->forge->createTable('prestamo_detalle');
    }

    // Deshace lo que hizo up()
    public function down()
    {
        $this->forge->dropTable('prestamo_detalle');
    }
}
