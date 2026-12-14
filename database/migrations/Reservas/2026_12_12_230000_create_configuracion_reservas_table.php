<?php

declare(strict_types=1);

use App\Enums\Reservas\TipoPagoReserva;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuracion_reservas', function (Blueprint $table): void {
            $table->unsignedTinyInteger('id')->primary();
            $table->decimal('anticipo_porcentaje', 5, 2);
        });

        DB::table('configuracion_reservas')->insert([
            'id' => 1,
            'anticipo_porcentaje' => TipoPagoReserva::porcentajeAnticipoBase(),
        ]);

        Schema::table('reservas', function (Blueprint $table): void {
            $table->json('beneficio_anticipo_aplicado')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('reservas', function (Blueprint $table): void {
            $table->dropColumn('beneficio_anticipo_aplicado');
        });

        Schema::dropIfExists('configuracion_reservas');
    }
};
