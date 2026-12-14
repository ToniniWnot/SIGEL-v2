<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?>Calendario<?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <?php
    $nombresDias = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];

    // Los enlaces a otras semanas conservan la categoría elegida
    $enlace = url_to('calendario.index') . '?categoria=' . $categoriaId . '&semana=';
    ?>

    <h2 class="mb-3">Calendario</h2>

    <?php if ($errorFiltro !== ''): ?>
        <div class="alert alert-danger"><?= esc($errorFiltro) ?></div>
    <?php endif ?>

    <form method="get" action="<?= url_to('calendario.index') ?>" class="form-inline mb-3">
        <label for="semana" class="mr-2">Semana del</label>
        <input type="date" id="semana" name="semana" class="form-control mr-2" value="<?= esc($fecha) ?>">

        <select name="categoria" class="form-control mr-2">
            <option value="0">Todas las categorías</option>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?= esc($categoria['id']) ?>"<?php if ((int) $categoria['id'] === $categoriaId): ?> selected<?php endif ?>><?= esc($categoria['nombre']) ?></option>
            <?php endforeach ?>
        </select>

        <button type="submit" class="btn btn-outline-secondary">Ver</button>
    </form>

    <div class="d-flex justify-content-between mb-2">
        <a href="<?= esc($enlace . $semanaAnterior) ?>" class="btn btn-sm btn-outline-primary">&laquo; Semana anterior</a>
        <a href="<?= esc($enlace . $semanaSiguiente) ?>" class="btn btn-sm btn-outline-primary">Semana siguiente &raquo;</a>
    </div>

    <?php if ($filas === []): ?>
        <p class="text-muted">No se encontraron equipos.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Equipo</th>
                        <?php foreach ($dias as $numero => $dia): ?>
                            <th><?= $nombresDias[$numero] ?> <?= date('d/m', strtotime($dia)) ?></th>
                        <?php endforeach ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filas as $fila): ?>
                        <tr>
                            <td><?= esc($fila['equipo']['codigo']) ?> - <?= esc($fila['equipo']['nombre']) ?></td>
                            <?php foreach ($fila['celdas'] as $dia => $estado): ?>
                                <td>
                                    <?= view_cell('App\Cells\CalendarioCell::celda', [
                                        'estado'     => $estado,
                                        'equipoId'   => $fila['equipo']['id'],
                                        'dia'        => $dia,
                                        'esOperador' => $rolActual === 'operador',
                                    ]) ?>
                                </td>
                            <?php endforeach ?>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
<?= $this->endSection() ?>