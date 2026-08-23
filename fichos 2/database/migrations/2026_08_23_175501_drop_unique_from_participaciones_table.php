<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participaciones', function (Blueprint $table) {
            $table->dropUnique('participaciones_aprendiz_mesa_unique');
        });
    }

    public function down(): void
    {
        Schema::table('participaciones', function (Blueprint $table) {
            $table->unique(['aprendiz_id', 'mesa_id'], 'participaciones_aprendiz_mesa_unique');
        });
    }
};
