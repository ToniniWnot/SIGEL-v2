<?php

namespace App\Controllers;

use App\Models\EquipoImagenModel;
use App\Models\EquipoModel;
use App\Services\ImagenService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class EquipoImagenesController extends BaseController
{
    // Muestra las imágenes del equipo y el formulario para subir otra
    public function index(int $equipoId): string
    {
        $equipo = $this->buscarEquipoOFallar($equipoId);

        // Consultar el equipo lo agrega a los recientes
        helper('recientes');
        registrarReciente($equipoId);

        return view('equipos/imagenes', [
            'equipo'   => $equipo,
            'imagenes' => model(EquipoImagenModel::class)->deEquipo($equipoId),
            'errores'  => session('errores') ?? [],
        ]);
    }

    // Valida el archivo y se lo pasa al servicio
    public function subir(int $equipoId): RedirectResponse
    {
        $this->buscarEquipoOFallar($equipoId);

        if (! $this->validate('imagen')) {
            return redirect()->route('equipos.imagenes', [$equipoId])
                ->with('errores', $this->validator->getErrors());
        }

        $error = (new ImagenService())->guardar($equipoId, $this->request->getFile('imagen'));

        if ($error !== null) {
            return redirect()->route('equipos.imagenes', [$equipoId])->with('error', $error);
        }

        return redirect()->route('equipos.imagenes', [$equipoId])->with('mensaje', 'Imagen guardada.');
    }

    // Quita una imagen: el servicio borra la fila y el archivo
    public function eliminar(int $imagenId): RedirectResponse
    {
        $imagen = model(EquipoImagenModel::class)->find($imagenId);

        if ($imagen === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $error = (new ImagenService())->eliminar($imagenId);

        if ($error !== null) {
            return redirect()->route('equipos.imagenes', [$imagen['equipo_id']])->with('error', $error);
        }

        return redirect()->route('equipos.imagenes', [$imagen['equipo_id']])->with('mensaje', 'Imagen eliminada.');
    }

    // Entrega el archivo solo si hay sesión iniciada. La carpeta es privada
    public function ver(int $imagenId): ResponseInterface
    {
        if (! auth()->loggedIn()) {
            return redirect()->to(url_to('login'));
        }

        $imagen = model(EquipoImagenModel::class)->find($imagenId);

        if ($imagen === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $ruta = (new ImagenService())->rutaDelArchivo($imagen['ruta']);

        if (! is_file($ruta)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response
            ->setContentType(mime_content_type($ruta))
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody(file_get_contents($ruta));
    }

    // Responde 404 si el equipo no existe o está eliminado; devuelve la ficha completa
    private function buscarEquipoOFallar(int $id): array
    {
        $equipo = model(EquipoModel::class)->ficha($id);

        if ($equipo === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $equipo;
    }
}