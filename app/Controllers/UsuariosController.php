<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Models\RolModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Exceptions\PageNotFoundException;

class UsuariosController extends BaseController
{
    // Lista los usuarios con búsqueda y paginación
    public function index(): string
    {
        // La URL la puede cambiar cualquiera: solo se acepta texto
        $buscar = $this->request->getGet('buscar');
        $buscar = is_string($buscar) ? trim($buscar) : '';

        // Cuántos por página: el filtro ya dejó un valor válido en la cookie
        $porPagina = (int) $this->request->getCookie('per_page_usuarios');

        $modelo = model(UsuarioModel::class);

        return view('usuarios/index', [
            'usuarios'  => $modelo->buscar($buscar, $porPagina),
            'paginador' => $modelo->pager,
            'buscar'    => $buscar,
            'porPagina' => $porPagina,
            'miId'      => (int) auth()->id(),
        ]);
    }

    // Muestra el formulario vacío
    public function nuevo(): string
    {
        $vacio = ['nombre' => '', 'email' => '', 'rol_id' => '', 'activo' => 1];

        return $this->vistaFormulario('Nuevo usuario', url_to('usuarios.crear'), $vacio);
    }

    // Arma el formulario de crear y de editar
    private function vistaFormulario(string $titulo, string $accion, array $usuario): string
    {
        return view('usuarios/formulario', [
            'titulo'  => $titulo,
            'accion'  => $accion,
            // Si hubo errores, vuelve lo que se había escrito
            'usuario' => session('anterior') ?? $usuario,
            'errores' => session('errores') ?? [],
            'roles'   => model(RolModel::class)->ordenados(),
        ]);
    }
    
    // Recibe el formulario, valida y guarda
    public function crear(): RedirectResponse
    {
        $datos = $this->datosFormulario();

        if (model(RolModel::class)->esProfesor((int) $datos['rol_id'])) {
            // Los profesores no llevan contraseña, aunque escriban una
            $datos['password'] = '';
        } else {
            // Para los demás roles la contraseña es obligatoria al crear
            $datos['pide_clave'] = '1';
        }

        if (! $this->validateData($datos, 'usuario')) {
            return redirect()->route('usuarios.nuevo')
                ->with('errores', $this->validator->getErrors())
                ->with('anterior', $this->sinClave($datos));
        }

        model(UsuarioModel::class)->crearUsuario($datos);

        return redirect()->route('usuarios.index')->with('mensaje', 'Usuario creado.');
    }

    // Lo que se muestra de nuevo en el formulario: nunca la contraseña
    private function sinClave(array $datos): array
    {
        unset($datos['password'], $datos['pide_clave']);

        return $datos;
    }

    // Toma solo los campos esperados y solo si son texto
    private function datosFormulario(): array
    {
        // La contraseña no se recorta
        $password = $this->request->getPost('password');
        if (! is_string($password)) {
            $password = '';
        }

        // La casilla "activo" solo llega si está marcada
        $activo = '0';
        if ($this->request->getPost('activo') !== null) {
            $activo = '1';
        }

        return [
            'nombre'   => $this->textoDelFormulario('nombre'),
            'email'    => strtolower($this->textoDelFormulario('email')),
            'rol_id'   => $this->textoDelFormulario('rol_id'),
            'password' => $password,
            'activo'   => $activo,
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
        $usuario = $this->buscarOFallar($id);

        return $this->vistaFormulario('Editar usuario', url_to('usuarios.actualizar', $id), $usuario);
    }

    // Valida y guarda los cambios
    public function actualizar(int $id): RedirectResponse
    {
        $actual = $this->buscarOFallar($id);
        $datos  = $this->datosFormulario();

        // Un administrador no puede desactivarse ni cambiarse el rol a sí mismo
        $esElMismo   = $id === (int) auth()->id();
        $cambiaRol   = (int) $datos['rol_id'] !== (int) $actual['rol_id'];
        $sinActivar  = $datos['activo'] !== '1';

        if ($esElMismo && ($cambiaRol || $sinActivar)) {
            return redirect()->route('usuarios.editar', [$id])
                ->with('error', 'No puedes desactivarte ni cambiarte el rol a ti mismo.');
        }

        // Los profesores no llevan contraseña, aunque escriban una
        $esProfesor = model(RolModel::class)->esProfesor((int) $datos['rol_id']);
        if ($esProfesor) {
            $datos['password'] = '';
        }

        // Si era profesor y pasa a otro rol, no tiene contraseña: hay que pedirla
        $eraProfesor = model(RolModel::class)->esProfesor((int) $actual['rol_id']);
        if ($eraProfesor && ! $esProfesor) {
            $datos['pide_clave'] = '1';
        }

        // El id sale de la ruta, nunca del formulario
        if (! $this->validateData($datos + ['id' => $id], 'usuario')) {
            return redirect()->route('usuarios.editar', [$id])
                ->with('errores', $this->validator->getErrors())
                ->with('anterior', $this->sinClave($datos));
        }

        model(UsuarioModel::class)->actualizarUsuario($id, $datos, $esProfesor);

        return redirect()->route('usuarios.index')->with('mensaje', 'Usuario actualizado.');
    }

    // Responde 404 si no existe o está eliminado
    private function buscarOFallar(int $id): array
    {
        $usuario = model(UsuarioModel::class)->paraFormulario($id);

        if ($usuario === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $usuario;
    }
    
    // Elimina el usuario, pero nunca la cuenta con la que se inició sesión
    public function eliminar(int $id): RedirectResponse
    {
        // Responde 404 si no existe o ya está eliminado
        $this->buscarOFallar($id);

        // Un administrador no puede eliminar su propia cuenta
        if ($id === (int) auth()->id()) {
            return redirect()->route('usuarios.index')
                ->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        model(UsuarioModel::class)->eliminarUsuario($id);

        return redirect()->route('usuarios.index')->with('mensaje', 'Usuario eliminado.');
    }
}