<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UsuarioModel;
use CodeIgniter\Shield\Entities\User;

class UsuariosSeeder extends Seeder
{
    // Crea las cuentas de prueba, como hicimos en la v1
    public function run()
    {
        // Los profesores no inician sesión, por eso no llevan contraseña
        $usuarios = [
            ['rol' => 'administrador', 'nombre' => 'Administrador SIGEL', 'email' => 'admin@sigel.local', 'password' => 'Admin123'],
            ['rol' => 'operador', 'nombre' => 'Operador SIGEL', 'email' => 'operador@sigel.local', 'password' => 'Operador123'],
            ['rol' => 'profesor', 'nombre' => 'Ana Mora', 'email' => 'ana.mora@sigel.local'],
            ['rol' => 'profesor', 'nombre' => 'Luis Rojas', 'email' => 'luis.rojas@sigel.local'],
        ];

        $modelo = model(UsuarioModel::class);

        foreach ($usuarios as $datos) {
            // Si el correo ya existe, se salta
            if ($modelo->findByCredentials(['email' => $datos['email']]) !== null) {
                continue;
            }

            // El id del rol se busca por nombre
            $rol = $this->db->table('roles')->where('nombre', $datos['rol'])->get()->getRow();

            $usuario = new User([
                'nombre' => $datos['nombre'],
                'rol_id' => $rol->id,
                'email'  => $datos['email'],
                'active' => 1,
            ]);

            if (isset($datos['password'])) {
                $usuario->password = $datos['password'];
            }

            $modelo->save($usuario);
        }
    }
}
