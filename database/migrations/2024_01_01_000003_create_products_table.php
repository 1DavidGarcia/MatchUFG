<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración: Tabla `products`
 *
 * Propósito: Catálogo de productos del E-commerce de ropa.
 * Normalización: 3FN – SKU único, precio como campo propio,
 *   ningún campo derivado almacenado.
 * Índices: Optimizados para las consultas más frecuentes del catálogo
 *   (filtro por categoría, búsqueda full-text, precio, stock).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', static function (Blueprint $table): void {
            $table->id();

            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->restrictOnDelete();

            // Stock Keeping Unit: identificador único de variante
            $table->string('sku', 100)->unique();

            $table->string('name', 300);
            $table->string('slug', 300)->unique();
            $table->text('description')->nullable();

            // DECIMAL para valores monetarios (evitar errores de punto flotante)
            $table->decimal('price', 10, 2);
            $table->decimal('compare_price', 10, 2)->nullable(); // Precio tachado

            // Gestión de inventario
            $table->unsignedInteger('stock')->default(0);
            $table->boolean('track_inventory')->default(true);

            // Imagen principal del producto (galería en tabla aparte en iteración 2)
            $table->string('main_image_path', 500)->nullable();

            // Metadatos del producto de ropa
            $table->json('sizes')->nullable();   // ["XS","S","M","L","XL"]
            $table->json('colors')->nullable();  // [{"name":"Rojo","hex":"#FF0000"}]
            $table->string('gender', 20)->nullable(); // male|female|unisex|kids
            $table->string('material', 200)->nullable();

            // Atributos de visibilidad y destacados
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);

            $table->timestamps();
            $table->softDeletes();

            // Índices compuestos para los patrones de consulta más comunes
            $table->index(['category_id', 'is_active', 'price']);
            $table->index(['is_active', 'is_featured', 'created_at']);
            $table->index(['sku']);
            $table->index(['slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
