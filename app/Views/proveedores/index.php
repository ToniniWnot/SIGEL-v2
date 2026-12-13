<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?>Proveedores<?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Proveedores</h2>
        <a href="<?= url_to('proveedores.nuevo') ?>" class="btn btn-primary">Nuevo proveedor</a>
    </div>

    <form method="get" action="<?= url_to('proveedores.index') ?>" class="form-inline mb-3">
        <input type="text" name="buscar" class="form-control mr-2" value="<?= esc($buscar) ?>" placeholder="Buscar por nombre" maxlength="100">
        <button type="submit" class="btn btn-outline-secondary mr-3">Buscar</button>

        <label for="per_page" class="mr-2">Por página</label>
        <select name="per_page" id="per_page" class="form-control" onchange="this.form.submit()">
            <?php foreach ([5, 10, 20, 50] as $opcion): ?>
                <option value="<?= $opcion ?>"<?php if ($opcion === $porPagina): ?> selected<?php endif ?>><?= $opcion ?></option>
            <?php endforeach ?>
        </select>
    </form>

    <?php if ($proveedores === []): ?>
        <p class="text-muted">No se encontraron proveedores.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Contacto</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($proveedores as $proveedor): ?>
                        <tr>
                            <td><?= esc($proveedor['nombre']) ?></td>
                            <td><?= esc($proveedor['contacto_nombre']) ?></td>
                            <td><?= esc($proveedor['correo']) ?></td>
                            <td><?= esc($proveedor['telefono']) ?></td>
                            <td class="text-right">
                                <a href="<?= url_to('proveedores.editar', $proveedor['id']) ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form method="post" action="<?= url_to('proveedores.eliminar', $proveedor['id']) ?>" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar este proveedor?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <?= $paginador->links() ?>
    <?php endif ?>
<?= $this->endSection() ?>