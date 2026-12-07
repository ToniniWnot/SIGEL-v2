<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?>Inicio<?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <h2>Bienvenido, <?= esc($nombre) ?></h2>
    <p>Rol: <?= esc($rolActual) ?></p>
<?= $this->endSection() ?>