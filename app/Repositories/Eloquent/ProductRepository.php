<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Implementación Eloquent del ProductRepositoryInterface.
 *
 * Responsabilidad Única (SOLID – S):
 *   Encapsula TODA la lógica de acceso a datos del catálogo de productos.
 *   Los Services son los únicos consumidores válidos de esta clase.
 *
 * Rendimiento:
 *   - Eager loading con `with()` para evitar el problema N+1.
 *   - `decrementStock` usa una transacción con bloqueo pesimista (lockForUpdate)
 *     para garantizar atomicidad en entornos concurrentes.
 */
final class ProductRepository implements ProductRepositoryInterface
{
    public function __construct(
        private readonly Product $model
    ) {}

    /**
     * {@inheritdoc}
     */
    public function paginate(int $perPage = 20, array $filters = []): LengthAwarePaginator
    {
        return $this->model
            ->newQuery()
            ->with(['category'])
            ->when(
                isset($filters['category_id']),
                fn ($q) => $q->where('category_id', (int) $filters['category_id'])
            )
            ->when(
                isset($filters['gender']) && $filters['gender'] !== '',
                fn ($q) => $q->where('gender', $filters['gender'])
            )
            ->when(
                isset($filters['min_price']),
                fn ($q) => $q->where('price', '>=', (float) $filters['min_price'])
            )
            ->when(
                isset($filters['max_price']),
                fn ($q) => $q->where('price', '<=', (float) $filters['max_price'])
            )
            ->when(
                isset($filters['is_featured']),
                fn ($q) => $q->where('is_featured', (bool) $filters['is_featured'])
            )
            ->when(
                isset($filters['search']) && $filters['search'] !== '',
                fn ($q) => $q->where(static function ($q) use ($filters): void {
                    $term = '%' . $filters['search'] . '%';
                    // ILIKE en PostgreSQL (case-insensitive) – Parámetro enlazado
                    $q->whereRaw('LOWER(name) LIKE LOWER(?)', [$term])
                      ->orWhereRaw('LOWER(description) LIKE LOWER(?)', [$term])
                      ->orWhereRaw('LOWER(sku) LIKE LOWER(?)', [$term]);
                })
            )
            ->when(
                // Filtro de stock: inyectado por ProductService::getAvailableProducts()
                // El repositorio no decide la regla de negocio; solo la aplica si se indica
                isset($filters['has_stock']) && $filters['has_stock'] === true,
                fn ($q) => $q->where('stock', '>', 0)
            )
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * {@inheritdoc}
     */
    public function findById(int $id): Product
    {
        return $this->model->newQuery()->with(['category'])->findOrFail($id);
    }

    /**
     * {@inheritdoc}
     */
    public function findBySlug(string $slug): Product
    {
        return $this->model
            ->newQuery()
            ->with(['category'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
    }

    /**
     * {@inheritdoc}
     */
    public function findBySku(string $sku): ?Product
    {
        return $this->model->newQuery()->where('sku', $sku)->first();
    }

    /**
     * {@inheritdoc}
     */
    public function create(array $data): Product
    {
        Log::info('ProductRepository: Creando producto.', ['sku' => $data['sku'] ?? 'N/A']);

        return $this->model->newQuery()->create($data);
    }

    /**
     * {@inheritdoc}
     */
    public function update(int $id, array $data): Product
    {
        $product = $this->findById($id);
        $product->update($data);

        return $product->fresh(['category']);
    }

    /**
     * {@inheritdoc}
     */
    public function delete(int $id): bool
    {
        $product = $this->findById($id);

        Log::info('ProductRepository: Soft-delete de producto.', ['product_id' => $id]);

        return (bool) $product->delete();
    }

    /**
     * {@inheritdoc}
     */
    public function getFeatured(int $limit = 8): Collection
    {
        return $this->model
            ->newQuery()
            ->with(['category'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('updated_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * {@inheritdoc}
     */
    public function findByCategoryWithChildren(int $categoryId, int $perPage = 20): LengthAwarePaginator
    {
        // Busca en la categoría dada Y en sus subcategorías directas
        return $this->model
            ->newQuery()
            ->with(['category'])
            ->where('is_active', true)
            ->where(static function ($q) use ($categoryId): void {
                $q->where('category_id', $categoryId)
                  ->orWhereHas(
                      'category',
                      fn ($q) => $q->where('parent_id', $categoryId)
                  );
            })
            ->paginate($perPage);
    }

    /**
     * {@inheritdoc}
     *
     * Se usa un bloqueo pesimista (SELECT ... FOR UPDATE) dentro de una
     * transacción para garantizar atomicidad en entornos de alta concurrencia.
     * Esto previene condiciones de carrera en la gestión del inventario.
     */
    public function decrementStock(int $productId, int $quantity): bool
    {
        return DB::transaction(static function () use ($productId, $quantity): bool {
            $product = Product::query()
                ->lockForUpdate()
                ->findOrFail($productId);

            if ($product->stock < $quantity) {
                Log::warning('ProductRepository: Stock insuficiente.', [
                    'product_id'  => $productId,
                    'requested'   => $quantity,
                    'available'   => $product->stock,
                ]);

                throw new \RuntimeException(
                    "Stock insuficiente para el producto ID {$productId}."
                );
            }

            $product->decrement('stock', $quantity);

            return true;
        });
    }
}
