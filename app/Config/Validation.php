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
}
