<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class ShowAvatarController extends Controller
{
    public function __invoke(Request $request, string $filename): StreamedResponse
    {
        $path = 'avatars/' . basename($filename);
        $disk = Storage::disk('local');

        abort_unless($disk->exists($path), 404);

        $lastModified = $disk->lastModified($path);

        $response = $disk->response($path, headers: [
            'Cache-Control' => 'private, max-age=86400',
            'Last-Modified' => gmdate('D, d M Y H:i:s', $lastModified) . ' GMT',
            'ETag' => '"' . md5($path . $lastModified) . '"',
        ]);

        // El avatar no cambia casi nunca; evita releer y re-transmitir el
        // fichero en cada navegación por el panel cuando el navegador ya
        // lo tiene en caché (era la causa de que el FileUpload del perfil
        // tardase en mostrar la vista previa).
        if ($response->isNotModified($request)) {
            $response->setNotModified();
        }

        return $response;
    }
}
