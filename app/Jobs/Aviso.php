<?php

namespace App\Jobs;

use CodeIgniter\Queue\BaseJob;

class Aviso extends BaseJob
{
    // Cuántas veces se intenta si falla
    protected int $tries = 3;

    // No hay servidor de correo, así que el aviso se escribe en el log
    public function process()
    {
        log_message('info', 'AVISO: ' . $this->data['mensaje']);
    }
}