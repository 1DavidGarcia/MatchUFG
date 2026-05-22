<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('image_path');
            $table->boolean('is_active')->default(false);
            $table->unsignedTinyInteger('position');
            $table->timestamps();
        });

        DB::statement('ALTER TABLE banners ADD CONSTRAINT banners_position_check CHECK (position IN (1, 2, 3))');

        // PostgreSQL: evita dos banners activos en la misma posicion.
        DB::statement('CREATE UNIQUE INDEX banners_active_position_unique ON banners (position) WHERE is_active = true');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS banners_active_position_unique');
        Schema::dropIfExists('banners');
    }
};
