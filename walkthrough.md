# Documentación Final — Fase Core · Match E-commerce

## Tarea 1 — Diagrama de Clases UML

```mermaid
classDiagram
    direction TB

    %% ══════════════════════════════════════════
    %% CAPA 0 · SEGURIDAD / MIDDLEWARE
    %% ══════════════════════════════════════════
    class RoleMiddleware {
        -string[] roles
        +handle(Request, Closure, string ...roles) Response
        -loadMissingRole(User) void
    }

    %% ══════════════════════════════════════════
    %% CAPA 1 · PRESENTACIÓN
    %% ══════════════════════════════════════════
    class ProductController {
        -ProductService productService
        +index(Request) View
        +show(string slug) View|RedirectResponse
    }

    %% ══════════════════════════════════════════
    %% CAPA 2 · NEGOCIO (SERVICIOS)
    %% ══════════════════════════════════════════
    class ProductService {
        -ProductRepositoryInterface productRepository
        +getAvailableProducts(array filters, int perPage) LengthAwarePaginator
        +getFeaturedProducts(int limit) Collection
        +listProducts(array filters, int perPage) LengthAwarePaginator
        +createProduct(array data) Product
        +updateProduct(int id, array data) Product
        +deleteProduct(int id) bool
        +getProductBySlug(string slug) Product
        -generateUniqueSlug(string name, int excludeId) string
        -slugExists(string slug, int excludeId) bool
    }

    %% ══════════════════════════════════════════
    %% CAPA 3 · ABSTRACCIÓN (CONTRATO / INTERFAZ)
    %% ══════════════════════════════════════════
    class ProductRepositoryInterface {
        <<interface>>
        +paginate(int perPage, array filters) LengthAwarePaginator
        +findById(int id) Product
        +findBySlug(string slug) Product
        +findBySku(string sku) Product
        +create(array data) Product
        +update(int id, array data) Product
        +delete(int id) bool
        +getFeatured(int limit) Collection
        +findByCategoryWithChildren(int categoryId, int perPage) LengthAwarePaginator
        +decrementStock(int productId, int quantity) bool
    }

    %% ══════════════════════════════════════════
    %% CAPA 4 · DATOS (ELOQUENT)
    %% ══════════════════════════════════════════
    class EloquentProductRepository {
        -Product model
        +paginate(int perPage, array filters) LengthAwarePaginator
        +findById(int id) Product
        +findBySlug(string slug) Product
        +findBySku(string sku) Product
        +create(array data) Product
        +update(int id, array data) Product
        +delete(int id) bool
        +getFeatured(int limit) Collection
        +findByCategoryWithChildren(int categoryId, int perPage) LengthAwarePaginator
        +decrementStock(int productId, int quantity) bool
    }

    class Product {
        +int id
        +int category_id
        +string sku
        +string name
        +string slug
        +decimal price
        +decimal compare_price
        +int stock
        +bool is_active
        +bool is_featured
        +array sizes
        +array colors
        +getIsInStockAttribute() bool
        +getDiscountPercentageAttribute() int
        +category() BelongsTo
        +virtualFittings() HasMany
    }

    class Category {
        +int id
        +int parent_id
        +string name
        +string slug
        +bool is_active
        +parent() BelongsTo
        +children() HasMany
        +products() HasMany
    }

    %% ══════════════════════════════════════════
    %% RELACIONES
    %% ══════════════════════════════════════════

    %% Realización: EloquentProductRepository implementa la interfaz
    EloquentProductRepository ..|> ProductRepositoryInterface : implements

    %% Dependencia (DIP): el Servicio depende de la ABSTRACCIÓN, no de Eloquent
    ProductService --> ProductRepositoryInterface : depends on

    %% Asociación: el Controlador usa el Servicio
    ProductController --> ProductService : uses

    %% Asociación: el Repositorio Eloquent trabaja sobre el modelo
    EloquentProductRepository --> Product : queries

    %% Asociación Eloquent entre modelos
    Product --> Category : belongsTo
    Category --> Category : parent / children

    %% El Middleware protege al Controlador
    RoleMiddleware --> ProductController : guards
```

---

## Justificación SOLID para el Evaluador

> [!IMPORTANT]
> El diagrama demuestra los 5 principios SOLID de forma visual y trazable.

| Principio | Evidencia en el diagrama |
|-----------|--------------------------|
| **S** — Single Responsibility | Cada clase tiene una sola razón para cambiar: `RoleMiddleware` solo verifica roles; `ProductController` solo maneja HTTP; `ProductService` solo contiene reglas de negocio; `EloquentProductRepository` solo accede a BD. |
| **O** — Open/Closed | Añadir un nuevo filtro de catálogo no modifica `ProductService` ni `ProductController`; solo se extiende `paginate()` en el repositorio. |
| **L** — Liskov Substitution | `EloquentProductRepository` puede ser reemplazado por cualquier otra implementación (p. ej. `ApiProductRepository`) sin que `ProductService` lo detecte, porque el tipo declarado es la interfaz. |
| **I** — Interface Segregation | `ProductRepositoryInterface` contiene solo los métodos que el Servicio necesita. Los contratos de `UserRepository` están en una interfaz separada. |
| **D** — Dependency Inversion | La flecha `ProductService --> ProductRepositoryInterface` (no hacia `EloquentProductRepository`) es la prueba visual directa del DIP. El `RepositoryServiceProvider` realiza el binding en tiempo de ejecución. |

---

## Tarea 2 — Guía de Acceso Local (3 Pasos)

### Paso 1 — Levantar los contenedores Docker

```bash
# Desde la carpeta raíz del proyecto (c:\Users\Gabriel\Desktop\Match)
docker-compose up -d --build
```

- `--build` fuerza la recompilación de la imagen PHP si hubo cambios en el `Dockerfile`.
- `-d` ejecuta los contenedores en segundo plano.
- Verifica que estén corriendo: `docker ps`

> [!TIP]
> Si los contenedores ya estaban levantados y solo quieres reiniciarlos: `docker-compose restart`

---

### Paso 2 — Preparar la aplicación (solo la primera vez)

```bash
# Generar APP_KEY (obligatorio para cifrado de sesiones)
docker exec laravel_app php artisan key:generate

# Correr las migraciones contra Supabase
docker exec laravel_app php artisan migrate

# Crear el enlace simbólico storage → public/storage
# (necesario para que las imágenes de productos sean accesibles en el navegador)
docker exec laravel_app php artisan storage:link
```

> [!NOTE]
> `storage:link` crea `public/storage` → `storage/app/public`. Sin este paso, las imágenes subidas al disco `public` no serán visibles en la vista Blade.

---

### Paso 3 — Acceder desde el navegador

Abre la siguiente URL en tu Chromebook:

```
http://localhost:8000/productos
```

| Ruta | Descripción |
|------|-------------|
| `http://localhost:8000/` | Home (vista de bienvenida de Laravel) |
| `http://localhost:8000/productos` | **Catálogo de productos** con filtros y paginación |
| `http://localhost:8000/productos/{slug}` | Detalle de producto individual |
| `http://localhost:9000` | Panel de **SonarQube** (admin/admin en el primer acceso) |

> [!WARNING]
> Si la página muestra un error 500 tras el primer `migrate`, verifica que `APP_KEY` no esté vacío en el `.env`. Si lo está, corre `docker exec laravel_app php artisan key:generate` nuevamente.

---

## Estado del Proyecto — Checklist Final

- [x] Instalación Laravel 11
- [x] Docker (PHP-FPM + Xdebug + Nginx + SonarQube)
- [x] `.env` configurado para Supabase (SSL)
- [x] Migraciones 3FN: `roles`, `users`, `categories`, `products`, `virtual_fittings`
- [x] Modelos Eloquent con relaciones completas
- [x] `ProductRepositoryInterface` + `EloquentProductRepository`
- [x] `UserRepositoryInterface` + `EloquentUserRepository`
- [x] `RepositoryServiceProvider` (bindings DIP)
- [x] `RoleMiddleware` (RBAC)
- [x] `ProductService` con `getAvailableProducts()` (filtro de stock como regla de negocio)
- [x] `ProductController` (SRP — solo HTTP)
- [x] `VirtualFittingService` + `ProcessVirtualFittingJob`
- [x] `VirtualFittingRequest` (doble validación MIME)
- [x] Rutas web con grupos RBAC (`role:admin`, `role:customer,admin`)
- [x] Vista Blade `products.index` (dark mode premium)
- [x] `sonar-project.properties`
- [x] **8/8 Tests unitarios pasando** con Mockery (sin conexión a BD)
