<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservas', function (Blueprint $table): void {
            $table->decimal('porcentaje_anticipo', 5, 2)
                ->nullable()
                ->after('tipo_pago')
                ->comment('Porcentaje de anticipo aplicado (póliza o beneficio del cliente)');
        });
    }

    public function down(): void
    {
        Schema::table('reservas', function (Blueprint $table): void {
            $table->dropColumn('porcentaje_anticipo');
        });
    }
};
