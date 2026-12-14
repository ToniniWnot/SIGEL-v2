<?php

namespace App\Controllers;

use App\Models\PrestamoModel;
use App\Models\UsuarioModel;
use CodeIgniter\Database\ResultInterface;

class ReportesController extends BaseController
{
    // Equipos de mayor uso en el plazo elegido, paginado
    public function mayorUso(): string
    {
        [$desde, $hasta, $error] = $this->plazo();

        $porPagina = (int) $this->request->getCookie('per_page_reportes');
        $modelo    = model(PrestamoModel::class);

        return view('reportes/mayor_uso', [
            'equipos'   => $modelo->mayorUso($desde, $hasta)->paginate($porPagina),
            'paginador' => $modelo->pager,
            'porPagina' => $porPagina,
            'desde'     => $desde,
            'hasta'     => $hasta,
            'error'     => $error,
        ]);
    }

    // Todo el reporte sin paginar para imprimirlo
    public function imprimirMayorUso(): string
    {
        [$desde, $hasta] = $this->plazo();

        return view('reportes/imprimir_mayor_uso', [
            'equipos' => model(PrestamoModel::class)->mayorUso($desde, $hasta)->findAll(),
            'desde'   => $desde,
            'hasta'   => $hasta,
        ]);
    }

    // Descarga el reporte de mayor uso en CSV
    public function csvMayorUso(): void
    {
        [$desde, $hasta] = $this->plazo();

        $this->enviarCsv(
            'mayor_uso_' . $desde . '_' . $hasta . '.csv',
            ['Código', 'Nombre', 'Categoría', 'Solicitudes'],
            model(PrestamoModel::class)->mayorUso($desde, $hasta)->get()
        );
    }

    // Escribe el CSV fila por fila, lo usan los dos reportes
    private function enviarCsv(string $archivo, array $titulos, ResultInterface $resultado): void
    {
        // Se vacía el búfer para que cada fila salga directo
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $archivo . '"');

        $salida = fopen('php://output', 'w');
        // Marca para que Excel lea bien las tildes
        fwrite($salida, "\xEF\xBB\xBF");
        fputcsv($salida, $titulos, ',', '"', '');

        while ($fila = $resultado->getUnbufferedRow('array')) {
            $valores = [];

            foreach ($fila as $valor) {
                $valores[] = $this->paraCsv((string) $valor);
            }

            fputcsv($salida, $valores, ',', '"', '');
        }

        fclose($salida);
        exit;
    }

    // Reservas por usuario, paginado
    public function reservas(): string
    {
        [$desde, $hasta, $error] = $this->plazo();

        $usuarioId = $this->usuarioElegido();
        $porPagina = (int) $this->request->getCookie('per_page_reportes');
        $modelo    = model(PrestamoModel::class);

        return view('reportes/reservas', [
            'reservas'  => $modelo->reservasPorUsuario($desde, $hasta, $usuarioId)->paginate($porPagina),
            'paginador' => $modelo->pager,
            'usuarios'  => model(UsuarioModel::class)->profesores(),
            'usuarioId' => $usuarioId,
            'porPagina' => $porPagina,
            'desde'     => $desde,
            'hasta'     => $hasta,
            'error'     => $error,
        ]);
    }

    // Todas las reservas filtradas, para imprimirlas
    public function imprimirReservas(): string
    {
        [$desde, $hasta] = $this->plazo();

        return view('reportes/imprimir_reservas', [
            'reservas' => model(PrestamoModel::class)->reservasPorUsuario($desde, $hasta, $this->usuarioElegido())->findAll(),
            'desde'    => $desde,
            'hasta'    => $hasta,
        ]);
    }

    // Descarga las reservas en CSV
    public function csvReservas(): void
    {
        [$desde, $hasta] = $this->plazo();

        $this->enviarCsv(
            'reservas_' . $desde . '_' . $hasta . '.csv',
            ['Usuario', 'Código', 'Equipo', 'Inicio', 'Fin', 'Estado'],
            model(PrestamoModel::class)->reservasPorUsuario($desde, $hasta, $this->usuarioElegido())->get()
        );
    }

    // El usuario del filtro o 0 para todos
    private function usuarioElegido(): int
    {
        $usuario = $this->request->getGet('usuario');

        return is_string($usuario) && ctype_digit($usuario) ? (int) $usuario : 0;
    }

    // Lee el plazo de la URL, sin fechas se usan los últimos 30 días
    private function plazo(): array
    {
        $desde = $this->request->getGet('desde');
        $hasta = $this->request->getGet('hasta');
        $datos = [
            'desde' => is_string($desde) ? $desde : '',
            'hasta' => is_string($hasta) ? $hasta : '',
        ];
        $error = '';

        $alReves = $datos['desde'] !== '' && $datos['hasta'] !== '' && $datos['desde'] > $datos['hasta'];

        if (! $this->validateData($datos, 'reporte') || $alReves) {
            $error = 'El plazo no es válido.';
            $datos = ['desde' => '', 'hasta' => ''];
        }

        if ($datos['desde'] === '') {
            $datos['desde'] = date('Y-m-d', strtotime('-30 days'));
        }

        if ($datos['hasta'] === '') {
            $datos['hasta'] = date('Y-m-d');
        }

        return [$datos['desde'], $datos['hasta'], $error];
    }

    // Evita que Excel tome un texto como fórmula
    private function paraCsv(string $valor): string
    {
        if ($valor !== '' && str_contains("=+-@\t\r", $valor[0])) {
            return "'" . $valor;
        }

        return $valor;
    }
}