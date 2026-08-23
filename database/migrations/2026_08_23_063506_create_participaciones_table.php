<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aprendiz_id')->constrained('aprendices')->cascadeOnDelete();
            $table->foreignId('mesa_id')->constrained('mesas')->cascadeOnDelete();
            $table->timestamp('escaneado_en')->useCurrent();

            $table->unique(['aprendiz_id', 'mesa_id'], 'participaciones_aprendiz_mesa_unique');
            $table->index('aprendiz_id');
            $table->index('mesa_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participaciones');
    }
};