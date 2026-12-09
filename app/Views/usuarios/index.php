<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?>Usuarios<?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Usuarios</h2>
        <a href="<?= url_to('usuarios.nuevo') ?>" class="btn btn-primary">Nuevo usuario</a>
    </div>

    <form method="get" action="<?= url_to('usuarios.index') ?>" class="form-inline mb-3">
        <input type="text" name="buscar" class="form-control mr-2" value="<?= esc($buscar) ?>" placeholder="Buscar por nombre o correo" maxlength="100" size="30">
        <button type="submit" class="btn btn-outline-secondary mr-3">Buscar</button>

        <label for="per_page" class="mr-2">Por página</label>
        <select name="per_page" id="per_page" class="form-control" onchange="this.form.submit()">
            <?php foreach ([5, 10, 20, 50] as $opcion): ?>
                <option value="<?= $opcion ?>"<?php if ($opcion === $porPagina): ?> selected<?php endif ?>><?= $opcion ?></option>
            <?php endforeach ?>
        </select>
    </form>

    <?php if ($usuarios === []): ?>
        <p class="text-muted">No se encontraron usuarios.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?= esc($usuario['nombre']) ?></td>
                            <td><?= esc($usuario['email']) ?></td>
                            <td><?= esc($usuario['rol']) ?></td>
                            <td>
                                <?php if ($usuario['active']): ?>
                                    <span class="badge badge-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Inactivo</span>
                                <?php endif ?>
                            </td>
                            <td class="text-right">
                                <a href="<?= url_to('usuarios.editar', $usuario['id']) ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                <?php // Nadie puede eliminar su propia cuenta; el servidor también lo revisa ?>
                                <?php if ((int) $usuario['id'] !== $miId): ?>
                                    <form method="post" action="<?= url_to('usuarios.eliminar', $usuario['id']) ?>" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar este usuario?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <?= $paginador->links() ?>
    <?php endif ?>
<?= $this->endSection() ?>