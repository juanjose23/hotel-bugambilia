<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tes_entregas_turno_caja', function (Blueprint $t): void {
            $t->id();
            $t->uuid('clave_operacion')->unique();
            $t->foreignId('sesion_id')->constrained('tes_sesiones_caja')->restrictOnDelete();
            $t->foreignId('origen_id')->constrained('users')->restrictOnDelete();
            $t->foreignId('destino_id')->constrained('users')->restrictOnDelete();
            $t->foreignId('recibido_por')->nullable()->constrained('users')->nullOnDelete();
            $t->string('referencia', 150);
            $t->string('estado', 20)->default('pendiente');
            $t->json('conteo')->nullable();
            $t->timestamp('solicitado_at')->nullable();
            $t->timestamp('recibido_at')->nullable();
            $t->text('motivo_cancelacion')->nullable();
            $t->foreignId('cancelado_por')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('cancelado_at')->nullable();
            $t->timestamps();

            $t->index(['sesion_id']);
            $t->index(['estado']);
            $t->index(['origen_id', 'estado']);
            $t->index(['destino_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tes_entregas_turno_caja');
    }
};
