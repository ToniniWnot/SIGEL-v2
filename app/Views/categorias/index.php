<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?>Categorías<?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Categorías</h2>
        <a href="<?= url_to('categorias.nueva') ?>" class="btn btn-primary">Nueva categoría</a>
    </div>

    <form method="get" action="<?= url_to('categorias.index') ?>" class="form-inline mb-3">
        <input type="text" name="buscar" class="form-control mr-2" value="<?= esc($buscar) ?>" placeholder="Buscar por nombre" maxlength="100">
        <button type="submit" class="btn btn-outline-secondary mr-3">Buscar</button>

        <label for="per_page" class="mr-2">Por página</label>
        <select name="per_page" id="per_page" class="form-control" onchange="this.form.submit()">
            <?php foreach ([5, 10, 20, 50] as $opcion): ?>
                <option value="<?= $opcion ?>"<?php if ($opcion === $porPagina): ?> selected<?php endif ?>><?= $opcion ?></option>
            <?php endforeach ?>
        </select>
    </form>

    <?php if ($categorias === []): ?>
        <p class="text-muted">No se encontraron categorías.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Días máximos de préstamo</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categorias as $categoria): ?>
                        <tr>
                            <td><?= esc($categoria['nombre']) ?></td>
                            <td><?= esc($categoria['dias_max_prestamo']) ?></td>
                            <td class="text-right">
                                <a href="<?= url_to('categorias.editar', $categoria['id']) ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form method="post" action="<?= url_to('categorias.eliminar', $categoria['id']) ?>" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar esta categoría?');">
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