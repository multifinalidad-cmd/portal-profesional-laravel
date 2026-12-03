<?php

namespace App\Http\Requests;

use App\Enums\ProjectType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'phone' => filled($this->input('phone')) ? trim((string) $this->input('phone')) : null,
            'company' => filled($this->input('company')) ? trim((string) $this->input('company')) : null,
            'budget' => filled($this->input('budget')) ? trim((string) $this->input('budget')) : null,
            'message' => trim((string) $this->input('message')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\s.\-]+$/'],
            'company' => ['nullable', 'string', 'max:160'],
            'project_type' => ['required', Rule::enum(ProjectType::class)],
            'budget' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'privacy' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Escribe tu nombre.',
            'name.min' => 'El nombre es demasiado corto.',
            'email.required' => 'Escribe un correo para poder responderte.',
            'email.email' => 'El correo no tiene un formato válido.',
            'phone.regex' => 'El teléfono solo puede incluir números, espacios y los signos + ( ) . -',
            'project_type.required' => 'Selecciona el tipo de proyecto.',
            'project_type.enum' => 'Selecciona un tipo de proyecto válido.',
            'message.required' => 'Cuéntame brevemente qué necesitas.',
            'message.min' => 'La descripción es demasiado corta; añade un poco más de contexto.',
            'privacy.accepted' => 'Debes aceptar el tratamiento de tus datos para enviar la solicitud.',
        ];
    }
}
