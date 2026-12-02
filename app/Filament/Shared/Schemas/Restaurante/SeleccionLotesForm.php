<?php

declare(strict_types=1);

namespace App\Filament\Shared\Schemas\Restaurante;

use Closure;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

final class SeleccionLotesForm
{
    /** @param array<int, string>|Closure $opciones
     * @return array{Repeater, Textarea} */
    public static function schema(array|Closure $opciones): array
    {
        return [
            Repeater::make('lotes_elegidos')->label('Lotes retirados')->minItems(1)->reorderable(false)->schema([
                Select::make('stock_id')->label('Producto y lote')->options($opciones)->searchable()->required()->distinct(),
                TextInput::make('cantidad')->label('Cantidad retirada')->numeric()->minValue(0.0001)->required(),
            ])->columns(2),
            Textarea::make('motivo_lotes')->label('Motivo de la selección manual')->required()->maxLength(500),
        ];
    }
}
