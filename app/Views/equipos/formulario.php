<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title><?= esc($titulo) ?></title>
</head>
<body>
    <h1><?= esc($titulo) ?></h1>

    <?php foreach ($errores as $error): ?>
        <p><?= esc($error) ?></p>
    <?php endforeach ?>

    <form method="post" action="<?= esc($accion) ?>">
        <?= csrf_field() ?>

        <p>
            <label>Código
                <input type="text" name="codigo" value="<?= esc($equipo['codigo']) ?>">
            </label>
        </p>
        <p>
            <label>Nombre
                <input type="text" name="nombre" value="<?= esc($equipo['nombre']) ?>">
            </label>
        </p>
        <p>
            <label>Categoría
                <select name="categoria_id">
                    <option value="">Elige una categoría</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= esc($categoria['id']) ?>" <?php if ($equipo['categoria_id'] == $categoria['id']): ?>selected<?php endif ?>>
                            <?= esc($categoria['nombre']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </label>
        </p>
        <p>
            <label>Proveedor
                <select name="proveedor_id">
                    <option value="" <?php if (empty($equipo['proveedor_id'])): ?>selected<?php endif ?>>Sin proveedor</option>
                    <?php foreach ($proveedores as $proveedor): ?>
                        <option value="<?= esc($proveedor['id']) ?>" <?php if ($equipo['proveedor_id'] == $proveedor['id']): ?>selected<?php endif ?>>
                            <?= esc($proveedor['nombre']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </label>
        </p>
        <p>
            <label>Estado
                <select name="estado">
                    <?php foreach (['disponible', 'mantenimiento', 'danado'] as $estado): ?>
                        <option value="<?= esc($estado) ?>" <?php if ($equipo['estado'] === $estado): ?>selected<?php endif ?>>
                            <?= esc($estado) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </label>
        </p>

        <button type="submit">Guardar</button>
    </form>

    <p><a href="<?= url_to('equipos.index') ?>">Volver</a></p>
</body>
</html>