<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurante_buffet_ubicaciones', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('buffet_id')->constrained('restaurante_buffets')->cascadeOnDelete();
            $table->foreignId('ubicacion_id')->constrained('ubicaciones')->restrictOnDelete();
            $table->unique(['buffet_id', 'ubicacion_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurante_buffet_ubicaciones');
    }
};
