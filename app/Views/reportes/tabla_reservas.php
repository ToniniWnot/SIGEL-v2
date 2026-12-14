<table class="table table-striped table-sm">
    <thead>
        <tr>
            <th>Usuario</th>
            <th>Código</th>
            <th>Equipo</th>
            <th>Inicio</th>
            <th>Fin</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($reservas as $reserva): ?>
            <tr>
                <td><?= esc($reserva['profesor']) ?></td>
                <td><?= esc($reserva['codigo']) ?></td>
                <td><?= esc($reserva['equipo']) ?></td>
                <td><?= esc(date('d/m/Y H:i', strtotime($reserva['fecha_inicio']))) ?></td>
                <td><?= esc(date('d/m/Y H:i', strtotime($reserva['fecha_fin']))) ?></td>
                <td><?= esc(ucfirst($reserva['estado'])) ?></td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>