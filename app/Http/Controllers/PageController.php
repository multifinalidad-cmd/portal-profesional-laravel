<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function profile(): View
    {
        $profile = Profile::current();

        if ($profile?->isPubliclyVisible()) {
            $profile->load([
                'experiences' => fn ($query) => $query->where('is_visible', true),
                'education' => fn ($query) => $query->where('is_visible', true),
                'certifications' => fn ($query) => $query->where('is_visible', true),
                'skills' => fn ($query) => $query->where('is_visible', true),
            ]);
        } else {
            $profile = null;
        }

        return view('profile', ['profile' => $profile]);
    }

    public function services(): View
    {
        return $this->placeholder(
            title: 'Servicios',
            description: 'Catálogo de servicios con detalle, alcance, tecnologías, beneficios y llamada a la acción.',
            stage: 'E3',
        );
    }

    public function projects(): View
    {
        return $this->placeholder(
            title: 'Proyectos',
            description: 'Casos de estudio con problema, solución, alcance, resultados verificables y tecnologías utilizadas.',
            stage: 'E3',
        );
    }

    public function blog(): View
    {
        return $this->placeholder(
            title: 'Blog',
            description: 'Artículos originales sobre ingeniería, desarrollo web, rendimiento y buenas prácticas.',
            stage: 'E4',
        );
    }

    public function contact(): View
    {
        return $this->placeholder(
            title: 'Contacto',
            description: 'Formulario de contacto con aviso de privacidad, notificaciones y gestión de solicitudes.',
            stage: 'E3',
        );
    }

    private function placeholder(string $title, string $description, string $stage): View
    {
        return view('pages.placeholder', [
            'title' => $title,
            'description' => $description,
            'stage' => $stage,
        ]);
    }
}
