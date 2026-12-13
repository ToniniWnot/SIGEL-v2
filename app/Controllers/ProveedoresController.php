<?php

namespace App\Controllers;

use App\Models\ProveedorModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProveedoresController extends BaseController
{
    // Lista los proveedores con búsqueda y paginación
    public function index(): string
    {
        // La URL la puede cambiar cualquiera: solo se acepta texto
        $buscar = $this->request->getGet('buscar');
        $buscar = is_string($buscar) ? trim($buscar) : '';

        // Cuántos por página: el filtro ya dejó un valor válido en la cookie
        $porPagina = (int) $this->request->getCookie('per_page_proveedores');

        $modelo = model(ProveedorModel::class);

        return view('proveedores/index', [
            'proveedores' => $modelo->buscar($buscar, $porPagina),
            'paginador'   => $modelo->pager,
            'buscar'      => $buscar,
            'porPagina'   => $porPagina,
        ]);
    }

    // Muestra el formulario vacío
    public function nuevo(): string
    {
        $vacio = [
            'nombre' => '', 'contacto_nombre' => '', 'correo' => '', 'telefono' => '', 'descripcion' => '',
        ];

        return $this->vistaFormulario('Nuevo proveedor', url_to('proveedores.crear'), $vacio);
    }

    // Recibe el formulario, valida y guarda
    public function crear(): RedirectResponse
    {
        $datos = $this->datosFormulario();

        if (! $this->validateData($datos, 'proveedor')) {
            return redirect()->route('proveedores.nuevo')
                ->with('errores', $this->validator->getErrors())
                ->with('anterior', $datos);
        }

        model(ProveedorModel::class)->insert($datos);

        return redirect()->route('proveedores.index')->with('mensaje', 'Proveedor creado.');
    }

    // Muestra el formulario con los datos actuales
    public function editar(int $id): string
    {
        $proveedor = $this->buscarOFallar($id);

        return $this->vistaFormulario('Editar proveedor', url_to('proveedores.actualizar', $id), $proveedor);
    }

    // Valida y guarda los cambios
    public function actualizar(int $id): RedirectResponse
    {
        $this->buscarOFallar($id);
        $datos = $this->datosFormulario();

        // El id sale de la ruta, nunca del formulario
        if (! $this->validateData($datos + ['id' => $id], 'proveedor')) {
            return redirect()->route('proveedores.editar', [$id])
                ->with('errores', $this->validator->getErrors())
                ->with('anterior', $datos);
        }

        model(ProveedorModel::class)->update($id, $datos);

        return redirect()->route('proveedores.index')->with('mensaje', 'Proveedor actualizado.');
    }

    // Elimina el proveedor si no tiene equipos
    public function eliminar(int $id): RedirectResponse
    {
        // Responde 404 si no existe o ya está eliminado
        $this->buscarOFallar($id);

        $modelo = model(ProveedorModel::class);

        if ($modelo->tieneEquipos($id)) {
            return redirect()->route('proveedores.index')
                ->with('error', 'No se puede eliminar: el proveedor todavía tiene equipos.');
        }

        $modelo->delete($id);

        return redirect()->route('proveedores.index')->with('mensaje', 'Proveedor eliminado.');
    }

    // Responde 404 si no existe o está eliminado
    private function buscarOFallar(int $id): array
    {
        $proveedor = model(ProveedorModel::class)->find($id);

        if ($proveedor === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $proveedor;
    }

    // Arma el formulario de crear y de editar
    private function vistaFormulario(string $titulo, string $accion, array $proveedor): string
    {
        return view('proveedores/formulario', [
            'titulo'    => $titulo,
            'accion'    => $accion,
            // Si hubo errores, vuelve lo que se había escrito
            'proveedor' => session('anterior') ?? $proveedor,
            'errores'   => session('errores') ?? [],
        ]);
    }

    // Toma solo los campos esperados
    private function datosFormulario(): array
    {
        return [
            'nombre'          => $this->textoDelFormulario('nombre'),
            'contacto_nombre' => $this->textoDelFormulario('contacto_nombre'),
            'correo'          => $this->textoDelFormulario('correo'),
            'telefono'        => $this->textoDelFormulario('telefono'),
            'descripcion'     => $this->textoDelFormulario('descripcion'),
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
}