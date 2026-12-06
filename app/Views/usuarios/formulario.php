<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>
    <h1><?= esc($titulo) ?></h1>

    <?php foreach ($errores as $error): ?>
        <p><?= esc($error) ?></p>
    <?php endforeach ?>

    <form method="post" action="<?= esc($accion) ?>">
        <?= csrf_field() ?>

        <p>
            <label>Nombre
                <input type="text" name="nombre" value="<?= esc($usuario['nombre']) ?>">
            </label>
        </p>
        <p>
            <label>Correo
                <input type="text" name="email" value="<?= esc($usuario['email']) ?>">
            </label>
        </p>
        <p>
            <label>Rol
                <select name="rol_id">
                    <option value="">Elige un rol</option>
                    <?php foreach ($roles as $rol): ?>
                        <option value="<?= esc($rol['id']) ?>" <?php if ($usuario['rol_id'] == $rol['id']): ?>selected<?php endif ?>>
                            <?= esc($rol['nombre']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </label>
        </p>
        <p>
            <label>Contraseña
                <input type="password" name="password" value="" autocomplete="new-password">
            </label>
            Los profesores no llevan contraseña. Al editar, déjala vacía para conservar la actual.
        </p>
        <p>
            <label>
                <input type="checkbox" name="activo" value="1" <?php if ($usuario['activo'] == 1): ?>checked<?php endif ?>>
                Activo
            </label>
        </p>

        <button type="submit">Guardar</button>
    </form>

    <p><a href="<?= url_to('usuarios.index') ?>">Volver</a></p>
<?= $this->endSection() ?>