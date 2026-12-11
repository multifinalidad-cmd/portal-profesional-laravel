<?php

namespace App\Support;

use App\Models\Redirect;

/**
 * Registra redirecciones permanentes cuando cambia el slug de contenido
 * publicado. Mantiene el destino final y evita cadenas y bucles.
 */
final class SlugRedirect
{
    public static function record(string $oldPath, string $newPath): void
    {
        $from = Redirect::normalizePath($oldPath);
        $to = Redirect::normalizePath($newPath);

        if ($from === $to) {
            return;
        }

        // El destino vuelve a ser una URL válida: se descarta cualquier
        // redirección vieja que saliera de ahí.
        Redirect::query()->where('from_path', $to)->delete();

        // Lo que apuntaba al slug anterior ahora apunta al nuevo.
        Redirect::query()
            ->where('to_path', $from)
            ->update(['to_path' => $to]);

        Redirect::query()->updateOrCreate(
            ['from_path' => $from],
            [
                'to_path' => $to,
                'status_code' => 301,
                'is_active' => true,
            ],
        );
    }
}
