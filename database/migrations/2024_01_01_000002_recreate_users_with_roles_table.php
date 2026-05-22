<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración: Modificar tabla `users` (RBAC)
 *
 * Propósito: Añadir la FK hacia `roles` para implementar RBAC.
 *   Se recrea la tabla completa para asegurar el orden correcto de constraints
 *   ya que la migración original de Laravel no incluye role_id.
 * Normalización: 3FN – El rol es una entidad independiente; users solo
 *   almacena la FK, sin atributos del rol duplicados.
 * Seguridad: password utiliza bcrypt/argon2 mediante hashing de Laravel.
 *   is_active permite bloquear cuentas sin eliminarlas (RGPD).
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1. Primero eliminar la tabla original de Laravel y reconstruirla
        //    con todas las relaciones en un solo paso atómico.
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');

        // 2. Tabla users con FK a roles
        Schema::create('users', static function (Blueprint $table): void {
            $table->id();

            // FK RBAC: Por defecto 'customer' (role_id=2)
            $table->foreignId('role_id')
                  ->default(2)
                  ->constrained('roles')
                  ->restrictOnDelete(); // No borrar rol si hay usuarios asignados

            $table->string('name', 200);
            $table->string('email', 320)->unique();
            $table->timestamp('email_verified_at')->nullable();

            // Nunca almacenar en texto plano – Laravel aplica bcrypt/argon2
            $table->string('password');

            // Avatar del usuario (usado por el Probador Virtual)
            $table->string('avatar_path', 500)->nullable();

            // Bloqueo suave de cuenta sin eliminación (RGPD / auditoría)
            $table->boolean('is_active')->default(true);

            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            // Índices para búsquedas frecuentes en admin y autenticación
            $table->index(['email', 'is_active']);
            $table->index(['role_id']);
        });

        // 3. Tabla de reset de contraseñas (normalmente en migración original)
        Schema::create('password_reset_tokens', static function (Blueprint $table): void {
            $table->string('email', 320)->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // 4. Tabla de sesiones
        Schema::create('sessions', static function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index()->constrained('users')->nullOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
