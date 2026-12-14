<?php

namespace App\Models;

use CodeIgniter\Model;

class PrestamoModel extends Model
{
    protected $table = 'prestamos';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    // El estado no está en la lista al propio, no 
    // se puede mandar desde un formulario
    protected $allowedFields = [
        'usuario_id',
        'operador_id',
        'fecha_inicio',
        'fecha_fin',
    ];

    // Lista de préstamos con el nombre del profesor y sus equipos, 10 por página
    public function lista(string $texto, int $porPagina): array {
        $this->select('prestamos.id, prestamos.estado, prestamos.fecha_inicio, prestamos.fecha_fin, users.nombre AS profesor');

        $this->select("(SELECT GROUP_CONCAT(equipos.codigo ORDER BY equipos.codigo SEPARATOR ', ')
                        FROM prestamo_detalle
                        JOIN equipos ON equipos.id = prestamo_detalle.equipo_id
                        WHERE prestamo_detalle.prestamo_id = prestamos.id) AS equipos", false);

        $this->join('users', 'users.id = prestamos.usuario_id');

        // Busca por profesor, estado o equipo
        if ($texto !== '') {
            $conEquipo = $this->db->table('prestamo_detalle')
                ->select('prestamo_detalle.prestamo_id')
                ->join('equipos', 'equipos.id = prestamo_detalle.equipo_id')
                ->groupStart()
                    ->like('equipos.codigo', $texto)
                    ->orLike('equipos.nombre', $texto)
                ->groupEnd();

            $this->groupStart()
                ->like('users.nombre', $texto)
                ->orLike('prestamos.estado', $texto)
                ->orWhereIn('prestamos.id', $conEquipo)
                ->groupEnd();
        }

        return $this->orderBy('prestamos.id', 'DESC')->paginate($porPagina);
    }

    // Equipos con más solicitudes en el plazo, sin contar las canceladas
    public function mayorUso(string $desde, string $hasta): static
    {
        return $this->select('equipos.codigo, equipos.nombre, categorias.nombre AS categoria, COUNT(*) AS solicitudes')
            ->join('prestamo_detalle', 'prestamo_detalle.prestamo_id = prestamos.id')
            ->join('equipos', 'equipos.id = prestamo_detalle.equipo_id')
            ->join('categorias', 'categorias.id = equipos.categoria_id')
            ->where('prestamos.estado !=', 'cancelado')
            ->where('prestamos.fecha_inicio >=', $desde . ' 00:00:00')
            ->where('prestamos.fecha_inicio <=', $hasta . ' 23:59:59')
            ->groupBy(['equipos.id', 'equipos.codigo', 'equipos.nombre', 'categorias.nombre'])
            ->orderBy('solicitudes', 'DESC')
            ->orderBy('equipos.codigo');
    }

    // Equipos reservados en el plazo, si el usuario es 0 salen todos
    public function reservasPorUsuario(string $desde, string $hasta, int $usuarioId): static
    {
        $this->select('users.nombre AS profesor, equipos.codigo, equipos.nombre AS equipo,
                       prestamos.fecha_inicio, prestamos.fecha_fin, prestamos.estado')
            ->join('users', 'users.id = prestamos.usuario_id')
            ->join('prestamo_detalle', 'prestamo_detalle.prestamo_id = prestamos.id')
            ->join('equipos', 'equipos.id = prestamo_detalle.equipo_id')
            ->where('prestamos.estado !=', 'cancelado')
            ->where('prestamos.fecha_inicio >=', $desde . ' 00:00:00')
            ->where('prestamos.fecha_inicio <=', $hasta . ' 23:59:59');

        if ($usuarioId > 0) {
            $this->where('prestamos.usuario_id', $usuarioId);
        }

        return $this->orderBy('users.nombre')->orderBy('prestamos.fecha_inicio')->orderBy('equipos.codigo');
    }

    // Un préstamo con el nombre del profe, para la pantalla de detalle
    public function conProfesor(int $id): ?array {
        return $this->select('prestamos.*, users.nombre AS profesor')
            ->join('users', 'users.id = prestamos.usuario_id')
            ->find($id);
    }

    // Los equipos de un préstamo con lo que se anotó al devolverlos
    public function equiposDe(int $id): array
    {
        return $this->db->table('prestamo_detalle')
            ->select('equipos.id, equipos.codigo, equipos.nombre, prestamo_detalle.fecha_devolucion, prestamo_detalle.condicion_devolucion')
            ->join('equipos', 'equipos.id = prestamo_detalle.equipo_id')
            ->where('prestamo_detalle.prestamo_id', $id)
            ->orderBy('equipos.codigo')
            ->get()
            ->getResultArray();
    }

    // Lee el estado de un préstamo y bloquea la fila hasta que termine la transacción
    public function estadoBloqueado(int $id): ?string {
        $fila = $this->db->query('SELECT estado FROM prestamos WHERE id = ? FOR UPDATE', [$id])->getRowArray();

        return $fila ? $fila['estado'] : null;
    }

    // Cambia el estado de un préstamo, solo llama PrestamoService
    public function cambiarEstado(int $id, string $estado): void
    {
        $this->builder()->where('id', $id)->update(['estado' => $estado]);
    }

    // Indica si alguno de los equipos ya está en otro préstamo activo en esas fechas
    public function hayTraslape(array $equipoIds, string $inicio, string $fin): bool
    {
        $total = $this->db->table('prestamo_detalle')
            ->join('prestamos', 'prestamos.id = prestamo_detalle.prestamo_id')
            ->whereIn('prestamo_detalle.equipo_id', $equipoIds)
            ->whereIn('prestamos.estado', ['solicitado', 'aprobado', 'entregado'])
            ->where('prestamos.fecha_inicio <', $fin)
            ->where('prestamos.fecha_fin >', $inicio)
            ->countAllResults();

        return $total > 0;
    }

    // Reservas activas que tocan el rango de fechas pedido
    public function reservasEntre(string $desde, string $hasta): array
    {
        return $this->db->table('prestamo_detalle')
            ->select('prestamo_detalle.equipo_id, prestamos.fecha_inicio, prestamos.fecha_fin')
            ->join('prestamos', 'prestamos.id = prestamo_detalle.prestamo_id')
            ->whereIn('prestamos.estado', ['solicitado', 'aprobado', 'entregado'])
            ->where('prestamos.fecha_inicio <', $hasta)
            ->where('prestamos.fecha_fin >', $desde)
            ->get()
            ->getResultArray();
    }

    // Préstamos entregados cuya fecha de devolución ya pasó
    public function vencidos(string $ahora): array
    {
        return $this->select('prestamos.id, prestamos.fecha_fin, users.nombre AS profesor')
            ->join('users', 'users.id = prestamos.usuario_id')
            ->where('prestamos.estado', 'entregado')
            ->where('prestamos.fecha_fin <', $ahora)
            ->findAll();
    }

    // Guarda los equipos de un préstamo recién creado
    public function agregarEquipos(int $prestamoId, array $equipoIds): void
    {
        $filas = [];

        foreach ($equipoIds as $equipoId) {
            $filas[] = ['prestamo_id' => $prestamoId, 'equipo_id' => $equipoId];
        }

        $this->db->table('prestamo_detalle')->insertBatch($filas);
    }

    // Anota cómo regresó un equipo del préstamo
    public function registrarDevolucion(int $prestamoId, int $equipoId, string $condicion): void
    {
        $this->db->table('prestamo_detalle')
            ->where('prestamo_id', $prestamoId)
            ->where('equipo_id', $equipoId)
            ->update(['fecha_devolucion' => date('Y-m-d H:i:s'), 'condicion_devolucion' => $condicion]);
    }
}