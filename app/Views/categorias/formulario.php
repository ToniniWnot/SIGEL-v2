<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?><?= esc($titulo) ?><?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <?php foreach ($errores as $error): ?>
                <div class="alert alert-danger"><?= esc($error) ?></div>
            <?php endforeach ?>

            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><?= esc($titulo) ?></h4>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= esc($accion) ?>">
                        <?= csrf_field() ?>

                        <div class="form-group">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" maxlength="80" required
                                   value="<?= esc($categoria['nombre']) ?>">
                        </div>

                        <div class="form-group">
                            <label for="dias_max_prestamo">Días máximos de préstamo</label>
                            <input type="number" class="form-control" id="dias_max_prestamo" name="dias_max_prestamo"
                                   min="1" max="365" required value="<?= esc($categoria['dias_max_prestamo']) ?>">
                            <small class="form-text text-muted">Un préstamo de un equipo de esta categoría no puede durar más que esto.</small>
                        </div>

                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="<?= url_to('categorias.index') ?>" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>