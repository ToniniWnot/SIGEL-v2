<?php

namespace App\Cells;

// Componente reutilizable: una celda del calendario
class CalendarioCell
{
    public function celda(array $datos): string
    {
        return view('calendario/celda', $datos);
    }
}