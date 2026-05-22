<?php

declare(strict_types=1);

namespace App\Services\AI;

use App\Jobs\ProcessVirtualFittingJob;
use App\Models\VirtualFitting;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * VirtualFittingService — Orquestador del Probador Virtual IA
 *
 * Responsabilidad Única (SOLID – S):
 *   Gestiona el ciclo de vida completo de un intento de prueba virtual:
 *   1. Validar y almacenar la imagen original del usuario.
 *   2. Crear el registro en `virtual_fittings` con estado 'pending'.
 *   3. Despachar el Job asíncrono para el procesamiento por IA.
 *
 * Seguridad (XSS / Upload):
 *   La validación de tipo MIME real se realiza en VirtualFittingRequest
 *   (FormRequest), antes de que llegue a este servicio.
 *   Aquí, además, se genera un nombre de archivo aleatorio para prevenir
 *   path traversal y sobreescritura de archivos.
 */
final class VirtualFittingService
{
    /**
     * Directorio de almacenamiento de imágenes originales del usuario.
     * Se usa el disco 'local' (storage/app/private) para no exponer las fotos.
     */
    private const ORIGINAL_IMAGES_PATH = 'virtual-fittings/originals';

    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}

    /**
     * Inicia un proceso de prueba virtual.
     *
     * Flujo:
     *  1. Almacena la imagen de forma segura con nombre UUID.
     *  2. Crea el registro en BD con status='pending' dentro de una transacción.
     *  3. Despacha el Job asíncrono al worker de colas.
     *
     * @param  int           $userId     ID del usuario autenticado
     * @param  int           $productId  ID del producto a "probar"
     * @param  UploadedFile  $photo      Imagen del usuario (ya validada por FormRequest)
     * @return VirtualFitting            El registro creado con status 'pending'
     *
     * @throws \Throwable Si falla la transacción de BD
     */
    public function initiateFitting(
        int $userId,
        int $productId,
        UploadedFile $photo
    ): VirtualFitting {
        // 1. Almacenar imagen con nombre seguro (UUID + extensión validada)
        $extension    = $photo->extension(); // Extensión inferida del MIME real
        $safeName     = sprintf('%s.%s', \Illuminate\Support\Str::uuid(), $extension);
        $storagePath  = Storage::disk('local')->putFileAs(
            self::ORIGINAL_IMAGES_PATH,
            $photo,
            $safeName
        );

        Log::info('VirtualFittingService: Imagen almacenada.', [
            'user_id'    => $userId,
            'product_id' => $productId,
            'path'       => $storagePath,
        ]);

        // 2. Crear registro en BD y despachar Job en una transacción atómica.
        //    Si el dispatch falla, el registro en BD también se revierte.
        $fitting = DB::transaction(static function () use (
            $userId, $productId, $storagePath
        ): VirtualFitting {
            $fitting = VirtualFitting::create([
                'user_id'             => $userId,
                'product_id'          => $productId,
                'original_image_path' => $storagePath,
                'status'              => 'pending',
            ]);

            // 3. Despachar el Job al worker de colas (procesamiento asíncrono)
            ProcessVirtualFittingJob::dispatch($fitting->id);

            return $fitting;
        });

        Log::info('VirtualFittingService: Fitting creado y Job despachado.', [
            'fitting_id' => $fitting->id,
        ]);

        return $fitting;
    }

    /**
     * Obtiene el historial de pruebas virtuales de un usuario.
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getUserHistory(int $userId, int $perPage = 10): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return VirtualFitting::query()
            ->with(['product.category'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Marca un fitting como fallido y registra el error.
     * Invocado desde el Job en caso de excepción.
     */
    public function markAsFailed(int $fittingId, string $errorMessage): void
    {
        VirtualFitting::query()->where('id', $fittingId)->update([
            'status'        => 'failed',
            'error_message' => $errorMessage,
        ]);

        Log::error('VirtualFittingService: Fitting marcado como fallido.', [
            'fitting_id' => $fittingId,
            'error'      => $errorMessage,
        ]);
    }

    /**
     * Marca un fitting como completado, guardando la imagen procesada y métricas.
     *
     * @param  array<string, mixed>  $aiResult  Resultado devuelto por el modelo de IA
     */
    public function markAsCompleted(int $fittingId, array $aiResult): void
    {
        VirtualFitting::query()->where('id', $fittingId)->update([
            'status'               => 'completed',
            'processed_image_path' => $aiResult['processed_image_path'] ?? null,
            'ai_model_version'     => $aiResult['model_version'] ?? null,
            'ai_metadata'          => $aiResult['metadata'] ?? null,
            'processing_time_ms'   => $aiResult['processing_time_ms'] ?? null,
        ]);
    }
}
