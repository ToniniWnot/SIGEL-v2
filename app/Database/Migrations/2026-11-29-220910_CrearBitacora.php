<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CrearBitacora extends Migration
{
    // Crea el registro histórico de cambios, solo se inserta
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            // NULL cuando la acción la hace el sistema, como una tarea programada
            'usuario_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            // crear, editar o eliminar
            'accion' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            // Qué se modificó y cuál registro
            'entidad' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'entidad_id' => [
                'type' => 'INT',
            ],
            // Datos en formato JSON
            'valores_antes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'valores_despues' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            // 45 caracteres alcanzan para una dirección IPv6
            'ip' => [
                'type'       => 'VARCHAR',
                'constraint' => 45,
                'null'       => true,
            ],
            'creado_en' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('bitacora');
    }

    // Deshace lo que hizo up()
    public function down()
    {
        $this->forge->dropTable('bitacora');    
    }
}
