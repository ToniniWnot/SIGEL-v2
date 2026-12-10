<?php 

namespace App\Services;

use App\Models\CategoriaModel;
use App\Models\EquipoModel;
use App\Models\PrestamoModel;
use App\Models\UsuarioModel;

class PrestamoService
{
    
    // Crea un préstamo, devuelve null si se guardó o el mensaje de error
    public function crear(array $datos, int $operadorId): ?string
    {
        $error = $this->revisarDatos($datos);

        if ($error !== null) {
            return $error;
        }

        // Quita los equipos repetidos
        $equipoIds = array_unique($datos['equipos']);

        $db = db_connect();
        $db->transException(true)->transStart();

        $error = $this->revisarEquipos($equipoIds, $datos['fecha_inicio'], $datos['fecha_fin']);

        if ($error === null) {
            $prestamos = model(PrestamoModel::class);
            $prestamos->insert([
                'usuario_id'   => $datos['profesor_id'],
                'operador_id'  => $operadorId,
                'fecha_inicio' => date('Y-m-d H:i:s', strtotime($datos['fecha_inicio'])),
                'fecha_fin'    => date('Y-m-d H:i:s', strtotime($datos['fecha_fin'])),
            ]);
            $prestamos->agregarEquipos($prestamos->getInsertID(), $equipoIds);
        }

        $db->transComplete();

        return $error;
    }

    // Revisa el profesor y las fechas, devuelve null si están bien o el mensaje de error
    private function revisarDatos(array $datos): ?string {
        $profesores = model(UsuarioModel::class)->profesores();

        if (! in_array($datos['profesor_id'], array_column($profesores, 'id'))) {
            return 'El profesor elegido no es válido.';
        }

        $inicio = strtotime($datos['fecha_inicio']);
        $fin = strtotime($datos['fecha_fin']);

        if ($fin <= $inicio) {
            return 'La devolución debe ser después del inicio.';
        }

        // 'today' me indica que es el dia de hoy a las 00:00
        if ($inicio < strtotime('today')) {
            return 'El préstamo no puede empezar en un día que ya pasó.';
        }

        return null;
    }

    // Revisa los equipos elegidos, devuelve null si están bien o el mensaje de error
    private function revisarEquipos(array $equipoIds, string $inicio, string $fin): ?string {
        // Lee los equipos y los bloquea
        $equipos = model(EquipoModel::class)->bloquear($equipoIds);

        // Si llegan menos filas que ids, alguno no existe o ya fue eliminado
        if (count($equipos) !== count($equipoIds)) {
            return 'Alguno de los equipos elegidos no existe.';
        }

        foreach ($equipos as $equipo) {
            // El estado del equipo tiene que ser 'disponible'
            if ($equipo['estado'] !== 'disponible') {
                return 'Alguno de los equipos elegidos no está disponible.';
            }
        }

        $diasMaximo = model(CategoriaModel::class)->diasMaximos(array_column($equipos, 'categoria_id'));

        // 86400 son los segundos que tiene un día
        if (strtotime($fin) - strtotime($inicio) > $diasMaximo * 86400) {
            return "El préstamo no puede durar más de $diasMaximo día(s).";
        }

        $desde = date('Y-m-d H:i:s', strtotime($inicio));
        $hasta = date('Y-m-d H:i:s', strtotime($fin));

        if (model(PrestamoModel::class)->hayTraslape($equipoIds, $desde, $hasta)) {
            return 'Alguno de los equipos ya está reservado en esas fechas.';
        }

        return null;
    }
}