<?php

namespace App\Controllers;

use App\Models\EquipoModel;

class EquiposController extends BaseController
{
    // Lista los equipos con búsqueda y paginación
    public function index(): string
    {
        // La URL la puede cambiar cualquiera: solo se acepta texto
        $buscar = $this->request->getGet('buscar');
        $buscar = is_string($buscar) ? trim($buscar) : '';

        $modelo = model(EquipoModel::class);

        // Un solo join trae categoría y proveedor, así no se hace una consulta por equipo
        $modelo->select('equipos.*, categorias.nombre AS categoria, proveedores.nombre AS proveedor');
        $modelo->join('categorias', 'categorias.id = equipos.categoria_id');
        $modelo->join('proveedores', 'proveedores.id = equipos.proveedor_id', 'left');

        // Busca por código, nombre o categoría
        if ($buscar !== '') {
            $modelo->groupStart()
                ->like('equipos.codigo', $buscar)
                ->orLike('equipos.nombre', $buscar)
                ->orLike('categorias.nombre', $buscar)
                ->groupEnd();
        }

        return view('equipos/index', [
            'equipos'   => $modelo->orderBy('equipos.codigo')->paginate(10),
            'paginador' => $modelo->pager,
            'buscar'    => $buscar,
        ]);
    }
}