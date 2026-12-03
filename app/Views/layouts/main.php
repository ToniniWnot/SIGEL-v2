<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>SIGEL</title>
</head>
<body>
    <h1>SIGEL</h1>

    <?php if (session()->getFlashdata('mensaje')): ?>
        <p><?= esc(session()->getFlashdata('mensaje')) ?></p>
    <?php endif ?>

    <?php if (session()->getFlashdata('error')): ?>
        <p><?= esc(session()->getFlashdata('error')) ?></p>
    <?php endif ?>

    <?= $this->renderSection('contenido') ?>
</body>
</html>