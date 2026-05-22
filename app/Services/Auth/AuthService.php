<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Models\Role;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * AuthService — Lógica de Autenticación y Registro
 *
 * Principio de Responsabilidad Única (SOLID – S):
 *   Centraliza TODA la lógica de autenticación.
 *   El AuthController solo coordina HTTP; este servicio gestiona la sesión.
 *
 * Seguridad:
 *   - Las contraseñas NO se hashean aquí: el modelo User tiene el cast 'hashed',
 *     que aplica bcrypt automáticamente al asignar el atributo 'password'.
 *   - Los logs NUNCA incluyen contraseñas ni tokens en texto plano.
 *   - Auth::attempt() usa timing-safe comparison internamente (resistente a timing attacks).
 */
final class AuthService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}

    /**
     * Registra un nuevo usuario con rol 'customer' por defecto.
     *
     * Flujo:
     *   1. Obtiene el ID del rol 'customer' desde BD.
     *   2. Crea el usuario vía repositorio (que aplica Hash en el modelo).
     *   3. Inicia sesión automáticamente tras el registro.
     *
     * @param  array{name: string, email: string, password: string}  $data
     * @throws \RuntimeException Si el rol 'customer' no existe en la BD
     */
    public function register(array $data): User
    {
        // Obtener el rol de cliente (debe existir desde el Seeder)
        $customerRole = Role::where('slug', 'customer')->first();

        if ($customerRole === null) {
            Log::critical('AuthService: Rol "customer" no encontrado. ¿Se ejecutó db:seed?');
            throw new \RuntimeException('Configuración del sistema incompleta. Contacte al administrador.');
        }

        // Asignar el role_id por defecto antes de crear
        $data['role_id'] = $customerRole->id;

        $user = $this->userRepository->create($data);

        Log::info('AuthService: Nuevo usuario registrado.', [
            'user_id' => $user->id,
            'email'   => $user->email,
            'role'    => 'customer',
        ]);

        // Iniciar sesión automáticamente tras el registro (UX estándar)
        Auth::login($user, remember: false);

        return $user;
    }

    /**
     * Autentica al usuario con email y contraseña.
     *
     * @param  array{email: string, password: string}  $credentials
     * @param  bool  $remember  Activar "recordarme" (persistent cookie)
     * @throws AuthenticationException Si las credenciales son inválidas
     */
    public function login(array $credentials, bool $remember = false): User
    {
        // Verificar si el usuario existe y está activo antes de intentar el login
        $user = $this->userRepository->findByEmail($credentials['email']);

        if ($user !== null && ! $user->is_active) {
            Log::warning('AuthService: Intento de login con cuenta inactiva.', [
                'email' => $credentials['email'],
            ]);
            throw new AuthenticationException('Tu cuenta está desactivada. Contacta al soporte.');
        }

        // Auth::attempt() maneja el hash comparison de forma segura
        if (! Auth::attempt($credentials, $remember)) {
            Log::warning('AuthService: Credenciales inválidas.', [
                'email' => $credentials['email'],
                'ip'    => request()->ip(),
            ]);
            throw new AuthenticationException('Las credenciales no coinciden con nuestros registros.');
        }

        // Regenerar el ID de sesión para prevenir Session Fixation attacks
        request()->session()->regenerate();

        $authenticatedUser = Auth::user();

        Log::info('AuthService: Login exitoso.', [
            'user_id' => $authenticatedUser->id,
            'email'   => $authenticatedUser->email,
        ]);

        return $authenticatedUser;
    }

    /**
     * Cierra la sesión del usuario actual.
     * Invalida la sesión y regenera el token CSRF.
     */
    public function logout(): void
    {
        $userId = Auth::id();

        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        Log::info('AuthService: Logout de usuario.', ['user_id' => $userId]);
    }
}
