<?php

namespace App\Models;

use CodeIgniter\Model;

class BitacoraModel extends Model
{
    protected $table      = 'bitacora';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['usuario_id', 'accion', 'entidad', 'entidad_id', 'valores_antes', 'valores_despues', 'ip'];

    // Guarda una línea: quién hizo qué, con los datos antes y después
    public function registrar(string $accion, string $entidad, int $entidadId, ?array $antes = null, ?array $despues = null): void
    {
        // La contraseña nunca se guarda
        unset($antes['password'], $despues['password']);

        $this->insert([
            'usuario_id'      => auth()->id(),
            'accion'          => $accion,
            'entidad'         => $entidad,
            'entidad_id'      => $entidadId,
            'valores_antes'   => $this->comoTexto($antes),
            'valores_despues' => $this->comoTexto($despues),
            // La IP la da el servidor, no un campo del formulario
            'ip'              => service('request')->getIPAddress(),
        ]);
    }

    // Convierte los datos a texto JSON; si no hay datos queda null
    private function comoTexto(?array $datos): ?string
    {
        if ($datos === null) {
            return null;
        }

        return json_encode($datos, JSON_UNESCAPED_UNICODE);
    }
    
    // Los movimientos con el nombre de quien los hizo, del más nuevo al más viejo
    public function buscar(array $filtros, int $porPagina): array
    {
        $this->select('bitacora.*, users.nombre AS usuario')
            ->join('users', 'users.id = bitacora.usuario_id', 'left');

        // Solo se aplica el filtro que venga lleno
        if ($filtros['entidad'] !== '') {
            $this->where('bitacora.entidad', $filtros['entidad']);
        }
        if ($filtros['accion'] !== '') {
            $this->where('bitacora.accion', $filtros['accion']);
        }
        if ($filtros['usuario'] !== '') {
            $this->where('bitacora.usuario_id', $filtros['usuario']);
        }
        if ($filtros['desde'] !== '') {
            $this->where('bitacora.creado_en >=', $filtros['desde'] . ' 00:00:00');
        }
        if ($filtros['hasta'] !== '') {
            $this->where('bitacora.creado_en <=', $filtros['hasta'] . ' 23:59:59');
        }

        return $this->orderBy('bitacora.id', 'DESC')->paginate($porPagina);
    }

    // Usuarios que tienen movimientos, para el selector del filtro
    public function usuariosConMovimientos(): array
    {
        return $this->db->table('bitacora')
            ->distinct()
            ->select('users.id, users.nombre')
            ->join('users', 'users.id = bitacora.usuario_id')
            ->orderBy('users.nombre')
            ->get()
            ->getResultArray();
    }
}