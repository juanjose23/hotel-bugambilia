<?php

declare(strict_types=1);

namespace App\Filament\Resources\Cuentas\VentaResource\Pages;

use App\Enums\Cuentas\EstadoVenta;
use App\Filament\Resources\Cuentas\VentaResource\VentaResource;
use App\Filament\Resources\Cuentas\VentaResource\Widgets\VentaStatsOverview;
use App\Repository\Models\Cuentas\Venta;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

final class ListVentas extends ListRecords
{
    protected static string $resource = VentaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nueva Venta Directa')
                ->icon(Heroicon::Plus),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            VentaStatsOverview::class,
        ];
    }

    public function getTabs(): array
    {
        return [
            'todas' => Tab::make('Todas')
                ->badge(Venta::query()->count()),

            'emitidas' => Tab::make('Emitidas')
                ->badge(Venta::query()->where('estado', EstadoVenta::Emitida)->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('estado', EstadoVenta::Emitida)),

            'anuladas' => Tab::make('Anuladas')
                ->badge(Venta::query()->where('estado', EstadoVenta::Anulada)->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('estado', EstadoVenta::Anulada)),
        ];
    }
}
