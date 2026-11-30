<?php

namespace App\Controllers;

use App\Models\CategoriaModel;

class CategoriasController extends BaseController
{
    // Lista las categorías con búsqueda y paginación
    public function index(): string
    {
        // La URL la puede cambiar cualquiera: solo se acepta texto
        $buscar = $this->request->getGet('buscar');
        $buscar = is_string($buscar) ? trim($buscar) : '';

        $modelo = model(CategoriaModel::class);

        if ($buscar !== '') {
            $modelo->like('nombre', $buscar);
        }

        return view('categorias/index', [
            'categorias' => $modelo->orderBy('nombre')->paginate(10),
            'paginador'  => $modelo->pager,
            'buscar'     => $buscar,
        ]);
    }
}