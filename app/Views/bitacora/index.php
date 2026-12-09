<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?>Bitácora<?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <?php
    // La clave es lo que se guarda y el valor es lo que se muestra
    $entidades = ['usuario' => 'Usuario', 'categoria' => 'Categoría', 'proveedor' => 'Proveedor',
        'equipo' => 'Equipo', 'equipo_imagen' => 'Imagen de equipo', 'prestamo' => 'Préstamo'];
    $acciones = ['crear' => 'Crear', 'editar' => 'Editar', 'eliminar' => 'Eliminar'];
    ?>

    <h2 class="mb-3">Bitácora</h2>

    <?php if ($errorFiltro !== ''): ?>
        <div class="alert alert-danger"><?= esc($errorFiltro) ?></div>
    <?php endif ?>

    <form method="get" action="<?= url_to('bitacora.index') ?>" class="form-inline mb-3">
        <select name="entidad" class="form-control mr-2 mb-2">
            <option value="">Todas las entidades</option>
            <?php foreach ($entidades as $valor => $texto): ?>
                <option value="<?= $valor ?>" <?= $filtros['entidad'] === $valor ? 'selected' : '' ?>><?= $texto ?></option>
            <?php endforeach ?>
        </select>

        <select name="accion" class="form-control mr-2 mb-2">
            <option value="">Todas las acciones</option>
            <?php foreach ($acciones as $valor => $texto): ?>
                <option value="<?= $valor ?>" <?= $filtros['accion'] === $valor ? 'selected' : '' ?>><?= $texto ?></option>
            <?php endforeach ?>
        </select>

        <select name="usuario" class="form-control mr-2 mb-2">
            <option value="">Todos los usuarios</option>
            <?php foreach ($usuarios as $usuario): ?>
                <option value="<?= esc($usuario['id']) ?>" <?= $filtros['usuario'] === (string) $usuario['id'] ? 'selected' : '' ?>>
                    <?= esc($usuario['nombre']) ?>
                </option>
            <?php endforeach ?>
        </select>

        <label for="desde" class="mr-1 mb-2">Desde</label>
        <input type="date" id="desde" name="desde" class="form-control mr-2 mb-2" value="<?= esc($filtros['desde']) ?>">

        <label for="hasta" class="mr-1 mb-2">Hasta</label>
        <input type="date" id="hasta" name="hasta" class="form-control mr-2 mb-2" value="<?= esc($filtros['hasta']) ?>">

        <button type="submit" class="btn btn-outline-secondary mb-2">Filtrar</button>
        
        <label for="per_page" class="ml-3 mr-2 mb-2">Por página</label>
        <select name="per_page" id="per_page" class="form-control mb-2" onchange="this.form.submit()">
            <?php foreach ([5, 10, 20, 50] as $opcion): ?>
                <option value="<?= $opcion ?>"<?php if ($opcion === $porPagina): ?> selected<?php endif ?>><?= $opcion ?></option>
            <?php endforeach ?>
        </select>
    </form>

    <?php if ($movimientos === []): ?>
        <p class="text-muted">No se encontraron movimientos.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Usuario</th>
                        <th>Acción</th>
                        <th>Entidad</th>
                        <th>Antes</th>
                        <th>Después</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($movimientos as $movimiento): ?>
                        <tr>
                            <td><?= esc($movimiento['creado_en']) ?></td>
                            <td><?= esc($movimiento['usuario'] ?? 'Sistema') ?></td>
                            <td><?= esc($acciones[$movimiento['accion']] ?? $movimiento['accion']) ?></td>
                            <td>
                                <?= esc($entidades[$movimiento['entidad']] ?? $movimiento['entidad']) ?>
                                #<?= esc($movimiento['entidad_id']) ?>
                            </td>
                            <td class="text-break"><small><?= esc($movimiento['valores_antes']) ?></small></td>
                            <td class="text-break"><small><?= esc($movimiento['valores_despues']) ?></small></td>
                            <td><?= esc($movimiento['ip']) ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <?= $paginador->links() ?>
    <?php endif ?>
<?= $this->endSection() ?>