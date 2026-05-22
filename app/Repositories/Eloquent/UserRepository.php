<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

/**
 * Implementación Eloquent del UserRepositoryInterface.
 *
 * Responsabilidad Única (SOLID – S):
 *   Esta clase SOLO interactúa con la capa de persistencia para la entidad User.
 *   No contiene lógica de negocio; esa responsabilidad pertenece a UserService.
 *
 * Seguridad:
 *   - Las contraseñas se hashean aquí, en el límite de la persistencia.
 *   - Se usa Query Builder tipado para evitar inyección SQL.
 */
final class UserRepository implements UserRepositoryInterface
{
    public function __construct(
        private readonly User $model
    ) {}

    /**
     * {@inheritdoc}
     */
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->model
            ->newQuery()
            ->with(['role'])
            ->when(
                isset($filters['role_id']),
                fn ($q) => $q->where('role_id', (int) $filters['role_id'])
            )
            ->when(
                isset($filters['is_active']),
                fn ($q) => $q->where('is_active', (bool) $filters['is_active'])
            )
            ->when(
                isset($filters['search']) && $filters['search'] !== '',
                // Búsqueda ILIKE segura (PostgreSQL) – Parámetro enlazado, NO concatenado
                fn ($q) => $q->where(static function ($q) use ($filters): void {
                    $term = '%' . $filters['search'] . '%';
                    $q->whereRaw('LOWER(name) LIKE LOWER(?)', [$term])
                      ->orWhereRaw('LOWER(email) LIKE LOWER(?)', [$term]);
                })
            )
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * {@inheritdoc}
     */
    public function findById(int $id): User
    {
        return $this->model->newQuery()->with(['role'])->findOrFail($id);
    }

    /**
     * {@inheritdoc}
     */
    public function findByEmail(string $email): ?User
    {
        return $this->model
            ->newQuery()
            ->where('email', $email)
            ->first();
    }

    /**
     * {@inheritdoc}
     */
    public function create(array $data): User
    {
        // Hashear la contraseña antes de persistir (nunca texto plano)
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        Log::info('UserRepository: Creando nuevo usuario.', [
            'email' => $data['email'] ?? 'N/A',
        ]);

        return $this->model->newQuery()->create($data);
    }

    /**
     * {@inheritdoc}
     */
    public function update(int $id, array $data): User
    {
        $user = $this->findById($id);

        // Hashear solo si se está actualizando la contraseña
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return $user->fresh(['role']);
    }

    /**
     * {@inheritdoc}
     */
    public function delete(int $id): bool
    {
        $user = $this->findById($id);

        Log::info('UserRepository: Soft-delete de usuario.', ['user_id' => $id]);

        return (bool) $user->delete();
    }

    /**
     * {@inheritdoc}
     */
    public function findByRole(string $roleSlug): Collection
    {
        return $this->model
            ->newQuery()
            ->whereHas('role', fn ($q) => $q->where('slug', $roleSlug))
            ->with(['role'])
            ->get();
    }

    /**
     * {@inheritdoc}
     */
    public function emailExists(string $email, ?int $excludeUserId = null): bool
    {
        return $this->model
            ->newQuery()
            ->where('email', $email)
            ->when(
                $excludeUserId !== null,
                fn ($q) => $q->where('id', '!=', $excludeUserId)
            )
            ->exists();
    }
}
