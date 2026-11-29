<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CrearEquipos extends Migration
{
    // Crear la tabla de equipos del laboratorio
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'categoria_id' => [
                'type' => 'INT',
            ],
            // Opcional: un equipo puede no tener proveedor registrado
            'proveedor_id' => [
                'type' => 'INT',
                'null' => true,
            ],
            'codigo' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'nombre' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            // disponible, mantenimiento o danado (regla #9)
            'estado' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'disponible',
            ],
            // Borrado lógico
            'eliminado_en' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('codigo');
        $this->forge->addForeignKey('categoria_id', 'categorias', 'id');
        $this->forge->addForeignKey('proveedor_id', 'proveedores', 'id');
        $this->forge->createTable('equipos');
    }

    // Deshace lo que hizo up()
    public function down()
    {
        $this->forge->dropTable('equipos');
    }
}
