<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoriaModel extends ModeloConBitacora
{
    protected string $entidad = 'categoria';
    protected $table = 'categorias';
    protected $returnType = 'array';

    //Solo estos campos se pueden insertar o actualizar
    protected $allowedFields = ['nombre', 'dias_max_prestamo'];

    //Activar borrado lógico
    protected $useSoftDeletes = true;
    protected $deletedField = 'eliminado_en';

    //Buscar por nombre y paginacion (cuántos por página lo decide el controlador)
    public function buscar (string $texto, int $porPagina): array {

        if ($texto !== ''){
            $this->like('nombre', $texto);
        }

        return $this->orderBy('nombre')->paginate($porPagina);
    }
    
    //Validaciones de que la categoria tiene equipos todavia
    public function tieneEquipos (int $id): bool {
        $total = model(EquipoModel::class)-> where('categoria_id', $id)->countAllResults();
        return $total > 0;
    }

    // Las categorías activas ordenadas por nombre, para el select del formulario
    public function ordenadas(): array
    {
        return $this->orderBy('nombre')->findAll();
    }

    // El menor máximo de días entre las categorías dadas
    public function diasMaximos(array $categoriaIds): int
    {
        $fila = $this->builder()
            ->selectMin('dias_max_prestamo')
            ->whereIn('id', $categoriaIds)
            ->get()
            ->getRowArray();

        return (int) $fila['dias_max_prestamo'];
    }
}