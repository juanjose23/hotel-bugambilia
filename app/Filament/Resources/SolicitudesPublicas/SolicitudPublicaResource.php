<?php

declare(strict_types=1);

namespace App\Filament\Resources\SolicitudesPublicas;

use App\Filament\Resources\SolicitudesPublicas\Pages\ListSolicitudesPublicas;
use App\Repository\Models\Shared\SolicitudPublica;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

final class SolicitudPublicaResource extends Resource
{
    protected static ?string $model = SolicitudPublica::class;

    protected static ?string $modelLabel = 'Solicitud pública';

    protected static ?string $pluralModelLabel = 'Solicitudes públicas';

    public static function canViewAny(): bool
    {
        $usuario = auth()->user();

        return $usuario !== null && ($usuario->can('ViewAny:Reserva') || $usuario->can('ViewAny:Servicio'));
    }

    /** @return Builder<SolicitudPublica> */
    public static function getEloquentQuery(): Builder
    {
        $usuario = auth()->user();
        $tipos = [];
        if ($usuario?->can('ViewAny:Reserva')) {
            $tipos[] = 'contacto';
        }
        if ($usuario?->can('ViewAny:Servicio')) {
            $tipos[] = 'cotizacion';
        }

        return SolicitudPublica::query()->whereIn('tipo', $tipos);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('folio')->searchable()->copyable(),
            TextColumn::make('tipo')->badge(),
            TextColumn::make('asunto')->searchable(),
            TextColumn::make('nombre')->searchable(),
            TextColumn::make('email')->searchable(),
            TextColumn::make('telefono'),
            TextColumn::make('mensaje')->wrap(),
            TextColumn::make('fecha_solicitada')->date(),
            TextColumn::make('hora_preferida')->label('Hora preferida')->time('H:i'),
            TextColumn::make('personas'),
            TextColumn::make('created_at')->label('Recibida')->dateTime(),
        ])->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListSolicitudesPublicas::route('/')];
    }
}
