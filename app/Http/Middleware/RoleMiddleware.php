<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * RoleMiddleware — Control de Acceso Basado en Roles (RBAC)
 *
 * Principio de Responsabilidad Única (SOLID – S):
 *   Este middleware SOLO tiene una responsabilidad: verificar si el usuario
 *   autenticado posee el rol requerido antes de continuar con la petición.
 *   No realiza autenticación (eso lo hace el middleware 'auth' de Laravel).
 *
 * Uso en rutas:
 *   Route::middleware(['auth', 'role:admin'])->group(...)
 *   Route::middleware(['auth', 'role:customer'])->group(...)
 *
 * Registro: Añadir el alias en bootstrap/app.php:
 *   ->withMiddleware(function (Middleware $middleware) {
 *       $middleware->alias(['role' => RoleMiddleware::class]);
 *   })
 */
final class RoleMiddleware
{
    /**
     * Procesa la petición HTTP.
     *
     * @param  Request  $request    La petición HTTP entrante
     * @param  Closure  $next       El siguiente middleware en la cadena
     * @param  string   ...$roles   Uno o más roles permitidos (ej: 'admin', 'customer')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Si no hay usuario autenticado, redirigir al login
        // (En la práctica, el middleware 'auth' lo detecta primero)
        if ($user === null) {
            Log::warning('RoleMiddleware: Acceso sin autenticación.', [
                'path' => $request->path(),
                'ip'   => $request->ip(),
            ]);

            return redirect()->route('login');
        }

        // Carga lazy de la relación role si no está cargada (evita N+1)
        $user->loadMissing('role');

        $userRoleSlug = $user->role?->slug;

        // Verificar si el rol del usuario está en la lista de roles permitidos
        if (! in_array($userRoleSlug, $roles, strict: true)) {
            Log::warning('RoleMiddleware: Acceso denegado por rol insuficiente.', [
                'user_id'        => $user->id,
                'user_role'      => $userRoleSlug,
                'required_roles' => $roles,
                'path'           => $request->path(),
            ]);

            // Para peticiones AJAX/API devolver 403 JSON
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'No tienes permisos para acceder a este recurso.',
                ], Response::HTTP_FORBIDDEN);
            }

            // Para peticiones web, abortar con 403
            abort(Response::HTTP_FORBIDDEN, 'Acceso denegado. No tienes el rol requerido.');
        }

        return $next($request);
    }
}
