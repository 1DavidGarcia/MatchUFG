<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * LoginRequest — Validación de Credenciales de Acceso
 *
 * Reglas de seguridad:
 *   - El email se normaliza (lowercase) antes de la validación.
 *   - La contraseña tiene longitud mínima para mitigar ataques de fuerza bruta
 *     combinados con la limitación de intentos del AuthController.
 */
final class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Solo usuarios no autenticados pueden acceder (el middleware 'guest' lo garantiza)
        return true;
    }

    /**
     * @return array<string, array<int, mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'string',
                'email:rfc,dns',  // Valida formato RFC + comprueba MX del dominio
                'max:320',
            ],
            'password' => [
                'required',
                'string',
                'min:6',
            ],
            'remember' => [
                'boolean',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required'    => 'El correo electrónico es obligatorio.',
            'email.email'       => 'Introduce un correo electrónico válido.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min'      => 'La contraseña debe tener al menos :min caracteres.',
        ];
    }

    /**
     * Prepara los datos antes de la validación.
     * Normaliza el email a minúsculas para evitar duplicados.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim($this->string('email')->toString())),
        ]);
    }
}
