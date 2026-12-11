<?php

use App\Http\Middleware\SecurityHeaders;
use App\Models\Redirect;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Un 404 que coincida con una redirección guardada responde 301/302.
        // Se resuelve aquí porque abort(404) lanza una excepción que no
        // vuelve al middleware con la respuesta ya convertida.
        $exceptions->render(function (NotFoundHttpException $exception, Request $request) {
            if (! $request->isMethodCacheable()) {
                return null;
            }

            $redirect = Redirect::query()
                ->active()
                ->where('from_path', Redirect::normalizePath($request->path()))
                ->first();

            if ($redirect === null || ! $redirect->isInternal()) {
                return null;
            }

            $redirect->registerHit();

            return redirect($redirect->to_path, $redirect->status_code);
        });
    })->create();
