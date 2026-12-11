<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class Redirect extends Model
{
    use HasFactory;

    /**
     * Códigos admitidos. Solo 301 y 302 se ofrecen en el panel; 307 y 308
     * quedan disponibles por si alguna integración futura los necesita.
     *
     * @var array<int, int>
     */
    public const STATUS_CODES = [301, 302, 307, 308];

    protected $fillable = [
        'from_path',
        'to_path',
        'status_code',
        'is_active',
        'hits',
        'last_hit_at',
    ];

    protected function casts(): array
    {
        return [
            'status_code' => 'integer',
            'is_active' => 'boolean',
            'hits' => 'integer',
            'last_hit_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Redirect $redirect): void {
            $redirect->from_path = static::normalizePath($redirect->from_path);
            $redirect->to_path = static::normalizePath($redirect->to_path);

            if (! in_array((int) $redirect->status_code, static::STATUS_CODES, true)) {
                $redirect->status_code = 301;
            }

            if ($redirect->from_path === $redirect->to_path) {
                throw ValidationException::withMessages([
                    'to_path' => 'El destino no puede ser la misma ruta de origen.',
                ]);
            }

            $duplicate = static::query()
                ->where('from_path', $redirect->from_path)
                ->when($redirect->exists, fn (Builder $query): Builder => $query->whereKeyNot($redirect->getKey()))
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'from_path' => 'Ya existe una redirección para esa ruta de origen.',
                ]);
            }

            if ($redirect->createsLoop()) {
                throw ValidationException::withMessages([
                    'to_path' => 'El destino genera un bucle de redirecciones. Ajusta la ruta final.',
                ]);
            }

            // Si la ruta destino ya tiene una redirección activa, se guarda
            // directamente el destino final para evitar cadenas.
            $final = $redirect->resolveTarget($redirect->to_path);

            if ($final !== $redirect->to_path) {
                $redirect->to_path = $final;
            }
        });

        static::saved(function (Redirect $redirect): void {
            // Las redirecciones que apuntaban al origen se actualizan al nuevo
            // destino para que nunca quede una cadena intermedia.
            static::query()
                ->where('to_path', $redirect->from_path)
                ->whereKeyNot($redirect->getKey())
                ->update(['to_path' => $redirect->to_path]);
        });
    }

    /**
     * Normaliza una ruta para compararla siempre igual: sin dominio, sin
     * dobles barras, con barra inicial y sin barra final.
     */
    public static function normalizePath(?string $path): string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return '/';
        }

        if (preg_match('#^https?://#i', $path) === 1) {
            $parsed = parse_url($path);
            $path = is_array($parsed) && isset($parsed['path']) ? $parsed['path'] : '/';
        }

        $path = '/'.ltrim($path, '/');
        $path = (string) preg_replace('#/+#', '/', $path);

        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        return $path;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function isInternal(): bool
    {
        return str_starts_with($this->to_path, '/') && ! str_starts_with($this->to_path, '//');
    }

    public function registerHit(): void
    {
        $this->newQuery()
            ->whereKey($this->getKey())
            ->update([
                'hits' => $this->getConnection()->raw('hits + 1'),
                'last_hit_at' => now(),
            ]);
    }

    /**
     * Sigue la cadena de destinos activos y devuelve el final. Se limita la
     * profundidad para no entrar en un bucle infinito si los datos ya venían
     * inconsistentes.
     */
    private function resolveTarget(string $path): string
    {
        $seen = [$this->from_path];
        $current = $path;

        for ($depth = 0; $depth < 10; $depth++) {
            if (in_array($current, $seen, true)) {
                return $path;
            }

            $seen[] = $current;

            $next = static::query()
                ->active()
                ->where('from_path', $current)
                ->when($this->exists, fn (Builder $query): Builder => $query->whereKeyNot($this->getKey()))
                ->value('to_path');

            if ($next === null) {
                return $current;
            }

            $current = (string) $next;
        }

        return $path;
    }

    private function createsLoop(): bool
    {
        $current = $this->to_path;
        $seen = [$this->from_path];

        for ($depth = 0; $depth < 10; $depth++) {
            if (in_array($current, $seen, true)) {
                return true;
            }

            $seen[] = $current;

            $next = static::query()
                ->active()
                ->where('from_path', $current)
                ->when($this->exists, fn (Builder $query): Builder => $query->whereKeyNot($this->getKey()))
                ->value('to_path');

            if ($next === null) {
                return false;
            }

            $current = (string) $next;
        }

        return false;
    }
}
