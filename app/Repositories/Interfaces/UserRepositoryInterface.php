<?php

declare(strict_types=1);

namespace App\Repositories\Interfaces;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Contrato del Repositorio de Usuarios.
 *
 * Principio de Inversión de Dependencias (SOLID – D):
 *   Las capas superiores (Services, Controllers) dependen de esta abstracción,
 *   no de la implementación concreta de Eloquent. Esto permite sustituir la
 *   fuente de datos sin modificar la lógica de negocio.
 *
 * @psalm-type UserData = array{
 *   role_id?: int,
 *   name: string,
 *   email: string,
 *   password: string,
 *   avatar_path?: string|null,
 *   is_active?: bool,
 * }
 */
interface UserRepositoryInterface
{
    /**
     * Obtiene todos los usuarios con paginación.
     *
     * @param  int  $perPage  Registros por página (defecto 15)
     * @param  array<string, mixed>  $filters  Filtros opcionales (role_id, is_active, search)
     */
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;

    /**
     * Busca un usuario por su ID.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function findById(int $id): User;

    /**
     * Busca un usuario por su email.
     */
    public function findByEmail(string $email): ?User;

    /**
     * Crea un nuevo usuario.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): User;

    /**
     * Actualiza los datos de un usuario existente.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(int $id, array $data): User;

    /**
     * Realiza un soft delete del usuario.
     */
    public function delete(int $id): bool;

    /**
     * Obtiene todos los usuarios con un rol específico.
     *
     * @return Collection<int, User>
     */
    public function findByRole(string $roleSlug): Collection;

    /**
     * Verifica si un email ya existe en la base de datos.
     */
    public function emailExists(string $email, ?int $excludeUserId = null): bool;
}
