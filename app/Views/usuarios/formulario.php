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
                                   value="<?= esc($usuario['nombre']) ?>">
                        </div>

                        <div class="form-group">
                            <label for="email">Correo</label>
                            <input type="email" class="form-control" id="email" name="email" maxlength="150" required
                                   value="<?= esc($usuario['email']) ?>">
                        </div>

                        <div class="form-group">
                            <label for="rol_id">Rol</label>
                            <select class="form-control" id="rol_id" name="rol_id" required>
                                <option value="">Seleccione un rol</option>
                                <?php foreach ($roles as $rol): ?>
                                    <option value="<?= esc($rol['id']) ?>" <?php if ($usuario['rol_id'] == $rol['id']): ?>selected<?php endif ?>>
                                        <?= esc($rol['nombre']) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="password">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" maxlength="72" autocomplete="new-password">
                            <small class="form-text text-muted">Entre 8 y 72 caracteres. Los profesores no llevan contraseña. Al editar, déjela vacía para conservar la actual.</small>
                        </div>

                        <div class="form-group form-check">
                            <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1"
                                   <?php if ($usuario['activo'] == 1): ?>checked<?php endif ?>>
                            <label class="form-check-label" for="activo">Usuario activo</label>
                        </div>

                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="<?= url_to('usuarios.index') ?>" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>