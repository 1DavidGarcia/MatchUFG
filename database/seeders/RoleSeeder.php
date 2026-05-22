<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * RoleSeeder — Datos Maestros de Roles (RBAC)
 *
 * Idempotente: Usa updateOrInsert() para que re-ejecutar el seeder
 * no genere registros duplicados en Supabase.
 */
class RoleSeeder extends Seeder
{
    /**
     * Roles del sistema.
     * La columna 'slug' es la clave de negocio (usada por RoleMiddleware).
     *
     * @var array<int, array{name: string, slug: string, description: string}>
     */
    private const ROLES = [
        [
            'name'        => 'Administrador',
            'slug'        => 'admin',
            'description' => 'Acceso total al panel de administración y gestión del catálogo.',
        ],
        [
            'name'        => 'Cliente',
            'slug'        => 'customer',
            'description' => 'Usuario registrado con acceso al probador virtual IA.',
        ],
    ];

    public function run(): void
    {
        foreach (self::ROLES as $role) {
            // updateOrInsert: busca por 'slug' y actualiza o inserta
            // Garantiza idempotencia en múltiples ejecuciones
            DB::table('roles')->updateOrInsert(
                ['slug' => $role['slug']],  // condición de búsqueda
                [
                    'name'        => $role['name'],
                    'description' => $role['description'],
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]
            );
        }

        $this->command->info('✅ Roles insertados: admin, customer.');
    }
}
