<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Services\Ecommerce\ProductService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

/**
 * ProductServiceTest — Pruebas Unitarias del Servicio de Productos
 *
 * Principio clave del testing unitario:
 *   Se testea la LÓGICA DEL SERVICIO de forma aislada.
 *   El repositorio es simulado (mocked) para que los tests:
 *     1. No requieran conexión a Supabase.
 *     2. Sean deterministas y rápidos (< 100ms cada uno).
 *     3. Fallen solo cuando la lógica del servicio es incorrecta.
 *
 * Cobertura que aporta este archivo:
 *   - ProductService::getAvailableProducts()  → fuerza filtro has_stock=true
 *   - ProductService::getFeaturedProducts()   → delega al repositorio
 *   - ProductService::createProduct()         → auto-genera slug
 *   - ProductService::deleteProduct()         → delega al repositorio
 *
 * Ejecutar:
 *   php artisan test tests/Unit/ProductServiceTest.php --coverage
 */
class ProductServiceTest extends TestCase
{
    private ProductService $service;

    /** @var MockInterface&ProductRepositoryInterface */
    private MockInterface $repositoryMock;

    /**
     * Se ejecuta antes de CADA test.
     * Crea el mock del repositorio e inyecta en el servicio.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Crear el mock de la INTERFAZ (no de la implementación concreta).
        // Esto valida que el Servicio dependa de la abstracción – Principio D de SOLID.
        $this->repositoryMock = Mockery::mock(ProductRepositoryInterface::class);

        // Inyección de Dependencias manual: pasamos el mock al constructor del servicio
        $this->service = new ProductService($this->repositoryMock);
    }

    /**
     * Se ejecuta después de CADA test.
     * Limpia Mockery para evitar falsos positivos entre tests.
     */
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    // ─── Tests de getAvailableProducts() ─────────────────────────────────────

    /** @test */
    public function it_forces_has_stock_filter_when_listing_available_products(): void
    {
        // ARRANGE: Configurar el mock para verificar que se llame con has_stock=true
        $paginatorMock = Mockery::mock(LengthAwarePaginator::class);

        $this->repositoryMock
            ->shouldReceive('paginate')
            ->once()
            ->withArgs(static function (int $perPage, array $filters): bool {
                // Aserción clave: el servicio DEBE inyectar has_stock=true
                return $perPage === 12
                    && isset($filters['has_stock'])
                    && $filters['has_stock'] === true;
            })
            ->andReturn($paginatorMock);

        // ACT
        $result = $this->service->getAvailableProducts(filters: [], perPage: 12);

        // ASSERT
        $this->assertSame($paginatorMock, $result);
    }

    /** @test */
    public function it_preserves_user_filters_when_listing_available_products(): void
    {
        // ARRANGE: El usuario aplica un filtro de categoría y el servicio lo conserva
        $userFilters   = ['category_id' => 5, 'gender' => 'female'];
        $paginatorMock = Mockery::mock(LengthAwarePaginator::class);

        $this->repositoryMock
            ->shouldReceive('paginate')
            ->once()
            ->withArgs(static function (int $perPage, array $filters) use ($userFilters): bool {
                return $filters['category_id'] === $userFilters['category_id']
                    && $filters['gender']      === $userFilters['gender']
                    && $filters['has_stock']   === true; // Siempre forzado
            })
            ->andReturn($paginatorMock);

        // ACT
        $this->service->getAvailableProducts(filters: $userFilters, perPage: 20);

        // ASSERT: Mockery verifica automáticamente que shouldReceive se cumplió
        $this->addToAssertionCount(1);
    }

    // ─── Tests de getFeaturedProducts() ──────────────────────────────────────

    /** @test */
    public function it_returns_featured_products_with_given_limit(): void
    {
        // ARRANGE
        $fakeProducts = new Collection([
            $this->makeFakeProduct(1, 'Camiseta Premium', 299.99),
            $this->makeFakeProduct(2, 'Pantalón Slim', 599.00),
        ]);

        $this->repositoryMock
            ->shouldReceive('getFeatured')
            ->once()
            ->with(4)
            ->andReturn($fakeProducts);

        // ACT
        $result = $this->service->getFeaturedProducts(limit: 4);

        // ASSERT
        $this->assertCount(2, $result);
        $this->assertEquals('Camiseta Premium', $result->first()->name);
    }

    /** @test */
    public function it_delegates_to_repository_with_default_limit_of_8(): void
    {
        // ARRANGE: Sin pasar limit, el servicio usa 8 por defecto
        $this->repositoryMock
            ->shouldReceive('getFeatured')
            ->once()
            ->with(8)
            ->andReturn(new Collection());

        // ACT
        $this->service->getFeaturedProducts();

        // ASSERT
        $this->addToAssertionCount(1); // Mockery verifica la llamada
    }

    // ─── Tests de createProduct() ─────────────────────────────────────────────

    /** @test */
    public function it_auto_generates_slug_when_not_provided(): void
    {
        // ARRANGE
        $inputData = [
            'name'        => 'Camiseta Blanca Premium',
            'sku'         => 'CAM-BLA-001',
            'price'       => 299.99,
            'category_id' => 1,
        ];

        $createdProduct        = $this->makeFakeProduct(1, $inputData['name'], $inputData['price']);
        $createdProduct->slug  = 'camiseta-blanca-premium';

        // Verificar que el repositorio recibe los datos CON el slug generado
        $this->repositoryMock
            ->shouldReceive('create')
            ->once()
            ->withArgs(static function (array $data): bool {
                return isset($data['slug'])
                    && $data['slug'] === 'camiseta-blanca-premium';
            })
            ->andReturn($createdProduct);

        // ACT
        $result = $this->service->createProduct($inputData);

        // ASSERT
        $this->assertInstanceOf(Product::class, $result);
        $this->assertEquals('camiseta-blanca-premium', $result->slug);
    }

    /** @test */
    public function it_uses_provided_slug_without_modification(): void
    {
        // ARRANGE: Si el slug ya viene definido, NO debe ser regenerado
        $inputData = [
            'name'        => 'Producto Test',
            'slug'        => 'mi-slug-personalizado',
            'sku'         => 'TEST-001',
            'price'       => 100.0,
            'category_id' => 1,
        ];

        $product       = $this->makeFakeProduct(1, 'Producto Test', 100.0);
        $product->slug = 'mi-slug-personalizado';

        $this->repositoryMock
            ->shouldReceive('create')
            ->once()
            ->withArgs(static function (array $data): bool {
                return $data['slug'] === 'mi-slug-personalizado';
            })
            ->andReturn($product);

        // ACT
        $this->service->createProduct($inputData);

        // ASSERT: verificado por Mockery
        $this->addToAssertionCount(1);
    }

    // ─── Tests de deleteProduct() ─────────────────────────────────────────────

    /** @test */
    public function it_delegates_deletion_to_repository_and_returns_true(): void
    {
        // ARRANGE
        $this->repositoryMock
            ->shouldReceive('delete')
            ->once()
            ->with(42)
            ->andReturn(true);

        // ACT
        $result = $this->service->deleteProduct(42);

        // ASSERT
        $this->assertTrue($result);
    }

    /** @test */
    public function it_returns_false_when_repository_deletion_fails(): void
    {
        // ARRANGE
        $this->repositoryMock
            ->shouldReceive('delete')
            ->once()
            ->with(99)
            ->andReturn(false);

        // ACT
        $result = $this->service->deleteProduct(99);

        // ASSERT
        $this->assertFalse($result);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Crea un Product falso sin tocar la base de datos.
     * makePartial() permite que los atributos sean asignables.
     */
    private function makeFakeProduct(int $id, string $name, float $price): Product
    {
        $product        = new Product();
        $product->id    = $id;
        $product->name  = $name;
        $product->price = $price;
        $product->stock = 10;

        return $product;
    }
}
