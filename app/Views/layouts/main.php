<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIGEL</title>
    <!-- Bootstrap 4.5.2, el mismo del Proyecto 1 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4">
        <a class="navbar-brand" href="<?= site_url('/') ?>">SIGEL</a>
        <?php if (auth()->loggedIn()): ?>
            <a class="btn btn-outline-light btn-sm" href="<?= url_to('logout') ?>">Salir</a>
        <?php endif ?>
    </nav>

    <div class="container">
        <?php if (session()->getFlashdata('mensaje')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('mensaje')) ?></div>
        <?php endif ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif ?>

        <?= $this->renderSection('contenido') ?>
    </div>
</body>
</html>