<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CatalogoSeeder extends Seeder
{
    // Inserta categorías, proveedores y equipos de ejemplo
    public function run()
    {
        $this->db->table('categorias')->ignore(true)->insertBatch([
            ['nombre' => 'Medición', 'dias_max_prestamo' => 7],
            ['nombre' => 'Cómputo', 'dias_max_prestamo' => 14],
            ['nombre' => 'Audiovisual', 'dias_max_prestamo' => 3],
        ]);

        $this->db->table('proveedores')->ignore(true)->insertBatch([
            ['nombre' => 'Electrónica del Norte', 'correo' => 'ventas@electronica.example', 'telefono' => '2222-1111'],
            ['nombre' => 'Suministros Académicos', 'correo' => 'info@suministros.example', 'telefono' => '2222-2222'],
        ]);

        // Arma un arreglo nombre => id para no depender de números fijos
        $categorias  = array_column($this->db->table('categorias')->get()->getResultArray(), 'id', 'nombre');
        $proveedores = array_column($this->db->table('proveedores')->get()->getResultArray(), 'id', 'nombre');

        $medicion    = $categorias['Medición'];
        $computo     = $categorias['Cómputo'];
        $audiovisual = $categorias['Audiovisual'];
        $electronica = $proveedores['Electrónica del Norte'];
        $suministros = $proveedores['Suministros Académicos'];

        // La cámara queda en mantenimiento para probar que no se pueda prestar
        $this->db->table('equipos')->ignore(true)->insertBatch([
            ['categoria_id' => $medicion, 'proveedor_id' => $electronica, 'codigo' => 'OSC-001', 'nombre' => 'Osciloscopio digital', 'estado' => 'disponible'],
            ['categoria_id' => $medicion, 'proveedor_id' => $electronica, 'codigo' => 'MUL-001', 'nombre' => 'Multímetro Fluke', 'estado' => 'disponible'],
            ['categoria_id' => $computo, 'proveedor_id' => $suministros, 'codigo' => 'LAP-001', 'nombre' => 'Laptop Dell Latitude', 'estado' => 'disponible'],
            ['categoria_id' => $computo, 'proveedor_id' => $suministros, 'codigo' => 'LAP-002', 'nombre' => 'Laptop Lenovo ThinkPad', 'estado' => 'disponible'],
            ['categoria_id' => $audiovisual, 'proveedor_id' => null, 'codigo' => 'PRO-001', 'nombre' => 'Proyector Epson', 'estado' => 'disponible'],
            ['categoria_id' => $audiovisual, 'proveedor_id' => null, 'codigo' => 'CAM-001', 'nombre' => 'Cámara Canon', 'estado' => 'mantenimiento'],
        ]);
    }
}
