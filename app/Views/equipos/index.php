<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Equipos</title>
</head>
<body>
    <h1>Equipos</h1>

    <p><a href="<?= url_to('equipos.nuevo') ?>">Nuevo equipo</a></p>

    <?php if (session()->getFlashdata('mensaje')): ?>
        <p><?= esc(session()->getFlashdata('mensaje')) ?></p>
    <?php endif ?>

    <?php if (session()->getFlashdata('error')): ?>
        <p><?= esc(session()->getFlashdata('error')) ?></p>
    <?php endif ?>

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
</body>
</html>