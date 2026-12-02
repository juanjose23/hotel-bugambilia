<?php

namespace App\Filament\Resources\Catalogos\Moneda\Pages;

use App\Filament\Resources\Catalogos\Moneda\MonedaResource;
use App\Repository\Models\Monedas\Moneda;
use App\Repository\Persistencia\Monedas\TasaCambioPersistencia;
use App\Repository\Queries\Monedas\ObtenerMonedasQuery;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\UniqueConstraintViolationException;

class EditMoneda extends EditRecord
{
    protected static string $resource = MonedaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('registrarTasa')
                ->label('Registrar tasa de cambio')
                ->authorize(fn (): bool => auth()->user()?->can('update', $this->getRecord()) ?? false)
                ->schema([
                    Select::make('moneda_destino_id')
                        ->label('Moneda destino')
                        ->options(fn (): array => app(ObtenerMonedasQuery::class)->ejecutar()
                            ->where('id', '!=', $this->getRecord()->getKey())->pluck('codigo', 'id')->all())
                        ->required()
                        ->exists('monedas', 'id')
                        ->notIn(fn (): array => [$this->getRecord()->getKey()]),
                    DatePicker::make('fecha')
                        ->label('Vigente desde')
                        ->default(fn (): string => today()->toDateString())
                        ->minDate(fn (): string => today()->toDateString())
                        ->required(),
                    TextInput::make('tasa')
                        ->label('Unidades de moneda destino por unidad de origen')
                        ->numeric()
                        ->minValue(0.0001)
                        ->maxValue(999999.9999)
                        ->rules(['decimal:0,4'])
                        ->required(),
                ])
                ->action(function (array $data, Action $action, TasaCambioPersistencia $tasas): void {
                    $moneda = $this->getRecord();
                    abort_unless($moneda instanceof Moneda, 404);

                    try {
                        $tasas->registrar($moneda->id, (int) $data['moneda_destino_id'], (string) $data['fecha'], (string) $data['tasa']);
                    } catch (UniqueConstraintViolationException) {
                        Notification::make()->danger()->title('Ya existe una tasa para esas monedas y esa fecha.')->send();
                        $action->halt();
                    }
                })
                ->successNotificationTitle('Tasa de cambio registrada'),
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
