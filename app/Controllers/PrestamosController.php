<?php

namespace App\Controllers;

use App\Models\EquipoModel;
use App\Models\PrestamoModel;
use App\Models\UsuarioModel;
use App\Services\PrestamoService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Exceptions\PageNotFoundException;

class PrestamosController extends BaseController
{
    // Lista los préstamos con búsqueda y paginación
    public function index(): string
    {
        // La URL la puede cambiar cualquiera, solo aceptará texto
        $buscar = $this->request->getGet('buscar');
        $buscar = is_string($buscar) ? trim($buscar) : '';

        $porPagina = (int) $this->request->getCookie('per_page_prestamos');
        $modelo    = model(PrestamoModel::class);

        return view('prestamos/index', [
            'prestamos' => $modelo->lista($buscar, $porPagina),
            'paginador' => $modelo->pager,
            'buscar'    => $buscar,
            'porPagina' => $porPagina,
        ]);
    }

    // Muestra el formulario vacío
    public function nuevo(): string
    {
        helper('recientes');

        $vacio = [
            'profesor_id' => '', 'fecha_inicio' => '', 'fecha_fin' => '', 'equipos' => [],
        ];

        // Desde el calendario llegan el equipo y la fecha por la URL
        $equipo = $this->request->getGet('equipo');
        $fecha  = $this->request->getGet('fecha');

        if (is_string($equipo) && ctype_digit($equipo)) {
            $vacio['equipos'] = [$equipo];
        }

        if (is_string($fecha) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            $vacio['fecha_inicio'] = $fecha . 'T08:00';
            $vacio['fecha_fin']    = $fecha . 'T17:00';
        }

        $equipos = model(EquipoModel::class)->disponibles();

        return view('prestamos/formulario', [
            // Si hubo errores, regresa lo que se había escrito
            'prestamo'   => session('anterior') ?? $vacio,
            'errores'    => session('errores') ?? [],
            'profesores' => model(UsuarioModel::class)->profesores(),
            'equipos'    => $equipos,
            'recientes'  => $this->equiposRecientes($equipos),
        ]);
    }

    // De los equipos disponibles, deja los de la cookie en el orden en que se consultaron
    private function equiposRecientes(array $equipos): array
    {
        $recientes = [];

        foreach (leerRecientes() as $id) {
            foreach ($equipos as $equipo) {
                if ((int) $equipo['id'] === $id) {
                    $recientes[] = $equipo;
                }
            }
        }

        return $recientes;
    }

    // Recibe el formulario, valida y guarda
    public function crear(): RedirectResponse
    {
        $datos = $this->datosFormulario();

        if (! $this->validateData($datos, 'prestamo')) {
            return redirect()->route('prestamos.nuevo')
                ->with('errores', $this->validator->getErrors())
                ->with('anterior', $datos);
        }

        // El operador es quien tiene la sesión iniciada
        $error = (new PrestamoService())->crear($datos, (int) auth()->id());

        if ($error !== null) {
            return redirect()->route('prestamos.nuevo')
                ->with('error', $error)
                ->with('anterior', $datos);
        }

        return redirect()->route('prestamos.index')->with('mensaje', 'Préstamo registrado.');
    }

    public function aprobar(int $id): RedirectResponse
    {
        return $this->cambiarEstado($id, 'aprobado', 'Préstamo aprobado.');
    }

    public function entregar(int $id): RedirectResponse
    {
        return $this->cambiarEstado($id, 'entregado', 'Préstamo entregado.');
    }

    public function cancelar(int $id): RedirectResponse
    {
        return $this->cambiarEstado($id, 'cancelado', 'Préstamo cancelado.');
    }

    // Muestra el formulario para indicar cómo regresó cada equipo
    public function devolver(int $id): string|RedirectResponse
    {
        $modelo   = model(PrestamoModel::class);
        $prestamo = $modelo->conProfesor($id);

        if ($prestamo === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($prestamo['estado'] !== 'entregado') {
            return redirect()->route('prestamos.index')
                ->with('error', 'Solo se pueden devolver los préstamos entregados.');
        }

        return view('prestamos/devolver', [
            'prestamo' => $prestamo,
            'equipos'  => $modelo->equiposDe($id),
        ]);
    }

    // Valida las condiciones y se las pasa al servicio
    public function registrarDevolucion(int $id): RedirectResponse
    {
        $condiciones = $this->request->getPost('condicion');

        if (! is_array($condiciones)) {
            $condiciones = [];
        }

        // Solo se aceptan condiciones escritas como texto
        $condiciones = array_filter($condiciones, 'is_string');

        if (! $this->validateData(['condicion' => $condiciones], 'devolucion')) {
            return redirect()->route('prestamos.devolver', [$id])
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $error = (new PrestamoService())->devolver($id, $condiciones);

        if ($error !== null) {
            return redirect()->route('prestamos.index')->with('error', $error);
        }

        return redirect()->route('prestamos.index')->with('mensaje', 'Devolución registrada.');
    }

    // Los tres cambios de estado pasan por aquí
    private function cambiarEstado(int $id, string $estado, string $mensaje): RedirectResponse
    {
        $error = (new PrestamoService())->cambiarEstado($id, $estado);

        if ($error !== null) {
            return redirect()->route('prestamos.index')->with('error', $error);
        }

        return redirect()->route('prestamos.index')->with('mensaje', $mensaje);
    }

    // Toma solo los campos esperados
    private function datosFormulario(): array
    {
        $equipos = $this->request->getPost('equipos');

        if (! is_array($equipos)) {
            $equipos = [];
        }

        return [
            'profesor_id'  => $this->textoDelFormulario('profesor_id'),
            'fecha_inicio' => $this->textoDelFormulario('fecha_inicio'),
            'fecha_fin'    => $this->textoDelFormulario('fecha_fin'),
            // Solo se aceptan ids escritos como texto
            'equipos'      => array_values(array_filter($equipos, 'is_string')),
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