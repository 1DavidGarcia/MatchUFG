<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Modelo Eloquent: User
 *
 * Tabla: users
 * Usuario del sistema con soporte RBAC mediante FK a `roles`.
 *
 * Seguridad:
 *   - `password` está en $hidden para que NUNCA se serialice en JSON.
 *   - El cast 'hashed' aplica bcrypt automáticamente al asignar password.
 *   - `remember_token` oculto en serialización.
 *
 * @property int              $id
 * @property int              $role_id
 * @property string           $name
 * @property string           $email
 * @property string|null      $avatar_path
 * @property bool             $is_active
 * @property \Carbon\Carbon   $created_at
 * @property \Carbon\Carbon   $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 */
class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    use SoftDeletes;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
        'avatar_path',
        'is_active',
    ];

    /**
     * Atributos excluidos de la serialización JSON (seguridad).
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed', // Hash automático al asignar
            'is_active'         => 'boolean',
            'role_id'           => 'integer',
        ];
    }

    // ─── Relaciones ───────────────────────────────────────────────────────────

    /**
     * Rol asignado al usuario (RBAC).
     *
     * @return BelongsTo<Role, User>
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Historial de pruebas virtuales del usuario.
     *
     * @return HasMany<VirtualFitting>
     */
    public function virtualFittings(): HasMany
    {
        return $this->hasMany(VirtualFitting::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }


    // ─── Helpers RBAC ─────────────────────────────────────────────────────────

    /**
     * Verifica si el usuario tiene un rol específico.
     *
     * Uso: $user->hasRole('admin')
     */
    public function hasRole(string $roleSlug): bool
    {
        return $this->role?->slug === $roleSlug;
    }

    /**
     * Alias conveniente para verificar el rol de administrador.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }
}
