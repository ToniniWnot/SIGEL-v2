<?= $this->extend('layouts/principal') ?>

<?= $this->section('contenido') ?>
    <h1>Categorías</h1>

    <p><a href="<?= url_to('categorias.nueva') ?>">Nueva categoría</a></p>

    <form method="get" action="<?= url_to('categorias.index') ?>">
        <input type="search" name="buscar" value="<?= esc($buscar) ?>" placeholder="Nombre">
        <button type="submit">Buscar</button>
    </form>

    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Días máximos</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($categorias as $categoria): ?>
            <tr>
                <td><?= esc($categoria['nombre']) ?></td>
                <td><?= esc($categoria['dias_max_prestamo']) ?></td>
                <td>
                    <a href="<?= url_to('categorias.editar', $categoria['id']) ?>">Editar</a>
                    <form method="post" action="<?= url_to('categorias.eliminar', $categoria['id']) ?>">
                        <?= csrf_field() ?>
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach ?>
    </table>

    <?php if ($categorias === []): ?>
        <p>No hay categorías que coincidan.</p>
    <?php endif ?>

    <?= $paginador->links() ?>
<?= $this->endSection() ?>