<?php

namespace App\Models;

class ProveedorModel extends ModeloConBitacora
{
    protected string $entidad = 'proveedor';
    protected $table      = 'proveedores';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    //Campos que se pueden guardar desde el formulario
    protected $allowedFields = ['nombre', 'contacto_nombre', 'correo', 'telefono', 'descripcion'];

    //Borrado lógico
    protected $useSoftDeletes = true;
    protected $deletedField   = 'eliminado_en';

    // Los proveedores activos ordenados por nombre, para el select del formulario
    public function ordenados(): array
    {
        return $this->orderBy('nombre')->findAll();
    }

    // Busca por nombre; cuántos por página lo decide el controlador
    public function buscar(string $texto, int $porPagina): array
    {
        if ($texto !== '') {
            $this->like('nombre', $texto);
        }

        return $this->orderBy('nombre')->paginate($porPagina);
    }

    // Indica si el proveedor todavía tiene equipos
    public function tieneEquipos(int $id): bool
    {
        $total = model(EquipoModel::class)->where('proveedor_id', $id)->countAllResults();

        return $total > 0;
    }
}