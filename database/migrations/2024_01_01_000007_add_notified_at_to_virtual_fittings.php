<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('virtual_fittings', static function (Blueprint $table): void {
            // Marca cuándo el usuario vio la notificación de esta prueba.
            // NULL = no vista aún → aparece en el panel de notificaciones.
            $table->timestamp('notified_at')->nullable()->after('error_message');
        });
    }

    public function down(): void
    {
        Schema::table('virtual_fittings', static function (Blueprint $table): void {
            $table->dropColumn('notified_at');
        });
    }
};
