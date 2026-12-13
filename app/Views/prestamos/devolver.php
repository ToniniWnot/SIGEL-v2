<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?>Devolver préstamo<?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Devolver préstamo #<?= esc($prestamo['id']) ?></h4>
                </div>
                <div class="card-body">
                    <p>
                        Profesor: <strong><?= esc($prestamo['profesor']) ?></strong><br>
                        Debía devolverlo el <?= esc(date('d/m/Y H:i', strtotime($prestamo['fecha_fin']))) ?>
                    </p>
                    <p class="text-muted">Indique en qué condición regresó cada equipo. Un equipo dañado queda fuera de servicio hasta que un administrador lo reactive.</p>

                    <form method="post" action="<?= url_to('prestamos.devolver.guardar', $prestamo['id']) ?>">
                        <?= csrf_field() ?>

                        <?php foreach ($equipos as $equipo): ?>
                            <div class="form-group border-bottom pb-2">
                                <div>
                                    <strong><?= esc($equipo['codigo']) ?></strong> - <?= esc($equipo['nombre']) ?>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" class="custom-control-input" id="b<?= esc($equipo['id']) ?>"
                                           name="condicion[<?= esc($equipo['id']) ?>]" value="bueno" checked>
                                    <label class="custom-control-label" for="b<?= esc($equipo['id']) ?>">Buen estado</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" class="custom-control-input" id="d<?= esc($equipo['id']) ?>"
                                           name="condicion[<?= esc($equipo['id']) ?>]" value="danado">
                                    <label class="custom-control-label" for="d<?= esc($equipo['id']) ?>">Dañado</label>
                                </div>
                            </div>
                        <?php endforeach ?>

                        <button type="submit" class="btn btn-success">Registrar devolución</button>
                        <a href="<?= url_to('prestamos.index') ?>" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>