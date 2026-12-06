<?php

declare(strict_types=1);

namespace Database\Seeders\Facturacion;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

final class ReportesFinancierosPermisosSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Financiero:ReporteCuentasCobrar', 'Financiero:ReporteFacturacionVentas', 'Financiero:ReporteResumenEjecutivo'] as $nombre) {
            Permission::firstOrCreate(['name' => $nombre, 'guard_name' => 'web']);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
