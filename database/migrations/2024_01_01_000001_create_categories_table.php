<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración: Tabla `categories`
 *
 * Propósito: Catálogo jerárquico de categorías de productos.
 * Normalización: 3FN – Soporte para subcategorías mediante FK auto-referencial.
 *   Ningún atributo no-clave depende de otro atributo no-clave.
 * Índices: slug para SEO, parent_id para el árbol jerárquico.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', static function (Blueprint $table): void {
            $table->id();

            // FK auto-referencial para jerarquía de categorías (nullable = raíz)
            $table->foreignId('parent_id')
                  ->nullable()
                  ->constrained('categories')
                  ->nullOnDelete();

            $table->string('name', 150);

            // Slug SEO-friendly, único en toda la tabla
            $table->string('slug', 150)->unique();

            $table->text('description')->nullable();

            // Imagen representativa de la categoría
            $table->string('image_path', 500)->nullable();

            // Control de visibilidad en el catálogo
            $table->boolean('is_active')->default(true);

            // Orden de presentación
            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->timestamps();
            $table->softDeletes(); // Eliminación lógica para preservar integridad

            $table->index(['parent_id', 'is_active', 'sort_order']);
            $table->index(['slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
