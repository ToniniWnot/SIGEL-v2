<?php

namespace App\Controllers;

use App\Models\BitacoraModel;

class BitacoraController extends BaseController
{
    // Muestra los movimientos, del más nuevo al más viejo
    public function index(): string
    {
        $filtros = [
            'entidad' => $this->textoDeLaUrl('entidad'),
            'accion'  => $this->textoDeLaUrl('accion'),
            'usuario' => $this->textoDeLaUrl('usuario'),
            'desde'   => $this->textoDeLaUrl('desde'),
            'hasta'   => $this->textoDeLaUrl('hasta'),
        ];
        $errorFiltro = '';

        // Si un filtro es inválido, no se usa ninguno y se avisa
        if (! $this->validateData($filtros, 'filtrosBitacora') || $this->fechasAlReves($filtros)) {
            $errorFiltro = 'Los filtros no son válidos.';
            $filtros     = ['entidad' => '', 'accion' => '', 'usuario' => '', 'desde' => '', 'hasta' => ''];
        }

        // Cuántos por página: el filtro ya dejó un valor válido en la cookie
        $porPagina = (int) $this->request->getCookie('per_page_bitacora');

        $modelo = model(BitacoraModel::class);

        return view('bitacora/index', [
            'movimientos' => $modelo->buscar($filtros, $porPagina),
            'paginador'   => $modelo->pager,
            'usuarios'    => $modelo->usuariosConMovimientos(),
            'filtros'     => $filtros,
            'errorFiltro' => $errorFiltro,
            'porPagina'   => $porPagina,
        ]);
    }
    
    // "Desde" no puede ser una fecha posterior a "hasta"
    private function fechasAlReves(array $filtros): bool
    {
        if ($filtros['desde'] === '' || $filtros['hasta'] === '') {
            return false;
        }

        return $filtros['desde'] > $filtros['hasta'];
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