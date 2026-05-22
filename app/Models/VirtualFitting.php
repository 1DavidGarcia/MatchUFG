<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Modelo Eloquent: VirtualFitting
 *
 * Tabla: virtual_fittings
 * Registro de cada intento de prueba virtual por IA.
 *
 * Máquina de Estados (status):
 *   pending → processing → completed
 *                        → failed
 *
 * @property int              $id
 * @property int              $user_id
 * @property int              $product_id
 * @property string           $original_image_path
 * @property string|null      $processed_image_path
 * @property string           $status
 * @property string|null      $ai_model_version
 * @property array|null       $ai_parameters
 * @property array|null       $ai_metadata
 * @property string|null      $error_message
 * @property int|null         $processing_time_ms
 * @property int|null         $user_rating
 * @property \Carbon\Carbon   $created_at
 * @property \Carbon\Carbon   $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 */
final class VirtualFitting extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'product_id',
        'original_image_path',
        'processed_image_path',
        'status',
        'ai_model_version',
        'ai_parameters',
        'ai_metadata',
        'error_message',
        'processing_time_ms',
        'user_rating',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'ai_parameters'     => 'array',
        'ai_metadata'       => 'array',
        'processing_time_ms'=> 'integer',
        'user_rating'       => 'integer',
    ];

    // ─── Estados (constantes para evitar strings mágicos) ────────────────────

    public const STATUS_PENDING    = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_COMPLETED  = 'completed';
    public const STATUS_FAILED     = 'failed';

    // ─── Relaciones ───────────────────────────────────────────────────────────

    /**
     * Usuario que realizó la prueba.
     *
     * @return BelongsTo<User, VirtualFitting>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Producto que se está "probando".
     *
     * @return BelongsTo<Product, VirtualFitting>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // ─── Helpers de Estado ────────────────────────────────────────────────────

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isProcessing(): bool
    {
        return $this->status === self::STATUS_PROCESSING;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function isFailed(): bool
    {
        return $this->status === self::STATUS_FAILED;
    }
}
