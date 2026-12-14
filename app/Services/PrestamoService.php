<?php 

namespace App\Services;

use App\Models\CategoriaModel;
use App\Models\EquipoModel;
use App\Models\PrestamoModel;
use App\Models\UsuarioModel;
use App\Models\BitacoraModel;
use App\Models\ConfiguracionModel;
use CodeIgniter\Events\Events;

class PrestamoService
{
    // Estados a los que se puede pasar desde cada estado
    private array $transiciones = [
        'solicitado' => ['aprobado', 'cancelado'],
        'aprobado'   => ['entregado', 'cancelado'],
        'entregado'  => ['devuelto'],
    ];

    // Cambia el estado de un préstamo, devuelve null si se pudo o el mensaje de error
    public function cambiarEstado(int $id, string $nuevo): ?string
    {
        $db = db_connect();
        $db->transException(true)->transStart();

        // Se bloquea el préstamo para que dos operadores no lo cambien a la vez
        $prestamos = model(PrestamoModel::class);
        $actual    = $prestamos->estadoBloqueado($id);

        $error = null;

        if ($actual === null) {
            $error = 'El préstamo no existe.';
        } elseif (! in_array($nuevo, $this->transiciones[$actual] ?? [], true)) {
            $error = 'Ese cambio de estado no está permitido.';
        } elseif ($nuevo === 'entregado') {
            $error = $this->revisarEntrega($id);
        }

        if ($error === null) {
            $prestamos->cambiarEstado($id, $nuevo);
            model(BitacoraModel::class)->registrar('editar', 'prestamo', $id, ['estado' => $actual], ['estado' => $nuevo]);
        }

        $db->transComplete();

        return $error;
    }

    // Registra la devolución de un préstamo entregado, devuelve null si se pudo o el mensaje de error
    public function devolver(int $id, array $condiciones): ?string
    {
        $db = db_connect();
        $db->transException(true)->transStart();

        // Se bloquea el préstamo para que dos operadores no lo devuelvan a la vez
        $prestamos = model(PrestamoModel::class);
        $actual    = $prestamos->estadoBloqueado($id);

        $error   = null;
        $equipos = [];
        $danados = [];

        if ($actual === null) {
            $error = 'El préstamo no existe.';
        } elseif (! in_array('devuelto', $this->transiciones[$actual] ?? [], true)) {
            $error = 'Solo se pueden devolver los préstamos entregados.';
        } else {
            $equipos = $prestamos->equiposDe($id);
            $error   = $this->revisarCondiciones($equipos, $condiciones);
        }

        if ($error === null) {
            foreach ($equipos as $equipo) {
                $condicion = $condiciones[$equipo['id']];
                $prestamos->registrarDevolucion($id, $equipo['id'], $condicion);

                // Un equipo dañado deja de poder prestarse
                if ($condicion === 'danado') {
                    model(EquipoModel::class)->update($equipo['id'], ['estado' => 'danado']);
                    $danados[] = $equipo['codigo'];
                }
            }

            $prestamos->cambiarEstado($id, 'devuelto');
            model(BitacoraModel::class)->registrar(
                'editar',
                'prestamo',
                $id,
                ['estado' => $actual],
                ['estado' => 'devuelto', 'condiciones' => $condiciones]
            );
        }

        $db->transComplete();

        // El evento se dispara cuando la devolución ya quedó guardada
        if ($error === null && $danados !== []) {
            Events::trigger('equipo_danado', $id, $danados);
        }
        
        return $error;
    }

    // Tiene que venir la condición de cada equipo del préstamo, ni más ni menos
    private function revisarCondiciones(array $equipos, array $condiciones): ?string
    {
        if (count($condiciones) !== count($equipos)) {
            return 'Debes indicar la condición de cada equipo del préstamo.';
        }

        foreach ($equipos as $equipo) {
            if (! isset($condiciones[$equipo['id']])) {
                return 'Debes indicar la condición de cada equipo del préstamo.';
            }
        }

        return null;
    }

    // Para entregar, los equipos tienen que seguir disponibles
    private function revisarEntrega(int $id): ?string
    {
        $ids     = array_column(model(PrestamoModel::class)->equiposDe($id), 'id');
        $equipos = model(EquipoModel::class)->bloquear($ids);

        // Si llegan menos filas que ids, alguno fue eliminado
        if (count($equipos) !== count($ids)) {
            return 'Alguno de los equipos ya no existe.';
        }

        foreach ($equipos as $equipo) {
            if ($equipo['estado'] !== 'disponible') {
                return 'Alguno de los equipos ya no está disponible.';
            }
        }

        return null;
    }
    
    // Crea un préstamo, devuelve null si se guardó o el mensaje de error
    public function crear(array $datos, int $operadorId): ?string
    {
        $error = $this->revisarDatos($datos);

        if ($error !== null) {
            return $error;
        }

        // Quita los equipos repetidos
        $equipoIds = array_unique($datos['equipos']);
        
        // Regla 11: un préstamo no puede llevar más de N equipos
        $maximo = model(ConfiguracionModel::class)->maxEquiposPrestamo();

        if (count($equipoIds) > $maximo) {
            return "Un préstamo no puede llevar más de $maximo equipo(s).";
        }

        $db = db_connect();
        $db->transException(true)->transStart();

        $error = $this->revisarEquipos($equipoIds, $datos['fecha_inicio'], $datos['fecha_fin']);

        if ($error === null) {
            $prestamos = model(PrestamoModel::class);
            $prestamo  = [
                'usuario_id'   => $datos['profesor_id'],
                'operador_id'  => $operadorId,
                'fecha_inicio' => date('Y-m-d H:i:s', strtotime($datos['fecha_inicio'])),
                'fecha_fin'    => date('Y-m-d H:i:s', strtotime($datos['fecha_fin'])),
            ];
            $prestamos->insert($prestamo);
            $id = $prestamos->getInsertID();
            $prestamos->agregarEquipos($id, $equipoIds);

            // El préstamo nuevo queda anotado en la bitácora
            $prestamo['equipos'] = array_values($equipoIds);
            model(BitacoraModel::class)->registrar('crear', 'prestamo', $id, null, $prestamo);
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