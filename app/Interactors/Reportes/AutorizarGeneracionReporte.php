<?php

declare(strict_types=1);

namespace App\Interactors\Reportes;

use App\Interactors\Reportes\Financiero\AutorizarReporteFinanciero;
use App\Repository\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Gate;

final readonly class AutorizarGeneracionReporte
{
    public function __construct(private AutorizarReporteFinanciero $financiero) {}

    public function ejecutar(string $codigo, User $usuario): void
    {
        if ($this->financiero->esFinanciero($codigo)) {
            $this->financiero->ejecutar($codigo, $usuario);
        }
        if ($codigo === 'HTB-SER-001') {
            Gate::forUser($usuario)->authorize('Servicios:ReporteHistoricoPrecios');
        }
        if (str_starts_with($codigo, 'HTB-LIM-')) {
            $rol = config('filament-shield.super_admin.name', 'super_admin');
            if (! $usuario->is_admin && ! $usuario->hasRole(is_string($rol) ? $rol : 'super_admin')
                && ! $usuario->can('Limpieza:ReporteOperacionHotelera') && ! $usuario->can('page_ReportesLimpieza') && ! $usuario->can('Page:ReportesLimpieza')) {
                throw new AuthorizationException('No tienes permiso para generar este reporte de limpieza.');
            }
        }
    }
}
