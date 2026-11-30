<?php

namespace App\Controllers;

use App\Models\CategoriaModel;
use CodeIgniter\HTTP\RedirectResponse;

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

    // Muestra el formulario vacío
    public function nueva(): string
    {
        return view('categorias/formulario', [
            'titulo' => 'Nueva categoría',
            'accion' => url_to('categorias.crear'),
            // Si hubo errores, vuelve lo que se había escrito
            'categoria' => session('anterior') ?? ['nombre' => '', 'dias_max_prestamo' => 7],
            'errores'   => session('errores') ?? [],
        ]);
    }

    // Recibe el formulario, valida y guarda
    public function crear(): RedirectResponse
    {
        $datos = $this->datosFormulario();

        if (! $this->validateData($datos, 'categoria')) {
            return redirect()->route('categorias.nueva')
                ->with('errores', $this->validator->getErrors())
                ->with('anterior', $datos);
        }

        model(CategoriaModel::class)->insert($this->validator->getValidated());

        return redirect()->route('categorias.index')->with('mensaje', 'Categoría creada.');
    }

    // Toma solo los campos esperados y solo si son texto
    private function datosFormulario(): array
    {
        $nombre = $this->request->getPost('nombre');
        $dias   = $this->request->getPost('dias_max_prestamo');

        return [
            'nombre'            => is_string($nombre) ? trim($nombre) : '',
            'dias_max_prestamo' => is_string($dias) ? trim($dias) : '',
        ];
    }
}