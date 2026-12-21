<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tes_limites_caja', function (Blueprint $t): void {
            $t->id();
            $t->foreignId('caja_id')->constrained('tes_cajas')->restrictOnDelete();
            $t->foreignId('moneda_id')->constrained('monedas')->restrictOnDelete();

            // Límites de fondo inicial
            $t->decimal('fondo_inicial_minimo', 14, 2)->default(0);
            $t->decimal('fondo_inicial_maximo', 14, 2)->default(99999999.99);

            // Límites de efectivo físico en caja
            $t->decimal('efectivo_maximo_permitido', 14, 2)->default(99999999.99);
            $t->decimal('efectivo_minimo_operativo', 14, 2)->default(0);

            // Límites por operación
            $t->decimal('importe_maximo_retiro', 14, 2)->default(99999999.99);
            $t->decimal('importe_maximo_egreso', 14, 2)->default(99999999.99);
            $t->decimal('importe_maximo_devolucion', 14, 2)->default(99999999.99);

            // Diferencia arqueo
            $t->decimal('diferencia_maxima_arqueo', 14, 2)->default(0);

            // Límites por cajero (sin autorización)
            $t->decimal('importe_maximo_por_cajero', 14, 2)->default(99999999.99);

            // Auditoria
            $t->foreignId('creada_por')->constrained('users')->restrictOnDelete();
            $t->foreignId('actualizada_por')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();

            $t->unique(['caja_id', 'moneda_id']);
            $t->index(['caja_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tes_limites_caja');
    }
};
