<?php

declare(strict_types=1);

namespace App\Filament\Pages\Restaurante;

use App\Interactors\Restaurante\Cocina\RecibirDespachoCocina;
use App\Repository\Models\Restaurante\DespachoCocina;
use App\Repository\Queries\Restaurante\Cocina\ObtenerRecepcionesCocina;
use BackedEnum;
use DomainException;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

final class RecepcionesCocina extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-inbox-arrow-down';

    protected static string|UnitEnum|null $navigationGroup = 'Restaurante & Cocina';

    protected static ?string $navigationLabel = 'Recibir abastecimiento';

    protected static ?string $title = 'Recepción de cocina';

    protected string $view = 'filament.pages.restaurante.recepciones-cocina';

    public static function canAccess(): bool
    {
        return auth()->user()?->can('Page:CocinaPedidos') || auth()->user()?->can('Inventario:ResolverAbastecimientoCocina');
    }

    public function table(Table $table): Table
    {
        return $table->query(app(ObtenerRecepcionesCocina::class)->listar())->columns([
            TextColumn::make('solicitud.codigo')->label('Solicitud'),
            TextColumn::make('stock.variante.producto.nombre')->label('Producto'),
            TextColumn::make('stock.variante.unidadMedida.nombre')->label('Unidad'),
            TextColumn::make('stock.lote.codigo_lote')->label('Lote')->placeholder('Sin lote'),
            TextColumn::make('stock.lote.fecha_vencimiento')->label('Vence')->date(),
            TextColumn::make('destino.nombre')->label('Recibir en'),
            TextColumn::make('cantidad_despachada')->label('Despachado'),
            TextColumn::make('cantidad_recibida')->label('Recibido'),
        ])->filters([
            Filter::make('pendientes')->label('Solo pendientes')->default()->query(fn (Builder $query): Builder => $query->whereColumn('cantidad_recibida', '<', 'cantidad_despachada')),
        ])->recordActions([
            Action::make('historial')->label('Ver recepciones')->modalSubmitAction(false)
                ->fillForm(fn (DespachoCocina $record): array => ['historial' => app(ObtenerRecepcionesCocina::class)->historial($record->id)])
                ->schema([Textarea::make('historial')->label('Quién recibió y diferencias')->rows(8)->disabled()->dehydrated(false)]),
            Action::make('recibir')->label('Confirmar recepción')->visible(fn (DespachoCocina $record): bool => (float) $record->cantidad_recibida < (float) $record->cantidad_despachada)
                ->fillForm(fn (DespachoCocina $record): array => ['pendiente' => round((float) $record->cantidad_despachada - (float) $record->cantidad_recibida, 4), 'cantidad' => null])
                ->schema([
                    Hidden::make('pendiente')->required(),
                    TextInput::make('cantidad')->label('Cantidad recibida físicamente')->numeric()->minValue(0.0001)->required(),
                    Textarea::make('observaciones')->label('Diferencias o incidencias')->helperText('Si recibe menos, explique la diferencia. El resto seguirá pendiente.')->maxLength(1000),
                ])
                ->action(function (DespachoCocina $record, array $data): void {
                    abort_unless(self::canAccess(), 403);
                    try {
                        app(RecibirDespachoCocina::class)->ejecutar($record->id, is_numeric($data['cantidad'] ?? null) ? (float) $data['cantidad'] : 0, is_numeric($data['pendiente'] ?? null) ? (float) $data['pendiente'] : -1, (int) auth()->id(), is_string($data['observaciones'] ?? null) ? $data['observaciones'] : null);
                        Notification::make()->title('Recepción registrada')->success()->send();
                    } catch (DomainException $exception) {
                        Notification::make()->title($exception->getMessage())->danger()->send();
                    }
                }),
        ]);
    }
}
