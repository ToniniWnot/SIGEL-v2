<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PrestamosSeeder extends Seeder
{
    // Préstamos de ejemplo en todos los estados, con fechas según el día de hoy
    public function run()
    {
        // Si ya hay préstamos no se agregan otros
        if ($this->db->table('prestamos')->countAllResults() > 0) {
            return;
        }

        $equipos    = array_column($this->db->table('equipos')->get()->getResultArray(), 'id', 'codigo');
        $profesores = $this->usuariosDelRol('profesor');
        $operadorId = $this->usuariosDelRol('operador')[0];

        // Profesor, estado, días desde hoy del inicio y del fin, y equipos
        $prestamos = [
            [0, 'devuelto', -20, -18, ['OSC-001']],
            [1, 'devuelto', -14, -10, ['LAP-001', 'LAP-002']],
            [1, 'devuelto', -9, -7, ['OSC-001']],
            [0, 'cancelado', -6, -5, ['PRO-001']],
            [0, 'entregado', -1, 2, ['MUL-001']],
            [1, 'aprobado', 2, 4, ['LAP-001']],
            [0, 'solicitado', 3, 4, ['OSC-001', 'PRO-001']],
        ];

        foreach ($prestamos as [$profesor, $estado, $inicio, $fin, $codigos]) {
            $this->db->table('prestamos')->insert([
                'usuario_id'   => $profesores[$profesor],
                'operador_id'  => $operadorId,
                'estado'       => $estado,
                'fecha_inicio' => $this->fecha($inicio, '08:00'),
                'fecha_fin'    => $this->fecha($fin, '17:00'),
            ]);
            $prestamoId = $this->db->insertID();

            foreach ($codigos as $codigo) {
                $detalle = ['prestamo_id' => $prestamoId, 'equipo_id' => $equipos[$codigo]];

                if ($estado === 'devuelto') {
                    $detalle['fecha_devolucion']     = $this->fecha($fin, '17:00');
                    $detalle['condicion_devolucion'] = 'bueno';
                }

                $this->db->table('prestamo_detalle')->insert($detalle);
            }
        }
    }

    // Ids de los usuarios que tienen ese rol
    private function usuariosDelRol(string $rol): array
    {
        $filas = $this->db->table('users')
            ->select('users.id')
            ->join('roles', 'roles.id = users.rol_id')
            ->where('roles.nombre', $rol)
            ->orderBy('users.id')
            ->get()
            ->getResultArray();

        return array_column($filas, 'id');
    }

    // Fecha contada desde hoy, con la hora indicada
    private function fecha(int $dias, string $hora): string
    {
        return date('Y-m-d', strtotime("$dias days")) . " $hora:00";
    }
}