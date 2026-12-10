<?php

// Cookie con los últimos equipos consultados, guarda los ids separados por coma
const RECIENTES_COOKIE = 'sigel_recientes';
const RECIENTES_MAX    = 5;
const RECIENTES_DIAS   = 30;

// Lee la cookie sin confiar en ella, solo deja hasta 5 ids válidos
function leerRecientes(): array
{
    $valor = service('request')->getCookie(RECIENTES_COOKIE);

    if (! is_string($valor)) {
        return [];
    }

    $ids = [];

    foreach (explode(',', $valor) as $parte) {
        $id = filter_var($parte, FILTER_VALIDATE_INT);

        if ($id !== false && $id >= 1 && ! in_array($id, $ids, true)) {
            $ids[] = $id;
        }

        if (count($ids) >= RECIENTES_MAX) {
            break;
        }
    }

    return $ids;
}

// Pone el equipo de primero en la lista y guarda la cookie
function registrarReciente(int $equipoId): void
{
    // Si ya estaba se quita para que no quede repetido y suba al primer lugar
    $ids = array_values(array_filter(leerRecientes(), fn ($id) => $id !== $equipoId));
    array_unshift($ids, $equipoId);
    $ids = array_slice($ids, 0, RECIENTES_MAX);

    // Por defecto la cookie es HttpOnly y SameSite Lax, según Config\Cookie
    service('response')->setCookie([
        'name'   => RECIENTES_COOKIE,
        'value'  => implode(',', $ids),
        'expire' => RECIENTES_DIAS * 86400,
        'secure' => service('request')->isSecure(),
    ]);
}