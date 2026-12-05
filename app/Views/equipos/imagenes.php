<?= $this->extend('layouts/principal') ?>

<?= $this->section('contenido') ?>
    <h1>Imágenes de <?= esc($equipo['codigo']) ?> (<?= esc($equipo['nombre']) ?>)</h1>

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
<?= $this->endSection() ?>