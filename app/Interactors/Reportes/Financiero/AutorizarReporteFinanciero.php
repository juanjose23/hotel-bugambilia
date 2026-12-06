<?php

declare(strict_types=1);

namespace App\Interactors\Reportes\Financiero;

use App\Repository\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Gate;

final readonly class AutorizarReporteFinanciero
{
    public function esFinanciero(string $codigo): bool
    {
        return str_starts_with($codigo, 'HTB-FIN-')
            || in_array($codigo, ['cuentas_cobrar', 'facturacion_ventas', 'resumen_ejecutivo'], true);
    }

    public function puede(string $codigo, ?User $usuario = null): bool
    {
        if (in_array($codigo, ['HTB-FIN-002', 'facturacion_ventas'], true)) {
            return false;
        }

        $permiso = match ($codigo) {
            'HTB-FIN-001', 'cuentas_cobrar' => 'Financiero:ReporteCuentasCobrar',
            'HTB-FIN-003', 'resumen_ejecutivo' => 'Financiero:ReporteResumenEjecutivo',
            default => null,
        };
        if ($permiso === null) {
            return false;
        }

        return Gate::forUser($usuario ?? auth()->user())->any([$permiso, 'Page:ReportesEjecutivos']);
    }

    public function ejecutar(string $codigo, ?User $usuario = null): void
    {
        if (! $this->puede($codigo, $usuario)) {
            throw new AuthorizationException('No tienes permiso para generar este reporte financiero.');
        }
    }
}
