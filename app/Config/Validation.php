<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Validation\StrictRules\CreditCardRules;
use CodeIgniter\Validation\StrictRules\FileRules;
use CodeIgniter\Validation\StrictRules\FormatRules;
use CodeIgniter\Validation\StrictRules\Rules;

class Validation extends BaseConfig
{
    // --------------------------------------------------------------------
    // Setup
    // --------------------------------------------------------------------

    /**
     * Stores the classes that contain the
     * rules that are available.
     *
     * @var list<string>
     */
    public array $ruleSets = [
        Rules::class,
        FormatRules::class,
        FileRules::class,
        CreditCardRules::class,
    ];

    /**
     * Specifies the views that are used to display the
     * errors.
     *
     * @var array<string, string>
     */
    public array $templates = [
        'list'   => 'CodeIgniter\Validation\Views\list',
        'single' => 'CodeIgniter\Validation\Views\single',
    ];

    // --------------------------------------------------------------------
    // Rules
    // --------------------------------------------------------------------

    // Categorías: crear y editar usan las mismas reglas
    public array $categoria = [
        // Solo viene al editar, hace falta para el {id} de is_unique
        'id' => [
            'rules' => 'permit_empty|is_natural_no_zero',
        ],
        'nombre' => [
            'rules'  => 'required|min_length[2]|max_length[80]|is_unique[categorias.nombre,id,{id}]',
            'errors' => [
                'required'   => 'El nombre es obligatorio.',
                'min_length' => 'El nombre debe tener al menos 2 caracteres.',
                'max_length' => 'El nombre no puede pasar de 80 caracteres.',
                'is_unique'  => 'Ya existe una categoría con ese nombre (puede estar eliminada).',
            ],
        ],
        'dias_max_prestamo' => [
            'rules'  => 'required|is_natural_no_zero|less_than_equal_to[365]',
            'errors' => [
                'required'           => 'Los días máximos son obligatorios.',
                'is_natural_no_zero' => 'Los días máximos deben ser un número entero mayor que cero.',
                'less_than_equal_to' => 'Los días máximos no pueden pasar de 365.',
            ],
        ],
    ];

    // Proveedores: crear y editar usan las mismas reglas
    public array $proveedor = [
        // Solo viene al editar, hace falta para el {id} de is_unique
        'id' => [
            'rules' => 'permit_empty|is_natural_no_zero',
        ],
        'nombre' => [
            'rules'  => 'required|min_length[2]|max_length[100]|is_unique[proveedores.nombre,id,{id}]',
            'errors' => [
                'required'   => 'El nombre es obligatorio.',
                'min_length' => 'El nombre debe tener al menos 2 caracteres.',
                'max_length' => 'El nombre no puede pasar de 100 caracteres.',
                'is_unique'  => 'Ya existe un proveedor con ese nombre (puede estar eliminado).',
            ],
        ],
        // Los datos de contacto son opcionales
        'contacto_nombre' => [
            'rules'  => 'permit_empty|max_length[100]',
            'errors' => [
                'max_length' => 'El nombre de contacto no puede pasar de 100 caracteres.',
            ],
        ],
        'correo' => [
            'rules'  => 'permit_empty|valid_email|max_length[150]',
            'errors' => [
                'valid_email' => 'El correo no tiene un formato válido.',
                'max_length'  => 'El correo no puede pasar de 150 caracteres.',
            ],
        ],
        'telefono' => [
            'rules'  => 'permit_empty|max_length[30]',
            'errors' => [
                'max_length' => 'El teléfono no puede pasar de 30 caracteres.',
            ],
        ],
        'descripcion' => [
            'rules'  => 'permit_empty|max_length[1000]',
            'errors' => [
                'max_length' => 'La descripción no puede pasar de 1000 caracteres.',
            ],
        ],
    ];

    // Equipos: crear y editar usan las mismas reglas
    public array $equipo = [
        // Solo viene al editar, hace falta para el {id} de is_unique
        'id' => [
            'rules' => 'permit_empty|is_natural_no_zero',
        ],
        'codigo' => [
            'rules'  => 'required|min_length[2]|max_length[30]|regex_match[/^[A-Z0-9._-]+$/]|is_unique[equipos.codigo,id,{id}]',
            'errors' => [
                'required'    => 'El código es obligatorio.',
                'min_length'  => 'El código debe tener al menos 2 caracteres.',
                'max_length'  => 'El código no puede pasar de 30 caracteres.',
                'regex_match' => 'El código solo puede tener letras, números, punto, guion y guion bajo.',
                'is_unique'   => 'Ya existe un equipo con ese código (puede estar eliminado).',
            ],
        ],
        'nombre' => [
            'rules'  => 'required|min_length[2]|max_length[100]',
            'errors' => [
                'required'   => 'El nombre es obligatorio.',
                'min_length' => 'El nombre debe tener al menos 2 caracteres.',
                'max_length' => 'El nombre no puede pasar de 100 caracteres.',
            ],
        ],
        'categoria_id' => [
            'rules'  => 'required|is_natural_no_zero|is_not_unique[categorias.id]',
            'errors' => [
                'required'           => 'Debes elegir una categoría.',
                'is_natural_no_zero' => 'La categoría no es válida.',
                'is_not_unique'      => 'La categoría no existe.',
            ],
        ],
        // Opcional: un equipo puede no tener proveedor
        'proveedor_id' => [
            'rules'  => 'permit_empty|is_natural_no_zero|is_not_unique[proveedores.id]',
            'errors' => [
                'is_natural_no_zero' => 'El proveedor no es válido.',
                'is_not_unique'      => 'El proveedor no existe.',
            ],
        ],
        'estado' => [
            'rules'  => 'required|in_list[disponible,mantenimiento,danado]',
            'errors' => [
                'required' => 'El estado es obligatorio.',
                'in_list'  => 'El estado debe ser disponible, mantenimiento o danado.',
            ],
        ],
    ];

    // Imágenes de equipos: el campo del formulario se llama imagen
    public array $imagen = [
        'imagen' => [
            'rules'  => 'uploaded[imagen]|max_size[imagen,2048]|ext_in[imagen,jpg,jpeg,png,webp]|mime_in[imagen,image/jpeg,image/png,image/webp]|is_image[imagen]',
            'errors' => [
                'uploaded' => 'Elige una imagen válida (máximo 2 MB).',
                'max_size' => 'La imagen no puede pasar de 2 MB.',
                'ext_in'   => 'Solo se permiten imágenes jpg, jpeg, png o webp.',
                'mime_in'  => 'El contenido del archivo no es una imagen jpg, png o webp.',
                'is_image' => 'El archivo no es una imagen.',
            ],
        ],
    ];

    // Filtros de la bitácora: llegan por la URL y todos son opcionales
    public array $filtrosBitacora = [
        'entidad' => ['rules' => 'permit_empty|in_list[usuario,categoria,proveedor,equipo,equipo_imagen,prestamo]'],
        'accion'  => ['rules' => 'permit_empty|in_list[crear,editar,eliminar]'],
        'usuario' => ['rules' => 'permit_empty|is_natural_no_zero'],
        'desde'   => ['rules' => 'permit_empty|valid_date[Y-m-d]'],
        'hasta'   => ['rules' => 'permit_empty|valid_date[Y-m-d]'],
    ];
    
    // Filtros del calendario: llegan por la URL y los dos son opcionales
    public array $filtrosCalendario = [
        'semana'    => ['rules' => 'permit_empty|valid_date[Y-m-d]'],
        'categoria' => ['rules' => 'permit_empty|is_natural'],
    ];

    // Usuarios: crear y editar usan las mismas reglas
    public array $usuario = [
        // Solo viene al editar, hace falta para el {id} de is_unique
        'id' => [
            'rules' => 'permit_empty|is_natural_no_zero',
        ],
        'nombre' => [
            'rules'  => 'required|min_length[2]|max_length[100]',
            'errors' => [
                'required'   => 'El nombre es obligatorio.',
                'min_length' => 'El nombre debe tener al menos 2 caracteres.',
                'max_length' => 'El nombre no puede pasar de 100 caracteres.',
            ],
        ],
        // El correo vive en auth_identities.secret, no en users
        'email' => [
            'rules'  => 'required|valid_email|max_length[150]|is_unique[auth_identities.secret,user_id,{id}]',
            'errors' => [
                'required'    => 'El correo es obligatorio.',
                'valid_email' => 'El correo no tiene un formato válido.',
                'max_length'  => 'El correo no puede pasar de 150 caracteres.',
                'is_unique'   => 'Ya existe un usuario con ese correo (puede estar eliminado).',
            ],
        ],
        'rol_id' => [
            'rules'  => 'required|is_natural_no_zero|is_not_unique[roles.id]',
            'errors' => [
                'required'           => 'Debes elegir un rol.',
                'is_natural_no_zero' => 'El rol no es válido.',
                'is_not_unique'      => 'El rol no existe.',
            ],
        ],
        // Obligatoria solo si el controlador manda pide_clave (usuario nuevo que no es profesor)
        'password' => [
            'rules'  => 'permit_empty|required_with[pide_clave]|min_length[8]|max_length[72]',
            'errors' => [
                'required_with' => 'La contraseña es obligatoria para este rol.',
                'min_length'    => 'La contraseña debe tener al menos 8 caracteres.',
                'max_length'    => 'La contraseña no puede pasar de 72 caracteres.',
            ],
        ],
        'activo' => [
            'rules'  => 'in_list[0,1]',
            'errors' => [
                'in_list' => 'El valor de activo no es válido.',
            ],
        ],
    ];

    // Reglas de formato para crear un préstamo
    public array $prestamo = [
        'profesor_id' => [
            'rules'  => 'required|is_natural_no_zero',
            'errors' => [
                'required'           => 'Debes elegir un profesor.',
                'is_natural_no_zero' => 'El profesor no es válido.',
            ],
        ],
        'fecha_inicio' => [
            'rules'  => 'required|valid_date[Y-m-d\TH:i]',
            'errors' => [
                'required'   => 'La fecha de inicio es obligatoria.',
                'valid_date' => 'La fecha de inicio no es válida.',
            ],
        ],
        'fecha_fin' => [
            'rules'  => 'required|valid_date[Y-m-d\TH:i]',
            'errors' => [
                'required'   => 'La fecha de devolución es obligatoria.',
                'valid_date' => 'La fecha de devolución no es válida.',
            ],
        ],
        'equipos' => [
            'rules'  => 'required',
            'errors' => [
                'required' => 'Debes elegir al menos un equipo.',
            ],
        ],
        'equipos.*' => [
            'rules'  => 'if_exist|is_natural_no_zero',
            'errors' => [
                'is_natural_no_zero' => 'Hay un equipo que no es válido.',
            ],
        ],
    ];

    // Devolución, la condición de cada equipo
    public array $devolucion = [
        'condicion' => [
            'rules'  => 'required',
            'errors' => [
                'required' => 'Debes indicar la condición de cada equipo.',
            ],
        ],
        'condicion.*' => [
            'rules'  => 'in_list[bueno,danado]',
            'errors' => [
                'in_list' => 'La condición de cada equipo debe ser bueno o dañado.',
            ],
        ],
    ];

    // Reportes, el plazo es opcional, pero si viene tiene que ser una fecha
    public array $reporte = [
        'desde' => ['rules' => 'permit_empty|valid_date[Y-m-d]'],
        'hasta' => ['rules' => 'permit_empty|valid_date[Y-m-d]'],
    ];
}
