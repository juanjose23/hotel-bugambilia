<?php

declare(strict_types=1);

namespace App\Filament\Resources\Cuentas\VentaResource\Pages;

use App\Enums\Cuentas\EstadoVenta;
use App\Filament\Resources\Cuentas\VentaResource\VentaResource;
use App\Interactors\Ventas\AnularVenta;
use App\Repository\Models\Cuentas\Venta;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

final class ViewVenta extends ViewRecord
{
    protected static string $resource = VentaResource::class;

    protected function getHeaderActions(): array
    {
        /** @var Venta $venta */
        $venta = $this->getRecord();
        $venta->loadMissing(['detalles', 'cliente.persona', 'moneda']);

        return [
            // Ver Factura si ya existe emitida
            // Anular Venta
            Action::make('anular_venta')
                ->label('Anular Venta')
                ->icon(Heroicon::XCircle)
                ->color('danger')
                ->visible(fn (): bool => $venta->estado === EstadoVenta::Emitida)
                ->requiresConfirmation()
                ->modalHeading('¿Anular esta venta?')
                ->modalDescription('La anulación quedará registrada en el historial de ventas.')
                ->schema([
                    Textarea::make('motivo')
                        ->label('Motivo de la anulación')
                        ->required()
                        ->rows(3),
                ])
                ->action(function (array $data): void {
                    /** @var Venta $venta */
                    $venta = $this->getRecord();
                    $usuarioId = auth()->id();

                    try {
                        app(AnularVenta::class)->ejecutar(
                            venta: $venta,
                            motivo: (string) $data['motivo'],
                            usuarioId: is_int($usuarioId) ? $usuarioId : null,
                        );

                        Notification::make()
                            ->title('Venta Anulada')
                            ->body("La venta {$venta->numero_venta} ha sido marcada como anulada.")
                            ->warning()
                            ->send();

                        $this->refreshFormData(['estado', 'anulada_en']);
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('Error al anular venta')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}
