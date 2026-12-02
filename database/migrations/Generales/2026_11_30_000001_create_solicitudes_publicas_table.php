<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitudes_publicas', function (Blueprint $table): void {
            $table->id();
            $table->uuid('folio')->unique();
            $table->foreignId('servicio_id')->nullable()->constrained('servicios')->nullOnDelete();
            $table->string('tipo', 20);
            $table->string('nombre', 100);
            $table->string('email', 150);
            $table->string('telefono', 25);
            $table->string('asunto', 200);
            $table->text('mensaje')->nullable();
            $table->date('fecha_solicitada')->nullable();
            $table->time('hora_preferida')->nullable();
            $table->unsignedSmallInteger('personas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes_publicas');
    }
};
