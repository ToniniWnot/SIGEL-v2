<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?>Equipos de mayor uso<?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <h2 class="mb-3">Equipos de mayor uso</h2>

    <ul class="nav nav-tabs mb-3">
        <li class="nav-item"><a class="nav-link active" href="<?= url_to('reportes.uso') ?>">Mayor uso</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= url_to('reportes.reservas') ?>">Reservas por usuario</a></li>
    </ul>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= esc($error) ?></div>
    <?php endif ?>

    <form method="get" action="<?= url_to('reportes.uso') ?>" class="form-inline mb-3">
        <label for="desde" class="mr-2">Desde</label>
        <input type="date" id="desde" name="desde" class="form-control mr-3" value="<?= esc($desde) ?>">

        <label for="hasta" class="mr-2">Hasta</label>
        <input type="date" id="hasta" name="hasta" class="form-control mr-3" value="<?= esc($hasta) ?>">

        <label for="per_page" class="mr-2">Por página</label>
        <select name="per_page" id="per_page" class="form-control mr-3">
            <?php foreach ([5, 10, 20, 50] as $opcion): ?>
                <option value="<?= $opcion ?>"<?php if ($opcion === $porPagina): ?> selected<?php endif ?>><?= $opcion ?></option>
            <?php endforeach ?>
        </select>

        <button type="submit" class="btn btn-outline-secondary">Consultar</button>
    </form>

    <?php $plazo = http_build_query(['desde' => $desde, 'hasta' => $hasta]) ?>
    <div class="mb-3">
        <a href="<?= url_to('reportes.uso.imprimir') . '?' . esc($plazo) ?>" class="btn btn-outline-primary">Vista para imprimir</a>
        <a href="<?= url_to('reportes.uso.csv') . '?' . esc($plazo) ?>" class="btn btn-outline-success">Descargar CSV</a>
    </div>

    <?php if ($equipos === []): ?>
        <p class="text-muted">No hay solicitudes en ese plazo.</p>
    <?php else: ?>
        <?= view('reportes/tabla_uso', [
            'equipos' => $equipos,
            'inicio'  => ($paginador->getCurrentPage() - 1) * $porPagina,
        ]) ?>
        <?= $paginador->links() ?>
    <?php endif ?>
<?= $this->endSection() ?>