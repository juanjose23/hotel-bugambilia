<?php

declare(strict_types=1);

namespace App\Filament\Pages\Tesoreria;

use App\Filament\Clusters\Cajas\CajasCluster;
use App\Repository\Models\Monedas\Moneda;
use App\Repository\Models\Tesoreria\Caja;
use App\Repository\Models\Tesoreria\LimiteCaja;
use App\Repository\Persistencia\Tesoreria\LimiteCajaRepositorio;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use UnitEnum;

final class LimitesCaja extends Page implements HasTable
{
    use AccionesCaja, DatosTesoreria, InteractsWithTable;

    protected static ?string $cluster = CajasCluster::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shield-check';

    protected static string|UnitEnum|null $navigationGroup = 'Control y cierres';

    protected static ?string $navigationLabel = 'Límites de caja';

    protected static ?string $title = 'Límites de caja';

    protected static ?string $slug = 'tesoreria/limites-caja';

    protected static ?int $navigationSort = 50;

    protected string $view = 'filament.pages.tesoreria.limites-caja';

    public static function canAccess(): bool
    {
        return auth()->user()?->can('Administrar:Fondos') ?? false;
    }

    public function table(Table $table): Table
    {
        return $table->query(LimiteCaja::query()->with(['caja', 'moneda']))->columns([
            TextColumn::make('caja.codigo')->label('Caja')->searchable(),
            TextColumn::make('caja.nombre')->label('Nombre caja'),
            TextColumn::make('moneda.codigo')->label('Moneda'),
            TextColumn::make('fondo_inicial_minimo')->label('Fondo min')->money(),
            TextColumn::make('fondo_inicial_maximo')->label('Fondo max')->money(),
            TextColumn::make('efectivo_maximo_permitido')->label('Efectivo max')->money(),
            TextColumn::make('importe_maximo_retiro')->label('Retiro max')->money(),
            TextColumn::make('importe_maximo_egreso')->label('Egreso max')->money(),
            TextColumn::make('importe_maximo_devolucion')->label('Devolución max')->money(),
            TextColumn::make('diferencia_maxima_arqueo')->label('Dif. arqueo max')->money(),
            TextColumn::make('importe_maximo_por_cajero')->label('Por cajero max')->money(),
        ])->recordActions([
            Action::make('editar')->label('Editar límites')->modalWidth('3xl')->schema([
                $this->claveOperacion(),
                Section::make('Límites por moneda')->schema([
                    Select::make('caja_id')->label('Caja')->options(fn (): array => Caja::query()->where('activa', true)->pluck('nombre', 'id')->all())->required(),
                    Select::make('moneda_id')->label('Moneda')->options(fn (): array => Moneda::query()->pluck('codigo', 'id')->all())->required(),
                    TextInput::make('fondo_inicial_minimo')->label('Fondo inicial mínimo')->numeric()->minValue(0)->step(.01),
                    TextInput::make('fondo_inicial_maximo')->label('Fondo inicial máximo')->numeric()->minValue(0)->step(.01),
                    TextInput::make('efectivo_maximo_permitido')->label('Efectivo máximo en caja')->numeric()->minValue(0)->step(.01),
                    TextInput::make('efectivo_minimo_operativo')->label('Efectivo mínimo operativo')->numeric()->minValue(0)->step(.01),
                    TextInput::make('importe_maximo_retiro')->label('Importe máximo por retiro')->numeric()->minValue(0)->step(.01),
                    TextInput::make('importe_maximo_egreso')->label('Importe máximo por egreso')->numeric()->minValue(0)->step(.01),
                    TextInput::make('importe_maximo_devolucion')->label('Importe máximo por devolución')->numeric()->minValue(0)->step(.01),
                    TextInput::make('diferencia_maxima_arqueo')->label('Diferencia máxima arqueo')->numeric()->minValue(0)->step(.01),
                    TextInput::make('importe_maximo_por_cajero')->label('Importe máximo por cajero')->numeric()->minValue(0)->step(.01),
                ]),
            ])->action(function (array $data): void {
                /** @var array{caja_id:int,moneda_id:int,fondo_inicial_minimo?:float,fondo_inicial_maximo?:float,efectivo_maximo_permitido?:float,efectivo_minimo_operativo?:float,importe_maximo_retiro?:float,importe_maximo_egreso?:float,importe_maximo_devolucion?:float,diferencia_maxima_arqueo?:float,importe_maximo_por_cajero?:float} $data */
                $limite = app(LimiteCajaRepositorio::class)->obtenerPorCajaYMoneda($data['caja_id'], $data['moneda_id']);
                if ($limite === null) {
                    app(LimiteCajaRepositorio::class)->crear([
                        'caja_id' => $data['caja_id'],
                        'moneda_id' => $data['moneda_id'],
                        'fondo_inicial_minimo' => $data['fondo_inicial_minimo'] ?? 0.0,
                        'fondo_inicial_maximo' => $data['fondo_inicial_maximo'] ?? 99999999.99,
                        'efectivo_maximo_permitido' => $data['efectivo_maximo_permitido'] ?? 99999999.99,
                        'efectivo_minimo_operativo' => $data['efectivo_minimo_operativo'] ?? 0.0,
                        'importe_maximo_retiro' => $data['importe_maximo_retiro'] ?? 99999999.99,
                        'importe_maximo_egreso' => $data['importe_maximo_egreso'] ?? 99999999.99,
                        'importe_maximo_devolucion' => $data['importe_maximo_devolucion'] ?? 99999999.99,
                        'diferencia_maxima_arqueo' => $data['diferencia_maxima_arqueo'] ?? 0.0,
                        'importe_maximo_por_cajero' => $data['importe_maximo_por_cajero'] ?? 99999999.99,
                        'creada_por' => $this->actorId(),
                    ]);
                    Notification::make()->title('Límites creados')->success()->send();
                } else {
                    app(LimiteCajaRepositorio::class)->actualizar($limite, [
                        'fondo_inicial_minimo' => $data['fondo_inicial_minimo'] ?? $limite->fondo_inicial_minimo,
                        'fondo_inicial_maximo' => $data['fondo_inicial_maximo'] ?? $limite->fondo_inicial_maximo,
                        'efectivo_maximo_permitido' => $data['efectivo_maximo_permitido'] ?? $limite->efectivo_maximo_permitido,
                        'efectivo_minimo_operativo' => $data['efectivo_minimo_operativo'] ?? $limite->efectivo_minimo_operativo,
                        'importe_maximo_retiro' => $data['importe_maximo_retiro'] ?? $limite->importe_maximo_retiro,
                        'importe_maximo_egreso' => $data['importe_maximo_egreso'] ?? $limite->importe_maximo_egreso,
                        'importe_maximo_devolucion' => $data['importe_maximo_devolucion'] ?? $limite->importe_maximo_devolucion,
                        'diferencia_maxima_arqueo' => $data['diferencia_maxima_arqueo'] ?? $limite->diferencia_maxima_arqueo,
                        'importe_maximo_por_cajero' => $data['importe_maximo_por_cajero'] ?? $limite->importe_maximo_por_cajero,
                        'actualizada_por' => $this->actorId(),
                    ]);
                    Notification::make()->title('Límites actualizados')->success()->send();
                }
            }),
        ])->headerActions([
            Action::make('crear')->label('Configurar límites')->modalWidth('3xl')->schema([
                $this->claveOperacion(),
                Section::make('Límites por moneda')->schema([
                    Select::make('caja_id')->label('Caja')->options(fn (): array => Caja::query()->where('activa', true)->pluck('nombre', 'id')->all())->required(),
                    Select::make('moneda_id')->label('Moneda')->options(fn (): array => Moneda::query()->pluck('codigo', 'id')->all())->required(),
                    TextInput::make('fondo_inicial_minimo')->label('Fondo inicial mínimo')->numeric()->minValue(0)->step(.01),
                    TextInput::make('fondo_inicial_maximo')->label('Fondo inicial máximo')->numeric()->minValue(0)->step(.01),
                    TextInput::make('efectivo_maximo_permitido')->label('Efectivo máximo en caja')->numeric()->minValue(0)->step(.01),
                    TextInput::make('efectivo_minimo_operativo')->label('Efectivo mínimo operativo')->numeric()->minValue(0)->step(.01),
                    TextInput::make('importe_maximo_retiro')->label('Importe máximo por retiro')->numeric()->minValue(0)->step(.01),
                    TextInput::make('importe_maximo_egreso')->label('Importe máximo por egreso')->numeric()->minValue(0)->step(.01),
                    TextInput::make('importe_maximo_devolucion')->label('Importe máximo por devolución')->numeric()->minValue(0)->step(.01),
                    TextInput::make('diferencia_maxima_arqueo')->label('Diferencia máxima arqueo')->numeric()->minValue(0)->step(.01),
                    TextInput::make('importe_maximo_por_cajero')->label('Importe máximo por cajero')->numeric()->minValue(0)->step(.01),
                ]),
            ])->action(function (array $data): void {
                /** @var array{caja_id:int,moneda_id:int,fondo_inicial_minimo?:float,fondo_inicial_maximo?:float,efectivo_maximo_permitido?:float,efectivo_minimo_operativo?:float,importe_maximo_retiro?:float,importe_maximo_egreso?:float,importe_maximo_devolucion?:float,diferencia_maxima_arqueo?:float,importe_maximo_por_cajero?:float} $data */
                $limite = app(LimiteCajaRepositorio::class)->obtenerPorCajaYMoneda($data['caja_id'], $data['moneda_id']);
                if ($limite === null) {
                    app(LimiteCajaRepositorio::class)->crear([
                        'caja_id' => $data['caja_id'],
                        'moneda_id' => $data['moneda_id'],
                        'fondo_inicial_minimo' => $data['fondo_inicial_minimo'] ?? 0.0,
                        'fondo_inicial_maximo' => $data['fondo_inicial_maximo'] ?? 99999999.99,
                        'efectivo_maximo_permitido' => $data['efectivo_maximo_permitido'] ?? 99999999.99,
                        'efectivo_minimo_operativo' => $data['efectivo_minimo_operativo'] ?? 0.0,
                        'importe_maximo_retiro' => $data['importe_maximo_retiro'] ?? 99999999.99,
                        'importe_maximo_egreso' => $data['importe_maximo_egreso'] ?? 99999999.99,
                        'importe_maximo_devolucion' => $data['importe_maximo_devolucion'] ?? 99999999.99,
                        'diferencia_maxima_arqueo' => $data['diferencia_maxima_arqueo'] ?? 0.0,
                        'importe_maximo_por_cajero' => $data['importe_maximo_por_cajero'] ?? 99999999.99,
                        'creada_por' => $this->actorId(),
                    ]);
                    Notification::make()->title('Límites creados')->success()->send();
                } else {
                    app(LimiteCajaRepositorio::class)->actualizar($limite, [
                        'fondo_inicial_minimo' => $data['fondo_inicial_minimo'] ?? $limite->fondo_inicial_minimo,
                        'fondo_inicial_maximo' => $data['fondo_inicial_maximo'] ?? $limite->fondo_inicial_maximo,
                        'efectivo_maximo_permitido' => $data['efectivo_maximo_permitido'] ?? $limite->efectivo_maximo_permitido,
                        'efectivo_minimo_operativo' => $data['efectivo_minimo_operativo'] ?? $limite->efectivo_minimo_operativo,
                        'importe_maximo_retiro' => $data['importe_maximo_retiro'] ?? $limite->importe_maximo_retiro,
                        'importe_maximo_egreso' => $data['importe_maximo_egreso'] ?? $limite->importe_maximo_egreso,
                        'importe_maximo_devolucion' => $data['importe_maximo_devolucion'] ?? $limite->importe_maximo_devolucion,
                        'diferencia_maxima_arqueo' => $data['diferencia_maxima_arqueo'] ?? $limite->diferencia_maxima_arqueo,
                        'importe_maximo_por_cajero' => $data['importe_maximo_por_cajero'] ?? $limite->importe_maximo_por_cajero,
                        'actualizada_por' => $this->actorId(),
                    ]);
                    Notification::make()->title('Límites actualizados')->success()->send();
                }
            }),
        ]);
    }
}
