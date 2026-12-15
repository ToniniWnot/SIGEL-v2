<table class="table table-striped table-sm">
    <thead>
        <tr>
            <th>#</th>
            <th>Código</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Solicitudes</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($equipos as $i => $equipo): ?>
            <tr>
                <td><?= $inicio + $i + 1 ?></td>
                <td><?= esc($equipo['codigo']) ?></td>
                <td><?= esc($equipo['nombre']) ?></td>
                <td><?= esc($equipo['categoria']) ?></td>
                <td><?= esc($equipo['solicitudes']) ?></td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>