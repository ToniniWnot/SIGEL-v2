<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?>Reservas por usuario<?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <h2 class="mb-3">Reservas por usuario</h2>

    <ul class="nav nav-tabs mb-3">
        <li class="nav-item"><a class="nav-link" href="<?= url_to('reportes.uso') ?>">Mayor uso</a></li>
        <li class="nav-item"><a class="nav-link active" href="<?= url_to('reportes.reservas') ?>">Reservas por usuario</a></li>
    </ul>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= esc($error) ?></div>
    <?php endif ?>

    <form method="get" action="<?= url_to('reportes.reservas') ?>" class="form-inline mb-3">
        <label for="desde" class="mr-2">Desde</label>
        <input type="date" id="desde" name="desde" class="form-control mr-3" value="<?= esc($desde) ?>">

        <label for="hasta" class="mr-2">Hasta</label>
        <input type="date" id="hasta" name="hasta" class="form-control mr-3" value="<?= esc($hasta) ?>">

        <label for="usuario" class="mr-2">Usuario</label>
        <select name="usuario" id="usuario" class="form-control mr-3">
            <option value="">Todos</option>
            <?php foreach ($usuarios as $usuario): ?>
                <option value="<?= esc($usuario['id']) ?>"<?php if ((int) $usuario['id'] === $usuarioId): ?> selected<?php endif ?>><?= esc($usuario['nombre']) ?></option>
            <?php endforeach ?>
        </select>

        <label for="per_page" class="mr-2">Por página</label>
        <select name="per_page" id="per_page" class="form-control mr-3">
            <?php foreach ([5, 10, 20, 50] as $opcion): ?>
                <option value="<?= $opcion ?>"<?php if ($opcion === $porPagina): ?> selected<?php endif ?>><?= $opcion ?></option>
            <?php endforeach ?>
        </select>

        <button type="submit" class="btn btn-outline-secondary">Consultar</button>
    </form>

    <?php $filtros = http_build_query(['desde' => $desde, 'hasta' => $hasta, 'usuario' => $usuarioId]) ?>
    <div class="mb-3">
        <a href="<?= url_to('reportes.reservas.imprimir') . '?' . esc($filtros) ?>" class="btn btn-outline-primary">Vista para imprimir</a>
        <a href="<?= url_to('reportes.reservas.csv') . '?' . esc($filtros) ?>" class="btn btn-outline-success">Descargar CSV</a>
    </div>

    <?php if ($reservas === []): ?>
        <p class="text-muted">No hay reservas con esos filtros.</p>
    <?php else: ?>
        <?= view('reportes/tabla_reservas', ['reservas' => $reservas]) ?>
        <?= $paginador->links() ?>
    <?php endif ?>
<?= $this->endSection() ?>