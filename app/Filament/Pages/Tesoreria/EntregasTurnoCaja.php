<?php

declare(strict_types=1);

namespace App\Filament\Pages\Tesoreria;

use App\Enums\Tesoreria\EstadoEntregaTurno;
use App\Filament\Clusters\Cajas\CajasCluster;
use App\Interactors\Tesoreria\EntregarTurnoCaja;
use App\Repository\Models\Tesoreria\EntregaTurnoCaja;
use App\Repository\Models\User;
use BackedEnum;
use DomainException;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use UnitEnum;

final class EntregasTurnoCaja extends Page implements HasTable
{
    use AccionesCaja, DatosTesoreria, InteractsWithTable;

    protected static ?string $cluster = CajasCluster::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-arrow-right';

    protected static string|UnitEnum|null $navigationGroup = 'Operaciones de caja';

    protected static ?string $navigationLabel = 'Entrega de turnos';

    protected static ?string $title = 'Entrega de turnos';

    protected static ?string $slug = 'tesoreria/entregas-turno';

    protected static ?int $navigationSort = 60;

    protected string $view = 'filament.pages.tesoreria.entregas-turno';

    public static function canAccess(): bool
    {
        return (auth()->user()?->can('Solicitar:FondoTurno') ?? false)
            || (auth()->user()?->can('Autorizar:FondoTurno') ?? false)
            || (auth()->user()?->can('Auditar:Fondos') ?? false);
    }

    public function table(Table $table): Table
    {
        $usuarioId = auth()->id();

        $query = EntregaTurnoCaja::query()->with(['sesion', 'origen', 'destino', 'recibidoPor']);
        if ($usuarioId !== null) {
            $query->where('origen_id', $usuarioId)->orWhere('destino_id', $usuarioId);
        }

        return $table->query($query)->columns([
            TextColumn::make('sesion.caja.codigo')->label('Caja')->searchable(),
            TextColumn::make('origen.name')->label('Origen')->searchable(),
            TextColumn::make('destino.name')->label('Destino')->searchable(),
            TextColumn::make('referencia')->label('Referencia')->searchable(),
            TextColumn::make('importe_total')->label('Importe total')->money(),
            TextColumn::make('estado')->label('Estado')->badge()->formatStateUsing(fn (string $state): string => match ($state) {
                '1' => 'Pendiente de recepción',
                '2' => 'Recibida',
                '3' => 'Cancelada',
                default => $state,
            }),
            TextColumn::make('solicitado_at')->label('Solicitado')->dateTime('d/m/Y H:i'),
            TextColumn::make('recibido_at')->label('Recibido')->dateTime('d/m/Y H:i')->placeholder('—'),
        ])->recordActions([
            Action::make('recibir')->label('Recibir turno')->visible(fn (EntregaTurnoCaja $record): bool => $record->estado === EstadoEntregaTurno::PENDIENTE && $record->destino_id === auth()->id() && $this->permitido('Autorizar:FondoTurno'))
                ->modalWidth('3xl')->schema([
                    $this->claveOperacion(),
                    Textarea::make('observaciones')->label('Observaciones de recepción')->maxLength(1000),
                ])->action(function (EntregaTurnoCaja $record, array $data): void {
                    app(EntregarTurnoCaja::class)->recibir($this->actorId(), $record->id, $this->texto($data, 'clave'));
                    Notification::make()->title('Turno recibido')->success()->send();
                }),
            Action::make('cancelar')->label('Cancelar')->visible(fn (EntregaTurnoCaja $record): bool => $record->estado === EstadoEntregaTurno::PENDIENTE && $record->origen_id === auth()->id() && $this->permitido('Solicitar:FondoTurno'))
                ->modalWidth('3xl')->schema([
                    $this->claveOperacion(),
                    Textarea::make('motivo')->label('Motivo de cancelación')->minLength(10)->maxLength(1000)->required(),
                ])->action(function (EntregaTurnoCaja $record, array $data): void {
                    app(EntregarTurnoCaja::class)->cancelar($this->actorId(), $record->id, $this->texto($data, 'motivo'), $this->texto($data, 'clave'));
                    Notification::make()->title('Entrega cancelada')->success()->send();
                }),
        ])->headerActions([
            Action::make('solicitar')->label('Solicitar entrega de turno')->modalWidth('3xl')->visible(fn (): bool => $this->permitido('Solicitar:FondoTurno'))->schema([
                $this->claveOperacion(),
                Select::make('destino_id')->label('Cajero destinatario')->options(fn (): array => User::query()->pluck('name', 'id')->all())->required(),
                Textarea::make('conteo')->label('Conteo por moneda (JSON)')->helperText('Ejemplo: [{"moneda_id":1,"importe":500.00},{"moneda_id":2,"importe":20.00}]')->required(),
                TextInput::make('referencia')->label('Referencia')->required(),
            ])->action(function (array $data): void {
                /** @var array{destino_id:int,conteo:string,referencia:string} $data */
                $conteo = json_decode($data['conteo'], true);
                if (! is_array($conteo)) {
                    throw new DomainException('El conteo debe ser un JSON válido.');
                }

                /** @var list<array{moneda_id:int, importe:float}> $conteoValidado */
                $conteoValidado = [];
                foreach ($conteo as $fila) {
                    if (! is_array($fila)) {
                        throw new DomainException('Cada fila del conteo debe ser un array.');
                    }
                    $monedaId = $fila['moneda_id'] ?? null;
                    $importe = $fila['importe'] ?? null;
                    if (! is_numeric($monedaId) || ! is_numeric($importe)) {
                        throw new DomainException('Cada fila debe tener moneda_id e importe numéricos.');
                    }
                    $conteoValidado[] = ['moneda_id' => (int) $monedaId, 'importe' => (float) $importe];
                }

                app(EntregarTurnoCaja::class)->solicitar($this->actorId(), $data['destino_id'], $conteoValidado, $data['referencia'], $this->texto($data, 'clave'));
                Notification::make()->title('Entrega solicitada')->success()->send();
            }),
        ]);
    }
}
