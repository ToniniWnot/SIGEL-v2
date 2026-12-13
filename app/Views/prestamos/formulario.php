<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?>Nuevo préstamo<?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <?php foreach ($errores as $error): ?>
                <div class="alert alert-danger"><?= esc($error) ?></div>
            <?php endforeach ?>

            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Nuevo préstamo</h4>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= url_to('prestamos.crear') ?>">
                        <?= csrf_field() ?>

                        <div class="form-group">
                            <label for="profesor_id">Profesor que recibe el equipo</label>
                            <select class="form-control" id="profesor_id" name="profesor_id" required>
                                <option value="">Seleccione un profesor</option>
                                <?php foreach ($profesores as $profesor): ?>
                                    <option value="<?= esc($profesor['id']) ?>" <?= (string) $profesor['id'] === (string) $prestamo['profesor_id'] ? 'selected' : '' ?>>
                                        <?= esc($profesor['nombre']) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="fecha_inicio">Inicio</label>
                                <input type="datetime-local" class="form-control" id="fecha_inicio" name="fecha_inicio" required
                                       value="<?= esc($prestamo['fecha_inicio']) ?>">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="fecha_fin">Fin</label>
                                <input type="datetime-local" class="form-control" id="fecha_fin" name="fecha_fin" required
                                       value="<?= esc($prestamo['fecha_fin']) ?>">
                            </div>
                        </div>

                        <?php if ($recientes !== []): ?>
                            <div class="form-group">
                                <label>Consultados recientemente</label><br>
                                <?php foreach ($recientes as $reciente): ?>
                                    <button type="button" class="btn btn-sm btn-outline-secondary mb-1 btn-reciente"
                                            data-id="<?= esc($reciente['id']) ?>">
                                        <?= esc($reciente['codigo']) ?>
                                    </button>
                                <?php endforeach ?>
                            </div>
                        <?php endif ?>

                        <div class="form-group">
                            <label for="filtro">Equipos</label>
                            <input type="text" class="form-control mb-2" id="filtro" placeholder="Filtrar por código o nombre" autocomplete="off">
                            <?php if ($equipos === []): ?>
                                <p class="text-muted">No hay equipos disponibles para prestar.</p>
                            <?php endif ?>
                            <?php foreach ($equipos as $equipo): ?>
                                <?php $texto = $equipo['codigo'] . ' ' . $equipo['nombre'] . ' ' . $equipo['categoria']; ?>
                                <div class="custom-control custom-checkbox fila-equipo" data-texto="<?= esc(mb_strtolower($texto)) ?>">
                                    <input type="checkbox" class="custom-control-input" id="eq<?= esc($equipo['id']) ?>"
                                           name="equipos[]" value="<?= esc($equipo['id']) ?>"
                                           <?= in_array((string) $equipo['id'], $prestamo['equipos'], true) ? 'checked' : '' ?>>
                                    <label class="custom-control-label" for="eq<?= esc($equipo['id']) ?>">
                                        <?= esc($equipo['codigo'] . ' - ' . $equipo['nombre']) ?>
                                        <small class="text-muted">
                                            (<?= esc($equipo['categoria']) ?>, máx. <?= esc($equipo['dias_max_prestamo']) ?> días)
                                        </small>
                                    </label>
                                </div>
                            <?php endforeach ?>
                        </div>

                        <button type="submit" class="btn btn-primary">Registrar préstamo</button>
                        <a href="<?= url_to('prestamos.index') ?>" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Filtro de la lista de equipos: oculta los que no coinciden con lo escrito
        document.getElementById('filtro').addEventListener('input', function () {
            var texto = this.value.toLowerCase();
            document.querySelectorAll('.fila-equipo').forEach(function (fila) {
                fila.style.display = fila.dataset.texto.indexOf(texto) === -1 ? 'none' : '';
            });
        });

        // Los botones de recientes marcan la casilla de ese equipo
        document.querySelectorAll('.btn-reciente').forEach(function (boton) {
            boton.addEventListener('click', function () {
                document.getElementById('eq' + this.dataset.id).checked = true;
            });
        });
    </script>
<?= $this->endSection() ?>