<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CrearConfiguracion extends Migration
{
    // Crea la tabla de ajustes del sistema en pares clave y valor
    public function up()
    {
        $this->forge->addField([
            // Nombre del ajuste, por ejemplo max_equipos_prestamo
            'clave' => [
                'type'      => 'VARCHAR',
                'constraint' => 50,
            ],      
            // Se guarda como texto y se convierte al leerlo
            'valor' => [
                'type'      => 'VARCHAR',
                'constraint' => 255,
            ],
        ]);
        $this->forge->addPrimaryKey('clave');
        $this->forge->createTable('configuracion');
    }

    // Deshace lo que hizo up()
    public function down()
    {
        $this->forge->dropTable('configuracion');
    }
}
