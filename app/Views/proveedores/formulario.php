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
                            <input type="text" class="form-control" id="nombre" name="nombre" maxlength="100" required
                                   value="<?= esc($proveedor['nombre']) ?>">
                        </div>

                        <div class="form-group">
                            <label for="contacto_nombre">Nombre de contacto</label>
                            <input type="text" class="form-control" id="contacto_nombre" name="contacto_nombre" maxlength="100"
                                   value="<?= esc($proveedor['contacto_nombre']) ?>">
                        </div>

                        <div class="form-group">
                            <label for="correo">Correo</label>
                            <input type="email" class="form-control" id="correo" name="correo" maxlength="150"
                                   value="<?= esc($proveedor['correo']) ?>">
                        </div>

                        <div class="form-group">
                            <label for="telefono">Teléfono</label>
                            <input type="text" class="form-control" id="telefono" name="telefono" maxlength="30"
                                   value="<?= esc($proveedor['telefono']) ?>">
                        </div>

                        <div class="form-group">
                            <label for="descripcion">Información general</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" maxlength="1000"><?= esc($proveedor['descripcion']) ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="<?= url_to('proveedores.index') ?>" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>