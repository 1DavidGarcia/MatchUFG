<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

/**
 * DatabaseSeeder — Datos Maestros del Sistema
 *
 * Orden de ejecución:
 *   1. RoleSeeder  → Inserta los roles del sistema (RBAC).
 *   2. AdminUserSeeder → Crea el usuario administrador inicial.
 *
 * Ejecutar:
 *   docker exec laravel_app php artisan db:seed
 *
 * Re-ejecutar sin duplicar (idempotente):
 *   docker exec laravel_app php artisan db:seed --force
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
