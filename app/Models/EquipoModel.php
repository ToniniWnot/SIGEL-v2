<?php

namespace App\Models;

use CodeIgniter\Model;

class EquipoModel extends ModeloConBitacora
{
    protected string $entidad = 'equipo';
    protected $table      = 'equipos';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    //Campos que se pueden guardar desde el formulario
    protected $allowedFields = ['categoria_id', 'proveedor_id', 'codigo', 'nombre', 'estado'];

    //Borrado lógico
    protected $useSoftDeletes = true;
    protected $deletedField   = 'eliminado_en';

    //Lista de equipos con categoria y proveedor, paginacion (10)
    public function conCategoria(string $texto, int $porPagina = 10): array
    {
        // Un solo join trae categoría y proveedor, así no se hace una consulta por equipo
        $this->select('equipos.*, categorias.nombre AS categoria, proveedores.nombre AS proveedor');
        $this->join('categorias', 'categorias.id = equipos.categoria_id');
        $this->join('proveedores', 'proveedores.id = equipos.proveedor_id', 'left');

        // Busca por código, nombre o categoría
        if ($texto !== '') {
            $this->groupStart()
                ->like('equipos.codigo', $texto)
                ->orLike('equipos.nombre', $texto)
                ->orLike('categorias.nombre', $texto)
                ->groupEnd();
        }

        return $this->orderBy('equipos.codigo')->paginate($porPagina);
    }

    // Dice si el equipo está en un préstamo que todavía no termina
    public function estaEnPrestamo(int $id): bool
    {
        $total = $this->db->table('prestamo_detalle')
            ->join('prestamos', 'prestamos.id = prestamo_detalle.prestamo_id')
            ->where('prestamo_detalle.equipo_id', $id)
            ->whereNotIn('prestamos.estado', ['devuelto', 'cancelado'])
            ->countAllResults();

        return $total > 0;
    }

    // Equipos que se pueden elegir al crear un préstamo
    public function disponibles(): array
    {
        return $this->select('equipos.id, equipos.codigo, equipos.nombre, categorias.nombre AS categoria, categorias.dias_max_prestamo')
            ->join('categorias', 'categorias.id = equipos.categoria_id')
            ->where('equipos.estado', 'disponible')
            ->orderBy('equipos.codigo')
            ->findAll();
    }

    // Lee los equipos pedidos y los bloquea hasta que termine la transacción
    public function bloquear(array $ids): array
    {
        return $this->db->query(
            'SELECT id, estado, categoria_id FROM equipos
             WHERE id IN ? AND eliminado_en IS NULL
             ORDER BY id FOR UPDATE',
            [$ids]
        )->getResultArray();
    }

    // Un equipo con el nombre de su categoría y sus días máximos de préstamo (null si no existe)
    public function ficha(int $id): ?array
    {
        return $this->select('equipos.*, categorias.nombre AS categoria, categorias.dias_max_prestamo')
            ->join('categorias', 'categorias.id = equipos.categoria_id')
            ->find($id);
    }

    // Equipos para el calendario: todos, o solo los de una categoría
    public function paraCalendario(int $categoriaId): array
    {
        if ($categoriaId > 0) {
            $this->where('categoria_id', $categoriaId);
        }

        return $this->orderBy('codigo')->findAll();
    }
}