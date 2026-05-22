<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Migración de Índices de Rendimiento — Tabla products
 *
 * Justificación de cada índice:
 *
 * idx_products_slug:
 *   Las rutas /productos/{slug} ejecutan WHERE slug = ? en cada visita.
 *   Es la consulta más frecuente del catálogo público. Sin índice → Full Scan.
 *
 * idx_products_is_active_stock:
 *   Índice compuesto para: WHERE is_active = true AND stock > 0
 *   Cubre el 100% de las consultas del catálogo público (getAvailableProducts).
 *
 * idx_products_category_active:
 *   Cubre el filtro por categoría: WHERE category_id = ? AND is_active = true
 *
 * idx_products_featured:
 *   Cubre: WHERE is_featured = true AND is_active = true (home/destacados).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', static function (Blueprint $table): void {
            // Índice para slug (rutas de detalle — alta frecuencia)
            if (! self::pgIndexExists('idx_products_slug')) {
                $table->index('slug', 'idx_products_slug');
            }

            // Índice compuesto: catálogo público (is_active + stock)
            if (! self::pgIndexExists('idx_products_is_active_stock')) {
                $table->index(['is_active', 'stock'], 'idx_products_is_active_stock');
            }

            // Índice compuesto: filtro por categoría + activo
            if (! self::pgIndexExists('idx_products_category_active')) {
                $table->index(['category_id', 'is_active'], 'idx_products_category_active');
            }

            // Índice para productos destacados
            if (! self::pgIndexExists('idx_products_featured')) {
                $table->index('is_featured', 'idx_products_featured');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', static function (Blueprint $table): void {
            foreach (['idx_products_slug', 'idx_products_is_active_stock', 'idx_products_category_active', 'idx_products_featured'] as $index) {
                if (self::pgIndexExists($index)) {
                    $table->dropIndex($index);
                }
            }
        });
    }

    /**
     * Verifica si un índice existe en PostgreSQL antes de intentar crearlo.
     * Evita errores en ejecuciones repetidas (idempotencia).
     */
    private static function pgIndexExists(string $indexName): bool
    {
        return DB::table('pg_indexes')
            ->where('tablename', 'products')
            ->where('indexname', $indexName)
            ->exists();
    }
};
