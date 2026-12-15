<?php

namespace App\Commands;

use App\Models\PrestamoModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class PrestamosVencidos extends BaseCommand
{
    protected $group       = 'SIGEL';
    protected $name        = 'prestamos:vencidos';
    protected $description = 'Pone en la cola un aviso por cada préstamo vencido.';

    public function run(array $params)
    {
        $vencidos = model(PrestamoModel::class)->vencidos(date('Y-m-d H:i:s'));

        foreach ($vencidos as $prestamo) {
            service('queue')->push('avisos', 'aviso', [
                'mensaje' => 'Préstamo #' . $prestamo['id'] . ' de ' . $prestamo['profesor']
                    . ' venció el ' . date('d/m/Y H:i', strtotime($prestamo['fecha_fin'])) . '.',
            ]);
        }

        CLI::write('Préstamos vencidos: ' . count($vencidos), 'green');
    }
}