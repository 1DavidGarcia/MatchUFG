<?php

declare(strict_types=1);

namespace App\Providers;

use App\Repositories\Eloquent\ProductRepository;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\Eloquent\EloquentCategoryRepository;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use Illuminate\Support\ServiceProvider;

/**
 * RepositoryServiceProvider
 *
 * Principio de Inversión de Dependencias (SOLID – D):
 *   Este provider es el único punto del sistema donde las interfaces (contratos)
 *   se vinculan con sus implementaciones concretas.
 *
 *   Beneficio: Para cambiar de Eloquent a una API externa o a Redis,
 *   basta con cambiar el binding aquí — sin tocar Services ni Controllers.
 *
 * Registro: Este provider DEBE estar listado en bootstrap/providers.php
 *   para que el contenedor de servicios de Laravel lo cargue.
 */
final class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Registra los bindings de interfaces a implementaciones.
     *
     * Usamos `bind` (no `singleton`) para que cada inyección reciba
     * una nueva instancia, evitando estado compartido entre requests.
     */
    public function register(): void
    {
        // ─── Repositorio de Usuarios ──────────────────────────────────────────
        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class
        );

        // ─── Repositorio de Productos ─────────────────────────────────────────
        $this->app->bind(
            ProductRepositoryInterface::class,
            ProductRepository::class
        );

        // ─── Repositorio de Categorías ────────────────────────────────────────
        $this->app->bind(
            CategoryRepositoryInterface::class,
            EloquentCategoryRepository::class
        );
    }

    /**
     * Bootstrap services.
     * Reservado para lógica que depende de que todos los providers estén cargados.
     */
    public function boot(): void
    {
        //
    }
}
