<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'event_type',
        'action',
        'description',
        'ip_address',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    /**
     * Relación con el usuario (puede ser null para eventos del sistema).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper para registrar logs de forma rápida.
     */
    public static function record(
        string $type,
        string $action,
        string $description,
        ?array $metadata = [],
        ?int $userId = null
    ): self {
        return self::create([
            'user_id'     => $userId ?? (auth()->check() ? auth()->id() : null),
            'event_type'  => $type,
            'action'      => $action,
            'description' => $description,
            'metadata'    => $metadata,
            'ip_address'  => request() ? request()->ip() : 'CLI',
        ]);
    }

}
