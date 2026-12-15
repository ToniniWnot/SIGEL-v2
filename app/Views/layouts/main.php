<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= $this->renderSection('titulo') ?> | SIGEL</title>
    <!-- Bootstrap 4.5.2, el mismo del Proyecto 1 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand navbar-dark bg-dark mb-4 d-print-none">
        <a class="navbar-brand" href="<?= site_url('/') ?>">SIGEL</a>

        <?php if (auth()->loggedIn()): ?>
            <ul class="navbar-nav mr-auto">
                <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= url_to('calendario.index') ?>">Calendario</a></li>
                <?php if (($rolActual ?? '') === 'operador'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url_to('prestamos.index') ?>">Préstamos</a></li>
                <?php endif ?>
                <?php if (($rolActual ?? '') === 'administrador'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url_to('usuarios.index') ?>">Usuarios</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url_to('categorias.index') ?>">Categorías</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url_to('proveedores.index') ?>">Proveedores</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url_to('equipos.index') ?>">Equipos</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url_to('bitacora.index') ?>">Bitácora</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url_to('reportes.uso') ?>">Reportes</a></li>
                <?php endif ?>
                <?php if (($rolActual ?? '') === 'operador'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= url_to('equipos.index') ?>">Equipos</a></li>
                <?php endif ?>
            </ul>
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