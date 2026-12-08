<?= $this->extend('layouts/main') ?>

<?= $this->section('titulo') ?>Iniciar sesión<?= $this->endSection() ?>

<?= $this->section('contenido') ?>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <?php if (session('message') !== null): ?>
                <div class="alert alert-success"><?= esc(session('message')) ?></div>
            <?php endif ?>

            <?php foreach (session('errors') ?? [] as $error): ?>
                <div class="alert alert-danger"><?= esc($error) ?></div>
            <?php endforeach ?>

            <div class="card">
                <div class="card-header text-center">
                    <h4>Iniciar sesión</h4>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= url_to('login') ?>">
                        <?= csrf_field() ?>

                        <div class="form-group">
                            <label for="email">Correo</label>
                            <input type="email" class="form-control" id="email" name="email" maxlength="150" required value="<?= old('email') ?>">
                        </div>

                        <div class="form-group">
                            <label for="password">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <div class="form-group form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                            <label class="form-check-label" for="remember">Recordarme</label>
                        </div>

                        <button type="submit" class="btn btn-primary">Iniciar sesión</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>