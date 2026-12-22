<?php

declare(strict_types=1);

namespace App\Filament\Pages\Tesoreria;

use App\Actions\Tesoreria\GenerarReporteCierreCajaAction;
use App\Filament\Clusters\Tesoreria\TesoreriaCluster;
use App\Interactors\Tesoreria\GenerarArqueoCaja;
use App\Repository\Models\Monedas\Moneda;
use App\Repository\Models\Tesoreria\ArqueoCaja;
use App\Repository\Models\Tesoreria\SesionCaja;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use UnitEnum;

final class ReporteCierreCaja extends Page implements HasTable
{
    use AccionesCaja, DatosTesoreria, InteractsWithTable;

    protected static ?string $cluster = TesoreriaCluster::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-arrow-down';

    protected static string|UnitEnum|null $navigationGroup = 'Conciliaciones';

    protected static ?string $navigationLabel = 'Reporte de cierre';

    protected static ?string $title = 'Reporte de cierre de caja';

    protected static ?string $slug = 'tesoreria/reporte-cierre';

    protected static ?int $navigationSort = 70;

    protected string $view = 'filament.pages.tesoreria.reporte-cierre';

    public static function canAccess(): bool
    {
        return (auth()->user()?->can('Auditar:Caja') ?? false)
            || (auth()->user()?->can('Operar:Caja') ?? false);
    }

    public function table(Table $table): Table
    {
        return $table->query(ArqueoCaja::query()->with(['sesion', 'sesion.caja', 'moneda', 'usuario', 'aprobadoPor']))->columns([
            TextColumn::make('codigo')->label('Código arqueo')->searchable()->limit(20),
            TextColumn::make('sesion.caja.codigo')->label('Caja')->searchable(),
            TextColumn::make('sesion.usuario.name')->label('Cajero')->searchable(),
            TextColumn::make('moneda.codigo')->label('Moneda'),
            TextColumn::make('efectivo_esperado')->label('Esperado')->money(),
            TextColumn::make('efectivo_contado')->label('Contado')->money(),
            TextColumn::make('diferencia')->label('Diferencia')->money()->color(fn (float $state): string => match (true) {
                $state > 0 => 'success',
                $state < 0 => 'danger',
                default => 'gray',
            }),
            TextColumn::make('estado')->label('Estado')->badge()->formatStateUsing(fn (string $state): string => match ($state) {
                'pendiente_revision' => 'Pendiente revisión',
                'cerrado' => 'Cerrado',
                default => $state,
            }),
            TextColumn::make('usuario.name')->label('Generado por'),
            TextColumn::make('aprobadoPor.name')->label('Aprobado por')->placeholder('—'),
        ])->recordActions([
            Action::make('descargar')->label('Descargar PDF')->visible(fn (ArqueoCaja $record): bool => $record->estado === 'cerrado')
                ->icon('heroicon-o-arrow-down-tray')->color('success')
                ->action(function (ArqueoCaja $record): void {
                    $pdf = app(GenerarReporteCierreCajaAction::class)->ejecutar($record);
                    $nombre = 'cierre-caja-'.$record->codigo.'.pdf';
                    Storage::disk('private')->put('reportes/cierre-caja/'.$nombre, $pdf->output());
                    $url = Storage::disk('private')->url('reportes/cierre-caja/'.$nombre);
                    Notification::make()
                        ->title('Reporte generado')
                        ->body('Descarga el reporte de cierre de caja.')
                        ->success()
                        ->send();
                    redirect($url);
                }),
        ])->headerActions([
            Action::make('generar')->label('Generar arqueo de sesión')->modalWidth('3xl')->visible(fn (): bool => $this->permitido('Cerrar:Caja'))->schema([
                Hidden::make('clave')->default(fn (): string => Str::uuid()->toString())->required(),
                Select::make('sesion_id')->label('Sesión cerrada')->options(fn (): array => SesionCaja::query()->whereIn('estado', ['cerrada', 'pendiente_revision'])->pluck('codigo', 'id')->all())->required(),
                Select::make('moneda_id')->label('Moneda')->options(fn (): array => Moneda::query()->pluck('codigo', 'id')->all())->required(),
                TextInput::make('efectivo_contado')->label('Efectivo contado')->numeric()->minValue(0)->step(.01)->required(),
            ])->action(function (array $data): void {
                /** @var array{sesion_id:int,moneda_id:int,efectivo_contado:float,clave:string} $data */
                $arqueo = app(GenerarArqueoCaja::class)->generar(
                    $this->actorId(),
                    $data['sesion_id'],
                    $data['moneda_id'],
                    $data['efectivo_contado'],
                    $data['clave'],
                );
                Notification::make()->title('Arqueo generado')->success()->send();
            }),
        ]);
    }
}
