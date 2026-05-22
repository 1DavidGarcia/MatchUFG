<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * AdminUserSeeder — Usuario Administrador Inicial
 *
 * Crea el primer usuario administrador del sistema.
 * Idempotente: usa firstOrCreate() para no duplicar si se re-ejecuta.
 *
 * SEGURIDAD:
 *   - La contraseña se hashea con Hash::make() (bcrypt, 12 rounds).
 *   - El rol se asigna por FK, no por columna de texto.
 *   - Cambiar la contraseña en producción inmediatamente tras el deploy.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Obtener el ID del rol admin desde la tabla roles
        $adminRole = Role::where('slug', 'admin')->firstOrFail();

        // firstOrCreate: busca por email; si no existe, crea con los atributos dados
        $admin = User::firstOrCreate(
            ['email' => 'admin@match.com'],  // clave de búsqueda
            [
                'role_id'   => $adminRole->id,
                'name'      => 'Administrador',
                // Hash::make aplica bcrypt con los BCRYPT_ROUNDS del .env (12)
                'password'  => Hash::make('admin123'),
                'is_active' => true,
            ]
        );

        $this->command->info(
            $admin->wasRecentlyCreated
                ? '✅ Usuario administrador creado: admin@match.com'
                : '⚠️  El usuario admin@match.com ya existía, no se modificó.'
        );
    }
}
