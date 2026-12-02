<?php

declare(strict_types=1);

namespace App\Filament\Resources\SolicitudesPortal;

use App\BusinessLogic\Clientes\ValidarTransicionSolicitudPortal;
use App\Filament\Resources\SolicitudesPortal\Pages\ListSolicitudesPortal;
use App\Interactors\Clientes\GestionarSolicitudesPortal;
use App\Repository\Models\Clientes\SolicitudPortal;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

final class SolicitudPortalResource extends Resource
{
    protected static ?string $model = SolicitudPortal::class;

    protected static ?string $modelLabel = 'Solicitud del huésped';

    protected static ?string $pluralModelLabel = 'Solicitudes de huéspedes';

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('Update:Reserva') || auth()->user()?->can('Update:Servicio');
    }

    /** @return Builder<SolicitudPortal> */
    public static function getEloquentQuery(): Builder
    {
        $tipos = [];
        if (auth()->user()?->can('Update:Reserva')) {
            $tipos[] = 'cambio_reserva';
        }
        if (auth()->user()?->can('Update:Servicio')) {
            $tipos[] = 'servicio';
        }

        return SolicitudPortal::query()->whereIn('tipo', $tipos);
    }

    public static function table(Table $table): Table
    {
        $acciones = [];
        foreach (['aceptada' => 'Aceptar servicio', 'programada' => 'Programar', 'en_atencion' => 'Iniciar atención', 'completada' => 'Completar y cargar', 'propuesta' => 'Cotizar cambio', 'rechazada' => 'Rechazar'] as $estado => $label) {
            $acciones[] = Action::make($estado)->label($label)->requiresConfirmation()
                ->visible(fn (SolicitudPortal $record): bool => self::admite($record, $estado))
                ->schema([DateTimePicker::make('programada_para')->label('Fecha y hora de atención')->required($estado === 'programada')->visible($estado === 'programada'),
                    Textarea::make('respuesta')->label('Respuesta al huésped')->maxLength(1000)->required($estado === 'rechazada')])
                ->action(function (SolicitudPortal $record, array $data, GestionarSolicitudesPortal $gestionar) use ($estado): void {
                    $user = auth()->user();
                    abort_if($user === null, 403);
                    try {
                        $gestionar->transicionar($record->id, $estado, $user, false, $data);
                    } catch (\DomainException $e) {
                        Notification::make()->danger()->title($e->getMessage())->send();

                        return;
                    }
                    Notification::make()->success()->title('Solicitud actualizada')->send();
                });
        }

        return $table->columns([TextColumn::make('reserva.codigo_reserva')->searchable(), TextColumn::make('tipo')->badge(),
            TextColumn::make('estado')->badge(), TextColumn::make('datos.nombre')->label('Servicio'),
            TextColumn::make('datos.cantidad')->label('Cantidad'), TextColumn::make('datos.total')->label('Subtotal servicio'),
            TextColumn::make('reserva.moneda.codigo')->label('Moneda'),
            TextColumn::make('datos.propuesta.total')->label('Total propuesto'),
            TextColumn::make('datos.solicitado.fecha_check_in')->label('Nueva entrada'), TextColumn::make('datos.solicitado.fecha_check_out')->label('Nueva salida'),
            TextColumn::make('datos.habitacion_nombre')->label('Habitación solicitada'),
            TextColumn::make('datos.notas')->label('Instrucciones')->wrap(),
            TextColumn::make('datos.solicitado.notas')->label('Motivo del cambio')->wrap(),
            TextColumn::make('datos.solicitado.adultos')->label('Adultos'),
            TextColumn::make('datos.solicitado.ninos')->label('Niños'), TextColumn::make('respuesta')->wrap(),
            TextColumn::make('programada_para')->dateTime(), TextColumn::make('created_at')->dateTime()])
            ->filters([SelectFilter::make('estado')->options(['pendiente' => 'Pendiente', 'aceptada' => 'Aceptada', 'programada' => 'Programada', 'en_atencion' => 'En atención', 'propuesta' => 'Propuesta enviada', 'completada' => 'Completada', 'rechazada' => 'Rechazada', 'cancelada' => 'Cancelada'])])
            ->recordActions($acciones)->defaultSort('created_at', 'desc')->poll('15s');
    }

    private static function admite(SolicitudPortal $record, string $estado): bool
    {
        try {
            app(ValidarTransicionSolicitudPortal::class)->ejecutar($record->tipo, $record->estado, $estado, false);

            return true;
        } catch (\DomainException) {
            return false;
        }
    }

    public static function getPages(): array
    {
        return ['index' => ListSolicitudesPortal::route('/')];
    }
}
