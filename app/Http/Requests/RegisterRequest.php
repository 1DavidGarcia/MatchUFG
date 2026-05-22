<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * RegisterRequest — Validación de Datos de Registro
 *
 * Seguridad:
 *   - Password::min(8) aplica las reglas de OWASP para contraseñas.
 *   - 'confirmed' exige el campo password_confirmation idéntico.
 *   - 'unique:users,email' previene duplicados a nivel de BD, además del
 *     índice UNIQUE de la migración (defensa en profundidad).
 *   - El email se normaliza a lowercase para evitar cuentas duplicadas
 *     por diferencias de mayúsculas.
 */
final class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:200',
                // Previene XSS en el nombre: solo letras, espacios y caracteres comunes
                'regex:/^[\pL\s\-\'\.]+$/u',
            ],
            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:320',
                'unique:users,email',  // Validación a nivel de aplicación (además del índice UNIQUE)
            ],
            'password' => [
                'required',
                'string',
                'confirmed',  // Exige campo 'password_confirmation' idéntico
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers(),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required'    => 'El nombre es obligatorio.',
            'name.min'         => 'El nombre debe tener al menos :min caracteres.',
            'name.regex'       => 'El nombre solo puede contener letras, espacios y guiones.',
            'email.required'   => 'El correo electrónico es obligatorio.',
            'email.email'      => 'Introduce un correo electrónico válido.',
            'email.unique'     => 'Este correo electrónico ya está registrado.',
            'password.required'    => 'La contraseña es obligatoria.',
            'password.confirmed'   => 'Las contraseñas no coinciden.',
            'password.min'         => 'La contraseña debe tener al menos :min caracteres.',
            'password.letters'     => 'La contraseña debe contener al menos una letra.',
            'password.mixed_case'  => 'La contraseña debe contener mayúsculas y minúsculas.',
            'password.numbers'     => 'La contraseña debe contener al menos un número.',
        ];
    }

    /**
     * Normalizar email a minúsculas antes de validar.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim($this->string('email')->toString())),
        ]);
    }
}
