<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>
    <p>Bienvenido, <?= esc($nombre) ?>.</p>
<?= $this->endSection() ?>