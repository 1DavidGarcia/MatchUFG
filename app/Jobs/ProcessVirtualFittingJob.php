<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\AuditLog;
use App\Models\VirtualFitting;
use App\Services\AI\VirtualFittingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;


/**
 * ProcessVirtualFittingJob — Job de Procesamiento Asíncrono con IA
 *
 * Flujo:
 *  1. Marca el fitting como 'processing'.
 *  2. Resuelve las rutas absolutas de las imágenes en disco.
 *  3. Invoca el micro-script Node.js (scripts/ai_fitting.js) mediante
 *     Symfony\Process con la API key inyectada como variable de entorno.
 *  4. Si Node imprime SUCCESS → marca como 'completed' y guarda la ruta.
 *     Si Node imprime ERROR:... o el proceso falla → marca como 'failed'.
 *
 * Queue: 'ai-processing' | Timeout: 300s | Intentos: 3
 */
final class ProcessVirtualFittingJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries   = 3;
    public int $timeout = 300;

    /** @var array<int, int> Backoff exponencial entre reintentos (segundos) */
    public array $backoff = [30, 60, 120];

    public function __construct(public readonly int $fittingId)
    {
        $this->onQueue('ai-processing');
    }

    // ─────────────────────────────────────────────────────────────────────────
    public function handle(VirtualFittingService $fittingService): void
    {
        $startTime = microtime(true);

        Log::info('[AI Fitting] Iniciando Job.', [
            'fitting_id' => $this->fittingId,
            'attempt'    => $this->attempts(),
        ]);

        // ── 1. Recuperar el registro ──────────────────────────────────────────
        $fitting = VirtualFitting::with('product')->findOrFail($this->fittingId);

        // ── 2. Marcar como en proceso ─────────────────────────────────────────
        $fitting->update(['status' => VirtualFitting::STATUS_PROCESSING]);

        try {
            // ── 3. Resolver rutas absolutas en disco ──────────────────────────
            //    original_image_path → foto del usuario (ej: fittings/user_123.jpg)
            //    product.main_image_path → foto del producto
            $userImagePath    = Storage::disk('public')->path($fitting->original_image_path);
            $productImagePath = Storage::disk('public')->path(
                $fitting->product->main_image_path ?? throw new \RuntimeException(
                    'El producto no tiene imagen principal.'
                )
            );

            // Verificar que los archivos existen en disco
            foreach ([$userImagePath, $productImagePath] as $path) {
                if (!file_exists($path)) {
                    throw new \RuntimeException("Archivo no encontrado en disco: {$path}");
                }
            }

            // ── 4. Definir ruta de salida ─────────────────────────────────────
            $outputRelative = 'fittings/processed/result_' . $this->fittingId . '_' . time() . '.png';
            $outputAbsolute = Storage::disk('public')->path($outputRelative);

            // Asegurar que el directorio existe
            $outputDir = dirname($outputAbsolute);
            if (!is_dir($outputDir)) {
                mkdir($outputDir, 0755, true);
            }

            // ── 5. Ejecutar el micro-script de Node.js ────────────────────────
            $process = new Process(
                command: ['node', base_path('scripts/ai_fitting.js'), $userImagePath, $productImagePath, $outputAbsolute],
                cwd: base_path(),
                env: [
                    // Inyectar la API key de forma segura (nunca hardcodeada)
                    'GEMINI_API_KEY' => config('services.gemini.key'),
                    // Pasar el PATH del sistema para que Node encuentre sus módulos
                    'PATH'           => getenv('PATH') ?: '/usr/local/bin:/usr/bin:/bin',
                    'NODE_PATH'      => base_path('node_modules'),
                ],
                timeout: 280, // Ligeramente menor al timeout del Job
            );

            $process->run();

            // ── 6. Evaluar resultado ──────────────────────────────────────────
            $output    = trim($process->getOutput());
            $nodeStderr = trim($process->getErrorOutput());

            // Log siempre el stderr de Node (muestra reintentos, tamaño, etc.)
            if ($nodeStderr) {
                Log::info('[AI Fitting] Node.js stderr (diagnóstico):', [
                    'fitting_id' => $this->fittingId,
                    'stderr'     => $nodeStderr,
                ]);
            }

            if (!$process->isSuccessful() || !str_starts_with($output, 'SUCCESS')) {
                $errorDetail = $nodeStderr ?: $output;
                throw new \RuntimeException("Script Node.js falló: {$errorDetail}");
            }

            // Verificar que el archivo de salida realmente existe
            if (!file_exists($outputAbsolute) || filesize($outputAbsolute) === 0) {
                throw new \RuntimeException('La imagen procesada no fue generada o está vacía.');
            }

            // ── 7. Marcar como completado ─────────────────────────────────────
            $processingTimeMs = (int) round((microtime(true) - $startTime) * 1000);

            $fittingService->markAsCompleted($this->fittingId, [
                'processed_image_path' => $outputRelative,
                'model_version'        => 'gemini-3.1-flash-image-preview',
                'processing_time_ms'   => $processingTimeMs,
                'metadata'             => [
                    'script_output' => $output,
                    'attempt'       => $this->attempts(),
                ],
            ]);

            Log::info('[AI Fitting] Procesamiento completado exitosamente.', [
                'fitting_id'         => $this->fittingId,
                'output_path'        => $outputRelative,
                'processing_time_ms' => $processingTimeMs,
            ]);

            // Auditoría Avanzada
            AuditLog::record(
                'ai_generation',
                'ai_job_success',
                "Prueba virtual generada para Fitting #{$this->fittingId}",
                [
                    'fitting_id' => $this->fittingId,
                    'time_ms'    => $processingTimeMs,
                    'user_id'    => $fitting->user_id
                ],
                $fitting->user_id
            );


        } catch (\Throwable $e) {
            $this->handleFailure($e, $fittingService);

            // Re-lanzar para que Laravel aplique el backoff y reintente
            throw $e;
        }
    }

    // ─────────────────────────────────────────────────────────────────────────
    /**
     * Invocado automáticamente cuando se agotan todos los intentos.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('[AI Fitting] Job fallido definitivamente.', [
            'fitting_id' => $this->fittingId,
            'error'      => $exception->getMessage(),
            'trace'      => $exception->getTraceAsString(),
        ]);

        app(VirtualFittingService::class)->markAsFailed(
            $this->fittingId,
            $exception->getMessage()
        );

        // Auditoría Avanzada
        AuditLog::record(
            'system_log',
            'ai_job_failed',
            "Error definitivo en procesamiento IA (Fitting #{$this->fittingId})",
            [
                'fitting_id' => $this->fittingId,
                'error'      => $exception->getMessage(),
                'trace'      => substr($exception->getTraceAsString(), 0, 500)
            ]
        );

    }

    // ─────────────────────────────────────────────────────────────────────────
    private function handleFailure(\Throwable $e, VirtualFittingService $fittingService): void
    {
        Log::warning('[AI Fitting] Error en intento #' . $this->attempts() . '.', [
            'fitting_id' => $this->fittingId,
            'error'      => $e->getMessage(),
        ]);

        // Solo marcar como failed en el último intento para no truncar el backoff
        if ($this->attempts() >= $this->tries) {
            $fittingService->markAsFailed($this->fittingId, $e->getMessage());
        }
    }
}
