<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Shield\Models\UserModel as ShieldUserModel;
use CodeIgniter\Shield\Entities\User;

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

    //Lista usuarios con rol y correo, paginacion (10)
    public function buscar(string $texto): array {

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

        return $this->orderBy('users.nombre')->orderBy('users.id')->paginate(10);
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
    }
}
