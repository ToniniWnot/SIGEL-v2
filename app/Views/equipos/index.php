<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>
    <h1>Equipos</h1>

    <p><a href="<?= url_to('equipos.nuevo') ?>">Nuevo equipo</a></p>

    <form method="get" action="<?= url_to('equipos.index') ?>">
        <input type="search" name="buscar" value="<?= esc($buscar) ?>" placeholder="Código, nombre o categoría">
        <button type="submit">Buscar</button>
    </form>

    <table border="1">
        <tr>
            <th>Código</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Proveedor</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($equipos as $equipo): ?>
            <tr>
                <td><?= esc($equipo['codigo']) ?></td>
                <td><?= esc($equipo['nombre']) ?></td>
                <td><?= esc($equipo['categoria']) ?></td>
                <td>
                    <?php if ($equipo['proveedor'] === null): ?>
                        Sin proveedor
                    <?php else: ?>
                        <?= esc($equipo['proveedor']) ?>
                    <?php endif ?>
                </td>
                <td><?= esc($equipo['estado']) ?></td>
                <td>
                    <a href="<?= url_to('equipos.editar', $equipo['id']) ?>">Editar</a>
                    <a href="<?= url_to('equipos.imagenes', $equipo['id']) ?>">Imágenes</a>
                    <form method="post" action="<?= url_to('equipos.eliminar', $equipo['id']) ?>">
                        <?= csrf_field() ?>
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach ?>
    </table>

    <?php if ($equipos === []): ?>
        <p>No hay equipos que coincidan.</p>
    <?php endif ?>

    <?= $paginador->links() ?>
<?= $this->endSection() ?>