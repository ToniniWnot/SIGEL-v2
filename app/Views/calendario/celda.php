<?php
// Texto y color de cada estado de una celda
$textos  = ['libre' => 'Libre', 'reservado' => 'Reservado', 'no_disponible' => 'No disponible', 'pasado' => 'Pasado'];
$colores = ['libre' => 'success', 'reservado' => 'info', 'no_disponible' => 'danger', 'pasado' => 'secondary'];
?>
<span class="badge badge-<?= $colores[$estado] ?>"><?= $textos[$estado] ?></span>

<?php if ($estado === 'libre' && $esOperador): ?>
    <a href="<?= url_to('prestamos.nuevo') ?>?equipo=<?= esc($equipoId) ?>&amp;fecha=<?= esc($dia) ?>" class="d-block small">Solicitar</a>
<?php endif ?>