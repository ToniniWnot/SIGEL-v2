<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Models\RolModel;

class UsuariosController extends BaseController
{
    // Lista los usuarios con búsqueda y paginación
    public function index(): string
    {
        // La URL la puede cambiar cualquiera: solo se acepta texto
        $buscar = $this->request->getGet('buscar');
        $buscar = is_string($buscar) ? trim($buscar) : '';

        $modelo = model(UsuarioModel::class);

        return view('usuarios/index', [
            'usuarios'  => $modelo->buscar($buscar),
            'paginador' => $modelo->pager,
            'buscar'    => $buscar,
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
}