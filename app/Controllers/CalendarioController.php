<?php

namespace App\Controllers;

use App\Models\CategoriaModel;
use App\Services\CalendarioService;

class CalendarioController extends BaseController
{
    // Muestra la disponibilidad de los equipos en una semana
    public function index(): string
    {
        $filtros = [
            'semana'    => $this->textoDeLaUrl('semana'),
            'categoria' => $this->textoDeLaUrl('categoria'),
        ];
        $errorFiltro = '';

        // Si algo viene mal, se muestra la semana actual con todas las categorías
        if (! $this->validateData($filtros, 'filtrosCalendario')) {
            $errorFiltro = 'Los filtros no son válidos.';
            $filtros     = ['semana' => '', 'categoria' => ''];
        }

        // Sin fecha se usa la de hoy
        $fecha = $filtros['semana'];

        if ($fecha === '') {
            $fecha = date('Y-m-d');
        }

        $categoriaId = (int) $filtros['categoria'];
        $matriz      = (new CalendarioService())->semana($fecha, $categoriaId);

        return view('calendario/index', [
            'dias'            => $matriz['dias'],
            'filas'           => $matriz['filas'],
            'categorias'      => model(CategoriaModel::class)->ordenadas(),
            'categoriaId'     => $categoriaId,
            'fecha'           => $fecha,
            'semanaAnterior'  => date('Y-m-d', strtotime($fecha . ' -7 days')),
            'semanaSiguiente' => date('Y-m-d', strtotime($fecha . ' +7 days')),
            'errorFiltro'     => $errorFiltro,
        ]);
    }

    // Devuelve el valor de la URL sin espacios, o vacío si no es texto
    private function textoDeLaUrl(string $campo): string
    {
        $valor = $this->request->getGet($campo);

        if (is_string($valor)) {
            return trim($valor);
        }

        return '';
    }
}