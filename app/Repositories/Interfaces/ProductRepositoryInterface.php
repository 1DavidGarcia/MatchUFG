<?php

declare(strict_types=1);

namespace App\Repositories\Interfaces;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Contrato del Repositorio de Productos.
 *
 * Principio de Inversión de Dependencias (SOLID – D):
 *   Todas las consultas al catálogo de productos deben pasar
 *   por este contrato, desacoplando el origen de datos del dominio.
 *
 * @psalm-type ProductData = array{
 *   category_id: int,
 *   sku: string,
 *   name: string,
 *   slug: string,
 *   description?: string|null,
 *   price: float,
 *   compare_price?: float|null,
 *   stock?: int,
 *   main_image_path?: string|null,
 *   sizes?: array<string>|null,
 *   colors?: array<array{name:string, hex:string}>|null,
 *   gender?: string|null,
 *   is_active?: bool,
 *   is_featured?: bool,
 * }
 */
interface ProductRepositoryInterface
{
    /**
     * Lista paginada de productos con filtros aplicados.
     *
     * @param  int  $perPage
     * @param  array<string, mixed>  $filters  Acepta: category_id, gender, min_price,
     *                                          max_price, is_featured, search, sizes
     */
    public function paginate(int $perPage = 20, array $filters = []): LengthAwarePaginator;

    /**
     * Busca un producto por su ID.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function findById(int $id): Product;

    /**
     * Busca un producto por su slug (para URLs SEO-friendly).
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function findBySlug(string $slug): Product;

    /**
     * Busca un producto por su SKU.
     */
    public function findBySku(string $sku): ?Product;

    /**
     * Crea un nuevo producto en el catálogo.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Product;

    /**
     * Actualiza un producto existente.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(int $id, array $data): Product;

    /**
     * Soft delete de un producto.
     */
    public function delete(int $id): bool;

    /**
     * Obtiene los productos destacados (is_featured = true).
     *
     * @param  int  $limit
     * @return Collection<int, Product>
     */
    public function getFeatured(int $limit = 8): Collection;

    /**
     * Obtiene los productos de una categoría, incluyendo subcategorías.
     */
    public function findByCategoryWithChildren(int $categoryId, int $perPage = 20): LengthAwarePaginator;

    /**
     * Descuenta el stock de un producto atómicamente.
     *
     * @throws \RuntimeException Si no hay suficiente stock
     */
    public function decrementStock(int $productId, int $quantity): bool;
}
