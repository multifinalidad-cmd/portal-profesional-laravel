<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/perfil', [PageController::class, 'profile'])->name('profile');
Route::get('/servicios', [PageController::class, 'services'])->name('services.index');
Route::get('/proyectos', [PageController::class, 'projects'])->name('projects.index');
Route::get('/blog', [PageController::class, 'blog'])->name('blog.index');
Route::get('/contacto', [PageController::class, 'contact'])->name('contact');
