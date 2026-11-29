<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CrearPrestamos extends Migration
{
    // Crea la tabla de préstamos
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            // Profesor que recibe los equipos
            'usuario_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            // Quien registra el préstamo
            'operador_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            // solicitado, aprobado, entregado, devuelto o cancelado
            'estado' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'solicitado',
            ],
            'fecha_inicio' => [
                'type' => 'DATETIME',
            ],
            'fecha_fin' => [
                'type' => 'DATETIME',
            ],
            // La base pone la fecha de registro
            'creado_en' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('usuario_id', 'users', 'id');
        $this->forge->addForeignKey('operador_id', 'users', 'id');
        $this->forge->createTable('prestamos');
    }

    // Deshace lo que hizo up()
    public function down()
    {
        $this->forge->dropTable('prestamos');
    }
}
