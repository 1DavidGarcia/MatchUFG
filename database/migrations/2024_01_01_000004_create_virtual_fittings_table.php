<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración: Tabla `virtual_fittings`
 *
 * Propósito: Registro del historial del Probador Virtual IA.
 *   Cada fila representa un intento de "prueba" de un producto por un usuario.
 * Normalización: 3FN – Las rutas de imagen y el estado son atributos del
 *   fitting, no del usuario ni del producto.
 * Campos clave:
 *   - original_image_path : foto subida por el usuario (sin procesar)
 *   - processed_image_path: resultado generado por el modelo de IA
 *   - status              : estado del procesamiento (máquina de estados)
 *   - ai_model_version    : versión del modelo usado (para auditoría y A/B)
 *   - error_message       : captura el motivo del fallo si status='failed'
 *   - processing_time_ms  : métricas de rendimiento del pipeline IA
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('virtual_fittings', static function (Blueprint $table): void {
            $table->id();

            // FK al usuario que solicitó el fitting
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete(); // Si se elimina el usuario (RGPD), se eliminan sus fittings

            // FK al producto que se está "probando"
            $table->foreignId('product_id')
                  ->constrained('products')
                  ->restrictOnDelete();

            // ─── Imágenes ─────────────────────────────────────────────────────
            // Ruta de la foto original del usuario (validada estrictamente por MIME)
            $table->string('original_image_path', 500);

            // Ruta de la imagen generada por el modelo IA (null hasta que se procese)
            $table->string('processed_image_path', 500)->nullable();

            // ─── Máquina de Estados ───────────────────────────────────────────
            // pending   → En cola esperando ser procesado
            // processing→ El Job está ejecutándose actualmente
            // completed → El modelo IA terminó exitosamente
            // failed    → Ocurrió un error en el pipeline
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])
                  ->default('pending');

            // ─── Metadatos de IA ─────────────────────────────────────────────
            // Versión del modelo de IA utilizado (para auditoría y rollback)
            $table->string('ai_model_version', 50)->nullable();

            // Parámetros enviados al modelo (JSON para flexibilidad)
            $table->json('ai_parameters')->nullable();

            // Resultado adicional de la IA (confianza, puntuación, etc.)
            $table->json('ai_metadata')->nullable();

            // ─── Diagnóstico y Rendimiento ───────────────────────────────────
            // Mensaje de error capturado si status = 'failed'
            $table->text('error_message')->nullable();

            // Tiempo de procesamiento en milisegundos (KPI de rendimiento)
            $table->unsignedInteger('processing_time_ms')->nullable();

            // Puntuación de satisfacción del usuario (1-5, opcional)
            $table->unsignedTinyInteger('user_rating')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Índices para el panel de administración y el historial del usuario
            $table->index(['user_id', 'status', 'created_at']);
            $table->index(['product_id', 'status']);
            $table->index(['status', 'created_at']); // Para procesar la cola por fecha
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('virtual_fittings');
    }
};
