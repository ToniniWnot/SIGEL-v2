<?php

namespace App\Controllers;

use App\Models\EquipoModel;
use App\Models\PrestamoModel;
use App\Models\UsuarioModel;

class PrestamosController extends BaseController
{
    // Lista los préstamos con búsqueda y paginación
    public function index(): string
    {
        // La URL la puede cambiar cualquiera, solo aceptará texto
        $buscar = $this->request->getGet('buscar');
        $buscar = is_string($buscar) ? trim($buscar) : '';

        $modelo = model(PrestamoModel::class);

        return view('prestamos/index', [
            'prestamos' => $modelo->lista($buscar),
            'paginador' => $modelo->pager,
            'buscar'    => $buscar,
        ]);
    }

    // Muestra el formulario vacío
    public function nuevo(): string
    {
        $vacio = [
            'profesor_id' => '', 'fecha_inicio' => '', 'fecha_fin' => '', 'equipos' => [],
        ];

        return view('prestamos/formulario', [
            // Si hubo errores, regresa lo que se había escrito
            'prestamo'   => session('anterior') ?? $vacio,
            'errores'    => session('errores') ?? [],
            'profesores' => model(UsuarioModel::class)->profesores(),
            'equipos'    => model(EquipoModel::class)->disponibles(),
        ]);
    }
}