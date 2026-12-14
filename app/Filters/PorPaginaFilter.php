<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PorPaginaFilter implements FilterInterface
{
    // Valores permitidos y módulos que usan el selector
    private array $permitidos = ['5', '10', '20', '50'];
    private array $modulos    = ['categorias', 'proveedores', 'equipos', 'usuarios', 'prestamos', 'bitacora', 'reportes'];

    // Antes de la petición: decide cuántos registros por página
    public function before(RequestInterface $request, $arguments = null)
    {
        $cookie = $this->nombreCookie($request);

        // Si la página no es de un módulo con selector, no hace nada
        if ($cookie === '') {
            return;
        }

        // Primero lo que viene en la URL, después la cookie, y si no hay nada, 10
        $valor = $request->getGet('per_page');

        if (! in_array($valor, $this->permitidos, true)) {
            $valor = $request->getCookie($cookie);
        }

        if (! in_array($valor, $this->permitidos, true)) {
            $valor = '10';
        }

        // Deja el valor en las cookies de la petición para que el controlador lo lea
        $cookies          = $request->getCookie();
        $cookies[$cookie] = $valor;
        $request->setGlobal('cookie', $cookies);
    }

    // Después de la petición: si eligió un valor válido, lo guarda en la cookie
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $cookie = $this->nombreCookie($request);
        $valor  = $request->getGet('per_page');

        if ($cookie !== '' && in_array($valor, $this->permitidos, true)) {
            $response->setCookie([
                'name'     => $cookie,
                'value'    => $valor,
                'expire'   => YEAR,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
    }

    // Saca el nombre de la cookie según el módulo: per_page_categorias, etc.
    private function nombreCookie(RequestInterface $request): string
    {
        $modulo = $request->getUri()->getSegment(1);

        if (! in_array($modulo, $this->modulos, true)) {
            return '';
        }

        return 'per_page_' . $modulo;
    }
}