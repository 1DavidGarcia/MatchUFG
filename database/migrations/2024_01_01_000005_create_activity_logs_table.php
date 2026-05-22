<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('action', 60);           // 'product.created', 'product.deleted', etc.
            $table->string('subject_type', 100);    // 'Product', 'Category'
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('description', 500);
            $table->jsonb('metadata')->nullable();  // datos extra (sku, nombre, etc.)
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            // Índices para búsquedas frecuentes en el dashboard
            $table->index('user_id');
            $table->index('action');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
