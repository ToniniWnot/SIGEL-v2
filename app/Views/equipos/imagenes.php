<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Imágenes del equipo</title>
</head>
<body>
    <h1>Imágenes de <?= esc($equipo['codigo']) ?> (<?= esc($equipo['nombre']) ?>)</h1>

    <?php if (session()->getFlashdata('mensaje')): ?>
        <p><?= esc(session()->getFlashdata('mensaje')) ?></p>
    <?php endif ?>

    <?php if (session()->getFlashdata('error')): ?>
        <p><?= esc(session()->getFlashdata('error')) ?></p>
    <?php endif ?>

    <?php foreach ($errores as $error): ?>
        <p><?= esc($error) ?></p>
    <?php endforeach ?>

    <p>Este equipo tiene <?= count($imagenes) ?> de 5 imágenes.</p>

    <?php foreach ($imagenes as $imagen): ?>
        <div>
            <img src="<?= url_to('imagenes.ver', $imagen['id']) ?>" width="150" alt="Imagen de <?= esc($equipo['nombre']) ?>">
            <form method="post" action="<?= url_to('imagenes.eliminar', $imagen['id']) ?>">
                <?= csrf_field() ?>
                <button type="submit">Eliminar</button>
            </form>
        </div>
    <?php endforeach ?>

    <h2>Subir una imagen</h2>
    <form method="post" action="<?= url_to('equipos.imagenes.subir', $equipo['id']) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="file" name="imagen" accept=".jpg,.jpeg,.png,.webp">
        <button type="submit">Subir</button>
    </form>

    <p><a href="<?= url_to('equipos.index') ?>">Volver</a></p>
</body>
</html>