<?php

namespace App\Controllers;

use App\Models\PrestamoModel;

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

    // Descarga el reporte en CSV escribiendo fila por fila
    public function csvMayorUso(): void
    {
        [$desde, $hasta] = $this->plazo();
        $resultado = model(PrestamoModel::class)->mayorUso($desde, $hasta)->get();

        // Se vacía el búfer para que cada fila salga directo
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="mayor_uso_' . $desde . '_' . $hasta . '.csv"');

        $salida = fopen('php://output', 'w');
        // Marca para que Excel lea bien las tildes
        fwrite($salida, "\xEF\xBB\xBF");
        fputcsv($salida, ['Código', 'Nombre', 'Categoría', 'Solicitudes'], ',', '"', '');

        while ($fila = $resultado->getUnbufferedRow('array')) {
            fputcsv($salida, [
                $this->paraCsv($fila['codigo']),
                $this->paraCsv($fila['nombre']),
                $this->paraCsv($fila['categoria']),
                $fila['solicitudes'],
            ], ',', '"', '');
        }

        fclose($salida);
        exit;
    }

    // Lee el plazo de la URL; sin fechas se usan los últimos 30 días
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