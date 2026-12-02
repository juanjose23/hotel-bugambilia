<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurante_despachos_cocina', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('solicitud_id')->constrained('solicitudes_compra')->restrictOnDelete();
            $table->foreignId('stock_transito_id')->constrained('stocks')->restrictOnDelete();
            $table->foreignId('ubicacion_origen_id')->constrained('ubicaciones')->restrictOnDelete();
            $table->foreignId('ubicacion_destino_id')->constrained('ubicaciones')->restrictOnDelete();
            $table->decimal('cantidad_despachada', 16, 4);
            $table->decimal('cantidad_recibida', 16, 4)->default(0);
            $table->foreignId('despachado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
        Schema::create('restaurante_recepciones_cocina', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('despacho_id')->constrained('restaurante_despachos_cocina')->restrictOnDelete();
            $table->decimal('cantidad', 16, 4);
            $table->decimal('pendiente', 16, 4);
            $table->foreignId('recibido_por')->constrained('users')->restrictOnDelete();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurante_recepciones_cocina');
        Schema::dropIfExists('restaurante_despachos_cocina');
    }
};
