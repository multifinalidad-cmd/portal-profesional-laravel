<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/perfil', [PageController::class, 'profile'])->name('profile');
Route::get('/perfil/estudios', [PageController::class, 'profileStudies'])->name('profile.studies');
Route::get('/servicios', [ServiceController::class, 'index'])->name('services.index');
Route::get('/servicios/{service}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/proyectos', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/proyectos/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/blog', [PostController::class, 'index'])->name('blog.index');
Route::get('/blog/{post}', [PostController::class, 'show'])->name('blog.show');

Route::get('/cotizar', [QuoteController::class, 'create'])->name('quote');
Route::post('/cotizar', [QuoteController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('quote.store');

// La ruta histórica de contacto se conserva como acceso permanente al cotizador.
Route::redirect('/contacto', '/cotizar', 301)->name('contact');

Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

Route::get('/ads.txt', function () {
    $client = (string) config('adsense.client');

    abort_unless(config('adsense.enabled') && filled($client), 404);

    $publisher = str_starts_with($client, 'ca-') ? substr($client, 3) : $client;

    return response("google.com, {$publisher}, DIRECT, f08c47fec0942fa0\n", 200, [
        'Content-Type' => 'text/plain; charset=UTF-8',
    ]);
})->name('ads.txt');

Route::get('/media/{media:uuid}/{variant?}', [MediaController::class, 'show'])
    ->where('variant', '[0-9]+')
    ->name('media.show');

// Páginas dinámicas: se resuelven al final, cuando ninguna otra ruta responde.
Route::fallback([PageController::class, 'show']);
