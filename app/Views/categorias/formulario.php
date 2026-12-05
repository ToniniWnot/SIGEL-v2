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
            <label>Nombre
                <input type="text" name="nombre" value="<?= esc($categoria['nombre']) ?>">
            </label>
        </p>
        <p>
            <label>Días máximos de préstamo
                <input type="number" name="dias_max_prestamo" value="<?= esc($categoria['dias_max_prestamo']) ?>">
            </label>
        </p>

        <button type="submit">Guardar</button>
    </form>

    <p><a href="<?= url_to('categorias.index') ?>">Volver</a></p>
</body>
</html>