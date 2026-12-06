<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>
    <h1>Usuarios</h1>

    <p><a href="<?= url_to('usuarios.nuevo') ?>">Nuevo usuario</a></p>

    <form method="get" action="<?= url_to('usuarios.index') ?>">
        <input type="search" name="buscar" value="<?= esc($buscar) ?>" placeholder="Nombre o correo">
        <button type="submit">Buscar</button>
    </form>

    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Rol</th>
            <th>Activo</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($usuarios as $usuario): ?>
            <tr>
                <td><?= esc($usuario['nombre']) ?></td>
                <td><?= esc($usuario['email']) ?></td>
                <td><?= esc($usuario['rol']) ?></td>
                <td>
                    <?php if ($usuario['active']): ?>
                        Sí
                    <?php else: ?>
                        No
                    <?php endif ?>
                </td>
                <td>
                    <a href="<?= url_to('usuarios.editar', $usuario['id']) ?>">Editar</a>
                    <?php if ((int) $usuario['id'] !== $miId): ?>
                        <form method="post" action="<?= url_to('usuarios.eliminar', $usuario['id']) ?>">
                            <?= csrf_field() ?>
                            <button type="submit">Eliminar</button>
                        </form>
                    <?php endif ?>
                </td>
            </tr>
        <?php endforeach ?>
    </table>

    <?php if ($usuarios === []): ?>
        <p>No hay usuarios que coincidan.</p>
    <?php endif ?>

    <?= $paginador->links() ?>
<?= $this->endSection() ?>