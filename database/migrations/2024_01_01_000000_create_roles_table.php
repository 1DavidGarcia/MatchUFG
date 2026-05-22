<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración: Tabla `roles`
 *
 * Propósito: Define los roles disponibles en el sistema (RBAC).
 * Normalización: 3FN – Cada rol es una entidad independiente sin
 *   dependencias transitivas.
 * Índices: slug es único para búsquedas rápidas por nombre de rol.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', static function (Blueprint $table): void {
            $table->id();

            // Nombre legible del rol (ej: "Administrador", "Cliente")
            $table->string('name', 100);

            // Identificador técnico normalizado (ej: "admin", "customer")
            $table->string('slug', 100)->unique();

            // Descripción del alcance del rol para documentación interna
            $table->text('description')->nullable();

            $table->timestamps();

            // Índice compuesto para auditoría y búsquedas frecuentes
            $table->index(['slug', 'created_at']);
        });

        // Datos semilla de roles del sistema (no usar Seeder para datos
        // estructurales que deben existir en TODA instalación)
        \DB::table('roles')->insert([
            [
                'name'        => 'Administrador',
                'slug'        => 'admin',
                'description' => 'Acceso total al panel de administración.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Cliente',
                'slug'        => 'customer',
                'description' => 'Usuario registrado con acceso al probador virtual.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
