<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?>Equipos de mayor uso<?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <h2>Equipos de mayor uso</h2>
    <p>Del <?= esc(date('d/m/Y', strtotime($desde))) ?> al <?= esc(date('d/m/Y', strtotime($hasta))) ?></p>

    <div class="mb-3 d-print-none">
        <button type="button" class="btn btn-primary" onclick="window.print()">Imprimir</button>
        <a href="<?= url_to('reportes.uso') ?>" class="btn btn-secondary">Volver</a>
    </div>

    <?= view('reportes/tabla_uso', ['equipos' => $equipos, 'inicio' => 0]) ?>
<?= $this->endSection() ?>