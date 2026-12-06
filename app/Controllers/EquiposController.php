<?php

namespace App\Controllers;

use App\Models\EquipoModel;
use App\Models\CategoriaModel;
use App\Models\ProveedorModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Services\EquipoService;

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
            'categorias'  => model(CategoriaModel::class)->orderBy('nombre')->findAll(),
            'proveedores' => model(ProveedorModel::class)->orderBy('nombre')->findAll(),
        ]);
    }

    // Recibe el formulario, valida y guarda
    public function crear(): RedirectResponse
    {
        $datos = $this->datosFormulario();

        if (! $this->validateData($datos, 'equipo')) {
            $errores = $this->validator->getErrors();
        } else {
            // El formato es válido, falta ver que la categoría y el proveedor existan
            $errores = $this->erroresDeRelaciones($datos);
        }

        if ($errores !== []) {
            return redirect()->route('equipos.nuevo')
                ->with('errores', $errores)
                ->with('anterior', $datos);
        }

        model(EquipoModel::class)->insert($datos);

        return redirect()->route('equipos.index')->with('mensaje', 'Equipo creado.');
    }

    // Revisa que la categoría y el proveedor existan y no estén eliminados
    private function erroresDeRelaciones(array $datos): array
    {
        $errores = [];

        if (model(CategoriaModel::class)->find($datos['categoria_id']) === null) {
            $errores['categoria_id'] = 'La categoría no existe o está eliminada.';
        }

        if ($datos['proveedor_id'] !== null && model(ProveedorModel::class)->find($datos['proveedor_id']) === null) {
            $errores['proveedor_id'] = 'El proveedor no existe o está eliminado.';
        }

        return $errores;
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
            $errores = $this->validator->getErrors();
        } else {
            $errores = $this->erroresDeRelaciones($datos);
        }

        if ($errores !== []) {
            return redirect()->route('equipos.editar', [$id])
                ->with('errores', $errores)
                ->with('anterior', $datos);
        }

        model(EquipoModel::class)->update($id, $datos);

        return redirect()->route('equipos.index')->with('mensaje', 'Equipo actualizado.');
    }

    // El servicio decide si se puede eliminar
    public function eliminar(int $id): RedirectResponse
    {
        $error = (new EquipoService())->eliminar($id);

        if ($error !== null) {
            return redirect()->route('equipos.index')->with('error', $error);
        }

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
}