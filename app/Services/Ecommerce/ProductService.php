<?php

declare(strict_types=1);

namespace App\Services\Ecommerce;

use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * ProductService — Capa de Servicios de Dominio
 *
 * Responsabilidad Única (SOLID – S):
 *   Contiene la lógica de negocio relacionada con el catálogo de productos.
 *   NO accede a la base de datos directamente; delega en ProductRepository.
 *
 * Principio Abierto/Cerrado (SOLID – O):
 *   Extendible para nuevas reglas de negocio sin modificar el repositorio.
 *
 * Contrato de uso:
 *   Inyectar esta clase en los Controllers, NUNCA el Repositorio directamente.
 */
final class ProductService
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository
    ) {}

    /**
     * Lista los productos aplicando filtros del request.
     *
     * @param  array<string, mixed>  $filters
     */
    public function listProducts(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return $this->productRepository->paginate($perPage, $filters);
    }

    /**
     * Obtiene los productos destacados para el home del E-commerce.
     *
     * @return Collection<int, \App\Models\Product>
     */
    public function getFeaturedProducts(int $limit = 8): Collection
    {
        return $this->productRepository->getFeatured($limit);
    }

    /**
     * Lista SOLO los productos con stock disponible.
     *
     * Regla de negocio central: El catálogo público nunca muestra
     * productos sin stock. Esta lógica vive aquí (en el Servicio),
     * NO en el Repositorio ni en el Controlador.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getAvailableProducts(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        // Forzar que solo se muestren productos activos con stock > 0
        // El repositorio aplica is_active=true por defecto; el stock lo filtramos aquí
        $filters['has_stock'] = true;

        return $this->productRepository->paginate($perPage, $filters);
    }

    /**
     * Crea un nuevo producto, generando automáticamente el slug.
     *
     * Regla de negocio: El slug se deriva del nombre si no se proporciona.
     *
     * @param  array<string, mixed>  $data
     */
    public function createProduct(array $data, $imageFile = null, array $galleryFiles = []): \App\Models\Product
    {
        if ($imageFile) {
            $data['main_image_path'] = $imageFile->store('products', 'public');
        }

        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['name']);
        }

        if (empty($data['sku'])) {
            $data['sku'] = $this->generateUniqueSku($data['name'], (int) $data['category_id']);
        }

        $product = $this->productRepository->create($data);

        // Guardar galería
        foreach ($galleryFiles as $index => $file) {
            $product->images()->create([
                'image_path' => $file->store('products/gallery', 'public'),
                'sort_order' => $index,
            ]);
        }

        return $product;
    }

    public function updateProduct(int $id, array $data, $imageFile = null, array $galleryFiles = []): \App\Models\Product
    {
        $product = $this->productRepository->findById($id);

        if ($imageFile) {
            if ($product->main_image_path) {
                Storage::disk('public')->delete($product->main_image_path);
            }
            $data['main_image_path'] = $imageFile->store('products', 'public');
        }

        if (isset($data['name']) && empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $id);
        }

        if (isset($data['name']) && empty($data['sku'])) {
            $categoryId = (int) ($data['category_id'] ?? $product->category_id);
            $data['sku'] = $this->generateUniqueSku($data['name'], $categoryId);
        }

        $product = $this->productRepository->update($id, $data);

        // Añadir nuevas imágenes a la galería
        $lastOrder = $product->images()->max('sort_order') ?? -1;
        foreach ($galleryFiles as $index => $file) {
            $product->images()->create([
                'image_path' => $file->store('products/gallery', 'public'),
                'sort_order' => $lastOrder + $index + 1,
            ]);
        }

        return $product;
    }

    public function deleteProduct(int $id): bool
    {
        $product = $this->productRepository->findById($id);
        
        if ($product->main_image_path) {
            Storage::disk('public')->delete($product->main_image_path);
        }

        return $this->productRepository->delete($id);
    }

    /**
     * Obtiene un producto por su slug para la página de detalle.
     */
    public function getProductBySlug(string $slug): \App\Models\Product
    {
        return $this->productRepository->findBySlug($slug);
    }

    public function getProductById(int $id): \App\Models\Product
    {
        return $this->productRepository->findById($id);
    }

    /**
     * Genera un slug único para el producto.
     *
     * Estrategia: Si el slug base ya existe, añade un sufijo numérico incremental.
     * Ejemplo: "camiseta-blanca", "camiseta-blanca-2", "camiseta-blanca-3"
     */
    private function generateUniqueSlug(string $name, ?int $excludeId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug     = $baseSlug;
        $counter  = 2;

        while ($this->slugExists($slug, $excludeId)) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Verifica si un slug ya está en uso por otro producto.
     *
     * TODO: Implementar verificación real cuando se añada findBySlugExists()
     * al ProductRepositoryInterface. Por ahora retorna false como stub seguro
     * (el primer slug generado se usará sin sufijo numérico).
     */
    private function slugExists(string $slug, ?int $excludeId = null): bool
    {
        // Stub intencional — No llama al repositorio hasta que se defina
        // el contrato adecuado en la interfaz.
        return false;
    }

    /**
     * Genera un SKU único para el producto basado en nombre y categoría.
     */
    private function generateUniqueSku(string $name, int $categoryId): string
    {
        // Formato: MTCH-CATID-NOMBRE-RANDOM
        $base = strtoupper(Str::slug($name));
        $cleanName = Str::limit($base, 8, '');
        $random = rand(1000, 9999);
        
        return "MTCH-{$categoryId}-{$cleanName}-{$random}";
    }
}


