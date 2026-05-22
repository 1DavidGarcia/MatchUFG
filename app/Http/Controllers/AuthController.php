<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\Auth\AuthService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * AuthController — Controlador de Autenticación (MVC Monolito)
 *
 * Principio de Responsabilidad Única (SOLID – S):
 *   Este controlador ÚNICAMENTE gestiona el ciclo de vida HTTP de la autenticación.
 *   Toda la lógica (validar credenciales, crear sesión, hashear) vive en AuthService.
 *
 * Flujo de datos:
 *   Request → FormRequest (valida) → AuthController → AuthService → UserRepository
 */
final class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService
    ) {}

    // ─── LOGIN ────────────────────────────────────────────────────────────────

    /**
     * GET /login
     * Solo accesible para invitados (middleware 'guest' en rutas).
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * POST /login
     * Delega la autenticación al AuthService.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        try {
            $user = $this->authService->login(
                credentials: $request->only('email', 'password'),
                remember: $request->boolean('remember'),
            );

            // Redirigir según rol (RBAC post-login)
            return $user->isAdmin()
                ? redirect()->route('admin.dashboard')->with('success', '¡Bienvenido de vuelta, Administrador!')
                : redirect()->route('products.index')->with('success', '¡Bienvenido de vuelta, ' . $user->name . '!');

        } catch (AuthenticationException $e) {
            // Redirigir de vuelta con el error — NO exponer detalles técnicos
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => $e->getMessage()]);
        }
    }

    // ─── REGISTRO ─────────────────────────────────────────────────────────────

    /**
     * GET /registro
     * Solo accesible para invitados.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * POST /registro
     * Crea la cuenta y redirige al catálogo.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        try {
            $this->authService->register($request->only('name', 'email', 'password'));

            return redirect()
                ->route('products.index')
                ->with('success', '¡Cuenta creada exitosamente! Bienvenido a Match.');

        } catch (\RuntimeException $e) {
            return back()
                ->withInput($request->only('name', 'email'))
                ->withErrors(['general' => $e->getMessage()]);
        }
    }

    // ─── LOGOUT ───────────────────────────────────────────────────────────────

    /**
     * POST /logout
     * Requiere método POST (protegido por CSRF) para evitar logout CSRF.
     */
    public function logout(Request $request): RedirectResponse
    {
        $this->authService->logout();

        return redirect()
            ->route('login')
            ->with('success', 'Sesión cerrada correctamente.');
    }
}
