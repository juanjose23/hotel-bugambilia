<?php

declare(strict_types=1);
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_solicitudes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('reserva_id')->constrained('reservas');
            $table->foreignId('usuario_id')->constrained('users');
            $table->string('tipo');
            $table->string('estado')->default('pendiente');
            $table->uuid('clave')->unique();
            $table->jsonb('datos');
            $table->jsonb('historial')->default('[]');
            $table->text('respuesta')->nullable();
            $table->timestamp('programada_para')->nullable();
            $table->timestamp('programada_hasta')->nullable();
            $table->foreignId('reservable_id')->nullable()->constrained('recursos_reservables');
            $table->foreignId('detalle_cuenta_id')->nullable()->unique()->constrained('cuenta_detalles');
            $table->timestamps();
            $table->index(['reserva_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_solicitudes');
    }
};
