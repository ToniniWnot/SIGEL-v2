<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoriaModel extends Model
{
    protected $table = 'categorias';
    protected $returnType = 'array';

    //Solo estos campos se pueden insertar o actualizar
    protected $allowedFields = ['nombre', 'dias_max_prestamo'];

    //Activar borrado lógico
    protected $useSoftDeletes = true;
    protected $deletedField = 'eliminado_en';

    //Buscar por nombre y paginacion (10)
    public function buscar (string $texto): array {

        if ($texto !== ''){
            $this->like('nombre', $texto);
        }

        return $this->orderBy('nombre')->paginate(10);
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
}