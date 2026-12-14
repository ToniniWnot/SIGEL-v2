<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Shield\Models\UserModel as ShieldUserModel;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Models\RememberModel;

class UsuarioModel extends ShieldUserModel
{
    protected function initialize(): void
    {
        parent::initialize();

        $this->allowedFields = [
            ...$this->allowedFields,

            'nombre',
            'rol_id',
            'intentos_fallidos',
            'bloqueado_hasta',
        ];
    }

    //Lista usuarios con rol y correo, paginacion (cuántos por página lo decide el controlador)
    public function buscar(string $texto, int $porPagina): array {

    // El correo está en auth_identities y el nombre del rol en roles
        $this->asArray()
            ->select('users.id, users.nombre, users.active, roles.nombre AS rol, auth_identities.secret AS email')
            ->join('roles', 'roles.id = users.rol_id')
            ->join('auth_identities', "auth_identities.user_id = users.id AND auth_identities.type = 'email_password'");

        // Busca por nombre o correo
        if ($texto !== '') {
            $this->groupStart()
                ->like('users.nombre', $texto)
                ->orLike('auth_identities.secret', $texto)
                ->groupEnd();
        }

        return $this->orderBy('users.nombre')->orderBy('users.id')->paginate($porPagina);
    }

    // Crea el usuario. Shield guarda el correo y la contraseña en auth_identities
    public function crearUsuario(array $datos): void
    {
        $usuario = new User([
            'nombre' => $datos['nombre'],
            'rol_id' => $datos['rol_id'],
            'email'  => $datos['email'],
            'active' => $datos['activo'],
        ]);

        // Los profesores no llevan contraseña, así que llega vacía
        if ($datos['password'] !== '') {
            $usuario->setPassword($datos['password']);
        }

        $this->save($usuario);

        $id = $this->getInsertID();
        model(BitacoraModel::class)->registrar('crear', 'usuario', $id, null, $this->paraFormulario($id));
    }

    // Actualiza el usuario. Si la contraseña viene vacía, se deja la que tenía
    public function actualizarUsuario(int $id, array $datos, bool $esProfesor): void
    {
        // Cómo estaba, para la bitácora
        $antes = $this->paraFormulario($id);

        $usuario = $this->findById($id);

        $usuario->nombre = $datos['nombre'];
        $usuario->rol_id = $datos['rol_id'];
        $usuario->email  = $datos['email'];
        $usuario->active = $datos['activo'];

        // Si cambia la contraseña, las cookies de "Recordarme" viejas ya no sirven
        $cambiaClave = false;

        if ($esProfesor) {
            // Un profesor no lleva contraseña
            $cambiaClave = true;
        } elseif ($datos['password'] !== '') {
            $usuario->setPassword($datos['password']);
            $cambiaClave = true;
        }

        $this->save($usuario);

        // Al volverse profesor, se borra la contraseña que tuviera
        if ($esProfesor) {
            $this->db->table('auth_identities')
                ->where('user_id', $id)
                ->where('type', 'email_password')
                ->update(['secret2' => null]);
        }

        if ($cambiaClave) {
            model(RememberModel::class)->purgeRememberTokens($usuario);
        }

        model(BitacoraModel::class)->registrar('editar', 'usuario', $id, $antes, $this->paraFormulario($id));
    }

    // Los datos del usuario para llenar el formulario de editar, o null si no existe
    public function paraFormulario(int $id): ?array
    {
        $usuario = $this->findById($id);

        if ($usuario === null) {
            return null;
        }

        return [
            'id'     => $usuario->id,
            'nombre' => $usuario->nombre,
            'email'  => $usuario->email,
            'rol_id' => $usuario->rol_id,
            'activo' => (int) $usuario->active,
        ];
    }

    // Elimina el usuario (borrado lógico) y sus cookies de "Recordarme"
    public function eliminarUsuario(int $id): void
    {
        $antes   = $this->paraFormulario($id);
        $usuario = $this->findById($id);

        $this->delete($id);

        model(RememberModel::class)->purgeRememberTokens($usuario);

        model(BitacoraModel::class)->registrar('eliminar', 'usuario', $id, $antes);
    }

    // Profesores activos que pueden recibir un préstamo
    public function profesores(): array
    {
        return $this->asArray()
            ->select('users.id, users.nombre')
            ->join('roles', 'roles.id = users.rol_id')
            ->where('roles.nombre', 'profesor')
            ->where('users.active', 1)
            ->orderBy('users.nombre')
            ->findAll();
    }

    // Guarda los intentos fallidos y hasta cuándo queda bloqueada la cuenta
    public function guardarIntentos(int $id, int $intentos, ?string $bloqueadoHasta): void
    {
        $this->db->table('users')
            ->where('id', $id)
            ->update(['intentos_fallidos' => $intentos, 'bloqueado_hasta' => $bloqueadoHasta]);
    }
}
