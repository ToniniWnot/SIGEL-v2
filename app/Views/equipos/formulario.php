<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?><?= esc($titulo) ?><?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <?php $textos = ['disponible' => 'Disponible', 'mantenimiento' => 'En mantenimiento', 'danado' => 'Dañado']; ?>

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
                            <label for="codigo">Código</label>
                            <input type="text" class="form-control" id="codigo" name="codigo" maxlength="30" required
                                   value="<?= esc($equipo['codigo']) ?>">
                            <small class="form-text text-muted">Letras, números, punto, guion o guion bajo. Se guarda en mayúsculas.</small>
                        </div>

                        <div class="form-group">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" maxlength="100" required
                                   value="<?= esc($equipo['nombre']) ?>">
                        </div>

                        <div class="form-group">
                            <label for="categoria_id">Categoría</label>
                            <select class="form-control" id="categoria_id" name="categoria_id" required>
                                <option value="">Seleccione una categoría</option>
                                <?php foreach ($categorias as $categoria): ?>
                                    <option value="<?= esc($categoria['id']) ?>" <?php if ($equipo['categoria_id'] == $categoria['id']): ?>selected<?php endif ?>>
                                        <?= esc($categoria['nombre']) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="proveedor_id">Proveedor</label>
                            <select class="form-control" id="proveedor_id" name="proveedor_id">
                                <option value="">Sin proveedor</option>
                                <?php foreach ($proveedores as $proveedor): ?>
                                    <option value="<?= esc($proveedor['id']) ?>" <?php if ($equipo['proveedor_id'] == $proveedor['id']): ?>selected<?php endif ?>>
                                        <?= esc($proveedor['nombre']) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="estado">Estado</label>
                            <select class="form-control" id="estado" name="estado" required>
                                <?php foreach ($textos as $valor => $texto): ?>
                                    <option value="<?= esc($valor) ?>" <?php if ($equipo['estado'] === $valor): ?>selected<?php endif ?>>
                                        <?= esc($texto) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                            <small class="form-text text-muted">Un equipo en mantenimiento o dañado no se puede prestar.</small>
                        </div>

                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="<?= url_to('equipos.index') ?>" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>