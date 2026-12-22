<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tes_arqueos_caja', function (Blueprint $t): void {
            $t->id();
            $t->uuid('codigo')->unique();
            $t->foreignId('sesion_id')->constrained('tes_sesiones_caja')->restrictOnDelete();
            $t->foreignId('caja_id')->constrained('tes_cajas')->restrictOnDelete();
            $t->foreignId('moneda_id')->constrained('monedas')->restrictOnDelete();
            $t->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $t->foreignId('aprobado_por')->nullable()->constrained('users')->nullOnDelete();

            // Valores del arqueo
            $t->decimal('fondo_inicial', 14, 2);
            $t->decimal('ingresos_efectivo', 14, 2)->default(0);
            $t->decimal('egresos_efectivo', 14, 2)->default(0);
            $t->decimal('devoluciones_efectivo', 14, 2)->default(0);
            $t->decimal('retiros', 14, 2)->default(0);
            $t->decimal('reposiciones', 14, 2)->default(0);
            $t->decimal('efectivo_esperado', 14, 2);
            $t->decimal('efectivo_contado', 14, 2)->nullable();
            $t->decimal('diferencia', 14, 2)->nullable();
            $t->decimal('sobrante', 14, 2)->default(0);
            $t->decimal('faltante', 14, 2)->default(0);

            // Estado y autorización
            $t->string('estado', 20)->default('pendiente');
            $t->text('motivo_diferencia')->nullable();
            $t->timestamp('aprobado_at')->nullable();

            $t->timestamps();

            $t->index(['sesion_id', 'moneda_id']);
            $t->index(['estado']);
            $t->index(['usuario_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tes_arqueos_caja');
    }
};
