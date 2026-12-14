<?php

declare(strict_types=1);

namespace App\Filament\Pages\Reservas;

use App\Enums\Reservas\TipoPagoReserva;
use App\Filament\Clusters\Configuracion\ConfiguracionCluster;
use App\Repository\Models\User;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

final class ConfiguracionAnticipos extends Page
{
    protected static ?string $cluster = ConfiguracionCluster::class;

    protected static ?string $title = 'Anticipo de reservas';

    protected string $view = 'filament.pages.reservas.configuracion-anticipos';

    public float $porcentaje = 0.0;

    public static function canAccess(): bool
    {
        $usuario = auth()->user();

        return $usuario instanceof User && $usuario->esAdmin();
    }

    public function mount(): void
    {
        $this->porcentaje = TipoPagoReserva::porcentajeAnticipoBase();
    }

    public function guardar(): void
    {
        abort_unless(self::canAccess(), 403);

        $datos = $this->validate(['porcentaje' => ['required', 'numeric', 'gt:0', 'max:100', 'decimal:0,2']]);

        DB::table('configuracion_reservas')->upsert([
            ['id' => 1, 'anticipo_porcentaje' => $datos['porcentaje']],
        ], ['id'], ['anticipo_porcentaje']);

        Notification::make()->title('Anticipo base actualizado')->success()->send();
    }
}
