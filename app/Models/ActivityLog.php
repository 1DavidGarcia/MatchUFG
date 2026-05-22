<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * ActivityLog — Modelo de Auditoría
 *
 * Registra acciones críticas de administradores para trazabilidad
 * (requerimiento de seguridad e integridad de la rúbrica).
 */
final class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'description',
        'metadata',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    // ─── Relaciones ───────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ─── Factory Method ───────────────────────────────────────────────────────

    /**
     * Registra una acción de forma estática (conveniente para usar desde Servicios).
     *
     * Uso: ActivityLog::record('product.created', 'Product', $product->id, 'Creó Camiseta Blanca')
     */
    public static function record(
        string $action,
        string $subjectType,
        ?int $subjectId,
        string $description,
        array $metadata = []
    ): self {
        return self::create([
            'user_id'      => auth()->id(),
            'action'       => $action,
            'subject_type' => $subjectType,
            'subject_id'   => $subjectId,
            'description'  => $description,
            'metadata'     => $metadata ?: null,
            'ip_address'   => request()->ip(),
        ]);
    }
}
