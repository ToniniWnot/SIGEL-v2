<?php

namespace App\Controllers;

use App\Models\CategoriaModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Exceptions\PageNotFoundException;


class CategoriasController extends BaseController
{
    // Lista las categorías con búsqueda y paginación
    public function index(): string
    {
        // La URL la puede cambiar cualquiera: solo se acepta texto
        $buscar = $this->request->getGet('buscar');
        $buscar = is_string($buscar) ? trim($buscar) : '';

        // Cuántos por página: el filtro ya dejó un valor válido en la cookie
        $porPagina = (int) $this->request->getCookie('per_page_categorias');

        $modelo = model(CategoriaModel::class);

        return view('categorias/index', [
            'categorias' => $modelo->buscar($buscar, $porPagina),
            'paginador'  => $modelo->pager,
            'buscar'     => $buscar,
            'porPagina'  => $porPagina,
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

    // Elimina la categoría si no tiene equipos
    public function eliminar(int $id): RedirectResponse
    {
        // Responde 404 si no existe o ya está eliminada
        $this->buscarOFallar($id);

        $modelo = model(CategoriaModel::class);

        if ($modelo->tieneEquipos($id)) {
            return redirect()->route('categorias.index')
                ->with('error', 'No se puede eliminar: la categoría todavía tiene equipos.');
        }

        $modelo->delete($id);

        return redirect()->route('categorias.index')->with('mensaje', 'Categoría eliminada.');
    }

    // Muestra el formulario con los datos actuales
    public function editar(int $id): string
    {
        $categoria = $this->buscarOFallar($id);

        return view('categorias/formulario', [
            'titulo'    => 'Editar categoría',
            'accion'    => url_to('categorias.actualizar', $id),
            'categoria' => session('anterior') ?? $categoria,
            'errores'   => session('errores') ?? [],
        ]);
    }

    // Valida y guarda los cambios
    public function actualizar(int $id): RedirectResponse
    {
        $this->buscarOFallar($id);
        $datos = $this->datosFormulario();

        // El id sale de la ruta, nunca del formulario
        if (! $this->validateData($datos + ['id' => $id], 'categoria')) {
            return redirect()->route('categorias.editar', [$id])
                ->with('errores', $this->validator->getErrors())
                ->with('anterior', $datos);
        }

        model(CategoriaModel::class)->update($id, $datos);

        return redirect()->route('categorias.index')->with('mensaje', 'Categoría actualizada.');
    }

    // Responde 404 si no existe o está eliminada
    private function buscarOFallar(int $id): array
    {
        $categoria = model(CategoriaModel::class)->find($id);

        if ($categoria === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $categoria;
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