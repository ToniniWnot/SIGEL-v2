<?php

namespace App\Controllers;

use App\Models\EquipoModel;
use App\Models\CategoriaModel;
use App\Models\ProveedorModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Exceptions\PageNotFoundException;

class EquiposController extends BaseController
{
    // Lista los equipos con búsqueda y paginación
    public function index(): string
    {
        // La URL la puede cambiar cualquiera: solo se acepta texto
        $buscar = $this->request->getGet('buscar');
        $buscar = is_string($buscar) ? trim($buscar) : '';

        // Cuántos por página: el filtro ya dejó un valor válido en la cookie
        $porPagina = (int) $this->request->getCookie('per_page_equipos');

        $modelo = model(EquipoModel::class);

        return view('equipos/index', [
            'equipos'   => $modelo->conCategoria($buscar, $porPagina),
            'paginador' => $modelo->pager,
            'buscar'    => $buscar,
            'porPagina' => $porPagina,
        ]);
    }

    // Muestra el formulario vacío
    public function nuevo(): string
    {
        $vacio = [
            'codigo' => '', 'nombre' => '', 'categoria_id' => '', 'proveedor_id' => '', 'estado' => 'disponible',
        ];

        return $this->vistaFormulario('Nuevo equipo', url_to('equipos.crear'), $vacio);
    }

    // Arma el formulario de crear y de editar
    private function vistaFormulario(string $titulo, string $accion, array $equipo): string
    {
        return view('equipos/formulario', [
            'titulo'      => $titulo,
            'accion'      => $accion,
            // Si hubo errores, vuelve lo que se había escrito
            'equipo'      => session('anterior') ?? $equipo,
            'errores'     => session('errores') ?? [],
            'categorias'  => model(CategoriaModel::class)->ordenadas(),
            'proveedores' => model(ProveedorModel::class)->ordenados(),
        ]);
    }

    // Recibe el formulario, valida y guarda
    public function crear(): RedirectResponse
    {
        $datos = $this->datosFormulario();

        if (! $this->validateData($datos, 'equipo')) {
            return redirect()->route('equipos.nuevo')
                ->with('errores', $this->validator->getErrors())
                ->with('anterior', $datos);
        }

        if (! $this->estanActivos($datos)) {
            return redirect()->route('equipos.nuevo')
                ->with('error', 'La categoría o el proveedor ya no están disponibles.')
                ->with('anterior', $datos);
        }

        model(EquipoModel::class)->insert($datos);

        return redirect()->route('equipos.index')->with('mensaje', 'Equipo creado.');
    }

    // Toma solo los campos esperados y solo si son texto
    private function datosFormulario(): array
    {
        // Sin proveedor, el campo llega vacío y se guarda como null
        $proveedor = $this->textoDelFormulario('proveedor_id');
        if ($proveedor === '') {
            $proveedor = null;
        }

        return [
            // El código siempre se guarda en mayúsculas
            'codigo'       => strtoupper($this->textoDelFormulario('codigo')),
            'nombre'       => $this->textoDelFormulario('nombre'),
            'categoria_id' => $this->textoDelFormulario('categoria_id'),
            'proveedor_id' => $proveedor,
            'estado'       => $this->textoDelFormulario('estado'),
        ];
    }


    // Devuelve el campo sin espacios, o vacío si no llegó como texto
    private function textoDelFormulario(string $campo): string
    {
        $valor = $this->request->getPost($campo);

        if (is_string($valor)) {
            return trim($valor);
        }

        return '';
    }

    // Muestra el formulario con los datos actuales
    public function editar(int $id): string
    {
        $equipo = $this->buscarOFallar($id);

        return $this->vistaFormulario('Editar equipo', url_to('equipos.actualizar', $id), $equipo);
    }

    // Valida y guarda los cambios
    public function actualizar(int $id): RedirectResponse
    {
        $this->buscarOFallar($id);
        $datos = $this->datosFormulario();

        // El id sale de la ruta, nunca del formulario
        if (! $this->validateData($datos + ['id' => $id], 'equipo')) {
            return redirect()->route('equipos.editar', [$id])
                ->with('errores', $this->validator->getErrors())
                ->with('anterior', $datos);
        }

        if (! $this->estanActivos($datos)) {
            return redirect()->route('equipos.editar', [$id])
                ->with('error', 'La categoría o el proveedor ya no están disponibles.')
                ->with('anterior', $datos);
        }

        model(EquipoModel::class)->update($id, $datos);

        return redirect()->route('equipos.index')->with('mensaje', 'Equipo actualizado.');
    }

    // Elimina el equipo si no está en un préstamo sin terminar
    public function eliminar(int $id): RedirectResponse
    {
        // Responde 404 si no existe o ya está eliminado
        $this->buscarOFallar($id);

        $modelo = model(EquipoModel::class);

        if ($modelo->estaEnPrestamo($id)) {
            return redirect()->route('equipos.index')
                ->with('error', 'No se puede eliminar: el equipo está en un préstamo sin terminar.');
        }

        $modelo->delete($id);

        return redirect()->route('equipos.index')->with('mensaje', 'Equipo eliminado.');
    }

    // Responde 404 si no existe o está eliminado
    private function buscarOFallar(int $id): array
    {
        $equipo = model(EquipoModel::class)->find($id);

        if ($equipo === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $equipo;
    }

    // find() no devuelve los eliminados: así se rechaza un formulario manipulado
    private function estanActivos(array $datos): bool
    {
        if (model(CategoriaModel::class)->find($datos['categoria_id']) === null) {
            return false;
        }

        // El proveedor es opcional
        if ($datos['proveedor_id'] === null) {
            return true;
        }

        return model(ProveedorModel::class)->find($datos['proveedor_id']) !== null;
    }

}