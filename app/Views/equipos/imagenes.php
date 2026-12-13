<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?>Imágenes de <?= esc($equipo['codigo']) ?><?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <?php
    // Texto y color de cada estado, como en la lista de equipos
    $textos  = ['disponible' => 'Disponible', 'mantenimiento' => 'En mantenimiento', 'danado' => 'Dañado'];
    $colores = ['disponible' => 'success', 'mantenimiento' => 'warning', 'danado' => 'danger'];
    
    // Solo el administrador sube y elimina imágenes
    $esAdmin = $rolActual === 'administrador';
    ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0"><?= esc($equipo['codigo']) ?></h2>
        <a href="<?= url_to('equipos.index') ?>" class="btn btn-secondary">Volver</a>
    </div>

    <p><strong>Nombre:</strong> <?= esc($equipo['nombre']) ?></p>
    <p><strong>Categoría:</strong> <?= esc($equipo['categoria']) ?> (máximo <?= esc($equipo['dias_max_prestamo']) ?> días de préstamo)</p>
    <p>
        <strong>Estado:</strong>
        <span class="badge badge-<?= $colores[$equipo['estado']] ?? 'secondary' ?>">
            <?= esc($textos[$equipo['estado']] ?? $equipo['estado']) ?>
        </span>
    </p>

    <?php foreach ($errores as $error): ?>
        <div class="alert alert-danger"><?= esc($error) ?></div>
    <?php endforeach ?>

    <h4>Imágenes</h4>
    <?php if ($imagenes === []): ?>
        <p class="text-muted">Este equipo todavía no tiene imágenes.</p>
    <?php else: ?>
        <div class="row">
            <?php foreach ($imagenes as $imagen): ?>
                <div class="col-6 col-md-4 col-lg-3 mb-3">
                    <div class="card h-100">
                        <img src="<?= url_to('imagenes.ver', $imagen['id']) ?>" class="card-img-top"
                             alt="Imagen de <?= esc($equipo['codigo']) ?>" style="object-fit: cover; height: 160px;">
                        <?php if ($esAdmin): ?>
                            <div class="card-footer p-1 text-center">
                                <form method="post" action="<?= url_to('imagenes.eliminar', $imagen['id']) ?>"
                                      onsubmit="return confirm('¿Eliminar esta imagen?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </div>
                        <?php endif ?>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    <?php endif ?>

    <?php if ($esAdmin): ?>
        <div class="card mt-3">
            <div class="card-body">
                <form method="post" action="<?= url_to('equipos.imagenes.subir', $equipo['id']) ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="imagen">Agregar imagen</label>
                        <input type="file" class="form-control-file" id="imagen" name="imagen" accept=".jpg,.jpeg,.png,.webp" required>
                        <small class="form-text text-muted">JPG, PNG o WEBP, máximo 2 MB cada una y hasta 5 por equipo.</small>
                    </div>
                    <button type="submit" class="btn btn-primary">Subir</button>
                </form>
            </div>
        </div>
    <?php endif ?>
<?= $this->endSection() ?>