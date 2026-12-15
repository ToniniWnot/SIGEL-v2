<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?>Préstamos<?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <?php
    // Texto y color de cada estado
    $textos  = ['solicitado' => 'Solicitado', 'aprobado' => 'Aprobado', 'entregado' => 'Entregado', 'devuelto' => 'Devuelto', 'cancelado' => 'Cancelado'];
    $colores = ['solicitado' => 'secondary', 'aprobado' => 'info', 'entregado' => 'primary', 'devuelto' => 'success', 'cancelado' => 'danger'];
    // Botones de cada estado: el texto y el color
    $botones = [
        'solicitado' => ['aprobar' => ['Aprobar', 'success'], 'cancelar' => ['Cancelar', 'danger']],
        'aprobado'   => ['entregar' => ['Entregar', 'primary'], 'cancelar' => ['Cancelar', 'danger']],
    ];
    ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Préstamos</h2>
        <a href="<?= url_to('prestamos.nuevo') ?>" class="btn btn-primary">Nuevo préstamo</a>
    </div>

    <form method="get" action="<?= url_to('prestamos.index') ?>" class="form-inline mb-3">
        <input type="text" name="buscar" class="form-control mr-2" value="<?= esc($buscar) ?>" placeholder="Buscar por profesor, equipo o estado" maxlength="100" size="35">
        <button type="submit" class="btn btn-outline-secondary mr-3">Buscar</button>
        <label for="per_page" class="mr-2">Por página</label>
        <select name="per_page" id="per_page" class="form-control" onchange="this.form.submit()">
            <?php foreach ([5, 10, 20, 50] as $opcion): ?>
                <option value="<?= $opcion ?>"<?php if ($opcion === $porPagina): ?> selected<?php endif ?>><?= $opcion ?></option>
            <?php endforeach ?>
        </select>
    </form>

    <?php if ($prestamos === []): ?>
        <p class="text-muted">No se encontraron préstamos.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Profesor</th>
                        <th>Equipos</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Estado</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prestamos as $prestamo): ?>
                        <tr>
                            <td><?= esc($prestamo['id']) ?></td>
                            <td><?= esc($prestamo['profesor']) ?></td>
                            <td><?= esc($prestamo['equipos']) ?></td>
                            <td><?= esc(date('d/m/Y H:i', strtotime($prestamo['fecha_inicio']))) ?></td>
                            <td><?= esc(date('d/m/Y H:i', strtotime($prestamo['fecha_fin']))) ?></td>
                            <td>
                                <span class="badge badge-<?= esc($colores[$prestamo['estado']] ?? 'secondary') ?>">
                                    <?= esc($textos[$prestamo['estado']] ?? $prestamo['estado']) ?>
                                </span>
                            </td>
                            <td class="text-right">
                                <?php foreach ($botones[$prestamo['estado']] ?? [] as $accion => $boton): ?>
                                    <form method="post" action="<?= url_to('prestamos.' . $accion, $prestamo['id']) ?>" class="d-inline"
                                          <?= $accion === 'cancelar' ? "onsubmit=\"return confirm('¿Cancelar este préstamo?');\"" : '' ?>>
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-<?= $boton[1] ?>"><?= $boton[0] ?></button>
                                    </form>
                                <?php endforeach ?>
                                <?php if ($prestamo['estado'] === 'entregado'): ?>
                                    <a href="<?= url_to('prestamos.devolver', $prestamo['id']) ?>" class="btn btn-sm btn-outline-success">Devolver</a>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <?= $paginador->links() ?>
    <?php endif ?>
<?= $this->endSection() ?>