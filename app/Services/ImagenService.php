<?php

namespace App\Services;

use App\Models\EquipoImagenModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use App\Models\EquipoModel;

class ImagenService
{
    // Cuántas imágenes puede tener un equipo
    private int $maximo = 5;

    // Devuelve null si se guardó, o el mensaje de error
    public function guardar(int $equipoId, UploadedFile $archivo): ?string
    {
        // El nombre lo inventa el servidor y la extensión sale del contenido real
        $extension = $archivo->guessExtension();

        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return 'El archivo no es una imagen jpg, png o webp.';
        }

        $db = db_connect();
        // Si algo falla, se lanza la excepción y se deshace todo
        $db->transException(true)->transStart();

        // Se bloquea el equipo: dos subidas a la vez no pueden pasar del máximo
        $filas = model(EquipoModel::class)->bloquear([$equipoId]);

        $error = null;

        if ($filas === []) {
            $error = 'El equipo no existe.';
        } elseif (model(EquipoImagenModel::class)->cuantasDe($equipoId) >= $this->maximo) {
            $error = 'El equipo ya tiene ' . $this->maximo . ' imágenes.';
        } else {
            $nombre = bin2hex(random_bytes(16)) . '.' . $extension;

            // Primero la fila y después el archivo
            model(EquipoImagenModel::class)->insert(['equipo_id' => $equipoId, 'ruta' => $nombre]);
            $archivo->move(WRITEPATH . 'uploads/', $nombre);
        }

        $db->transComplete();

        return $error;
    }

    // Quita la fila y el archivo. Devuelve null si salió bien, o el mensaje de error
    public function eliminar(int $imagenId): ?string
    {
        $imagen = model(EquipoImagenModel::class)->find($imagenId);

        if ($imagen === null) {
            return 'La imagen no existe.';
        }

        model(EquipoImagenModel::class)->delete($imagenId);

        $ruta = $this->rutaDelArchivo($imagen['ruta']);

        if (is_file($ruta)) {
            unlink($ruta);
        }

        return null;
    }

    // Carpeta privada + nombre. basename quita cualquier carpeta que venga en el nombre
    public function rutaDelArchivo(string $nombre): string
    {
        return WRITEPATH . 'uploads/' . basename($nombre);
    }
}