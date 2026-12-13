<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?>Equipos<?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <?php
    // Texto y color de cada estado, como en el Proyecto 1
    $textos  = ['disponible' => 'Disponible', 'mantenimiento' => 'En mantenimiento', 'danado' => 'Dañado'];
    $colores = ['disponible' => 'success', 'mantenimiento' => 'warning', 'danado' => 'danger'];

    // Solo el administrador ve los botones para cambiar equipos
    $esAdmin = $rolActual === 'administrador';
    ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Equipos</h2>
        <?php if ($esAdmin): ?>
            <a href="<?= url_to('equipos.nuevo') ?>" class="btn btn-primary">Nuevo equipo</a>
        <?php endif ?>
    </div>

    <form method="get" action="<?= url_to('equipos.index') ?>" class="form-inline mb-3">
        <input type="text" name="buscar" class="form-control mr-2" value="<?= esc($buscar) ?>" placeholder="Buscar por código, nombre o categoría" maxlength="100" size="35">
        <button type="submit" class="btn btn-outline-secondary mr-3">Buscar</button>

        <label for="per_page" class="mr-2">Por página</label>
        <select name="per_page" id="per_page" class="form-control" onchange="this.form.submit()">
            <?php foreach ([5, 10, 20, 50] as $opcion): ?>
                <option value="<?= $opcion ?>"<?php if ($opcion === $porPagina): ?> selected<?php endif ?>><?= $opcion ?></option>
            <?php endforeach ?>
        </select>
    </form>

    <?php if ($equipos === []): ?>
        <p class="text-muted">No se encontraron equipos.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Proveedor</th>
                        <th>Estado</th>
                        <?php if ($esAdmin): ?>
                            <th class="text-right">Acciones</th>
                        <?php endif ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($equipos as $equipo): ?>
                        <tr>
                            <td><a href="<?= url_to('equipos.imagenes', $equipo['id']) ?>"><?= esc($equipo['codigo']) ?></a></td>
                            <td><?= esc($equipo['nombre']) ?></td>
                            <td><?= esc($equipo['categoria']) ?></td>
                            <td><?= esc($equipo['proveedor'] ?? 'Sin proveedor') ?></td>
                            <td>
                                <span class="badge badge-<?= $colores[$equipo['estado']] ?? 'secondary' ?>">
                                    <?= esc($textos[$equipo['estado']] ?? $equipo['estado']) ?>
                                </span>
                            </td>
                            <?php if ($esAdmin): ?>
                                <td class="text-right">
                                    <a href="<?= url_to('equipos.editar', $equipo['id']) ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                    <form method="post" action="<?= url_to('equipos.eliminar', $equipo['id']) ?>" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar este equipo?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                </td>
                            <?php endif ?>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <?= $paginador->links() ?>
    <?php endif ?>
<?= $this->endSection() ?>