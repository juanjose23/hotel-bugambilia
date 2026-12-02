<?php

declare(strict_types=1);

namespace App\Filament\Pages\Restaurante;

use App\BusinessLogic\Restaurante\Cocina\SeleccionLotes;
use App\BusinessLogic\Restaurante\Mesas\VerificarRestauranteActivo;
use App\Filament\Resources\Compras\Solicitudes\SolicitudResource;
use App\Filament\Resources\Restaurante\ProcesoCocinaResource\ProcesoCocinaResource;
use App\Filament\Shared\Actions\Restaurante\MermaGlobalDiariaAction;
use App\Filament\Shared\Actions\Restaurante\SolicitudAbastecimientoCocinaAction;
use App\Filament\Shared\Schemas\Restaurante\SeleccionLotesForm;
use App\Interactors\Restaurante\Cocina\AnularItemPedido;
use App\Interactors\Restaurante\Cocina\AutorizarSustitucionIngrediente;
use App\Interactors\Restaurante\Cocina\ConfirmarRetiroComanda;
use App\Interactors\Restaurante\Cocina\MarcarItemPedidoListo;
use App\Interactors\Restaurante\Cocina\MarcarItemServido;
use App\Interactors\Restaurante\Cocina\SustituirIngredienteEnPreparacion;
use App\Interactors\Restaurante\Pedidos\EnviarPedidoACocina;
use App\Repository\Models\Restaurante\Pedido;
use App\Repository\Models\Restaurante\PedidoItem;
use App\Repository\Models\User;
use App\Repository\Queries\Restaurante\Cocina\AnalizarFaltantesPedidoCocina;
use App\Repository\Queries\Restaurante\Cocina\ObtenerOpcionesSustitutosQuery;
use App\Repository\Queries\Restaurante\Pedidos\ObtenerItemPedidoQuery;
use App\Repository\Queries\Restaurante\Pedidos\ObtenerPedidosCocinaQuery;
use BackedEnum;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\CarbonInterface;
use DomainException;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Collection;
use UnitEnum;

/**
 * @property Schema $sustitucionForm
 */
final class CocinaPedidos extends Page implements HasForms
{
    use HasPageShield, InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-fire';

    protected static string|UnitEnum|null $navigationGroup = 'Restaurante & Cocina';

    protected static ?string $navigationLabel = 'Comandas';

    protected static ?string $title = 'Comandas en preparación';

    protected static ?string $slug = 'restaurante/cocina';

    protected static ?int $navigationSort = 3;

    protected string $view = 'filament.resources.restaurante.cocina-pedidos';

    /** @var Collection<int, Pedido> */
    public Collection $pedidos;

    public ?string $areaSeleccionada = null;

    public int $ultimoTotalPedidos = 0;

    public ?int $pedidoConFaltantesId = null;

    /** @var list<array<string, mixed>> */
    public array $faltantesPreparacion = [];

    /** @var array<int, int|string|null> */
    public array $sustitutosSeleccionados = [];

    /** @var array<string, mixed>|null */
    public ?array $sustitucionData = [];

    private bool $pedidosCargados = false;

    public bool $cocinaInicializada = false;

    /** @var list<int> */
    public array $pedidosPrevios = [];

    private ObtenerPedidosCocinaQuery $pedidosQuery;

    private ObtenerOpcionesSustitutosQuery $sustitutosQuery;

    private MarcarItemPedidoListo $marcarItemListo;

    private MarcarItemServido $marcarItemServido;

    private AnularItemPedido $anularItemPedido;

    private EnviarPedidoACocina $enviarACocina;

    private AnalizarFaltantesPedidoCocina $analizarFaltantes;

    private AutorizarSustitucionIngrediente $autorizarSustitucion;

    public function boot(
        ObtenerPedidosCocinaQuery $pedidosQuery,
        ObtenerOpcionesSustitutosQuery $sustitutosQuery,
        MarcarItemPedidoListo $marcarItemListo,
        MarcarItemServido $marcarItemServido,
        AnularItemPedido $anularItemPedido,
        EnviarPedidoACocina $enviarACocina,
        AnalizarFaltantesPedidoCocina $analizarFaltantes,
        AutorizarSustitucionIngrediente $autorizarSustitucion,
    ): void {
        $this->pedidosQuery = $pedidosQuery;
        $this->sustitutosQuery = $sustitutosQuery;
        $this->marcarItemListo = $marcarItemListo;
        $this->marcarItemServido = $marcarItemServido;
        $this->anularItemPedido = $anularItemPedido;
        $this->enviarACocina = $enviarACocina;
        $this->analizarFaltantes = $analizarFaltantes;
        $this->autorizarSustitucion = $autorizarSustitucion;
    }

    public function mount(): void
    {
        $this->areaSeleccionada = $this->normalizarAreaCocina(request()->query('area'));
        $this->cargarPedidos();
        $this->sustitucionForm->fill();
    }

    protected function getViewData(): array
    {
        if (! $this->pedidosCargados) {
            $this->cargarPedidos();
        }

        return [
            'pedidos' => $this->pedidos,
        ];
    }

    public function cargarPedidos(): void
    {
        $this->areaSeleccionada = $this->normalizarAreaCocina($this->areaSeleccionada);
        $this->pedidos = $this->pedidosQuery->ejecutar($this->areaSeleccionada);

        $ids = array_values($this->pedidos->map(fn (Pedido $pedido): int => $pedido->id)->all());
        if ($this->cocinaInicializada && array_diff($ids, $this->pedidosPrevios) !== []) {
            $this->dispatch('nuevo-pedido-audio');
        }
        $this->pedidosPrevios = $ids;
        $this->cocinaInicializada = true;
        $this->ultimoTotalPedidos = count($ids);
        $this->pedidosCargados = true;
    }

    public function updatedAreaSeleccionada(): void
    {
        $this->cocinaInicializada = false;
        $this->cargarPedidos();
    }

    public function sustituirRetiroAction(): Action
    {
        return Action::make('sustituirRetiro')->label('Sustituir ingrediente')
            ->modalDescription('Confirma con el cliente el cambio de ingrediente. Después revisa los lotes del sustituto y confirma el retiro.')
            ->schema(function (array $arguments): array {
                return [
                    Select::make('original')->label('Ingrediente de la receta')->options(function () use ($arguments): array {
                        $id = is_numeric($arguments['item'] ?? null) ? (int) $arguments['item'] : 0;
                        $item = app(ObtenerItemPedidoQuery::class)->bloquear($id);

                        return $item !== null ? app(SustituirIngredienteEnPreparacion::class)->opciones($item) : [];
                    })->live()->required(),
                    Select::make('sustituta')->label('Presentación sustituta')->searchable()->getSearchResultsUsing(fn (string $search, Get $get): array => $this->sustitutosQuery->buscar(is_numeric($get('original')) ? (int) $get('original') : 0, $search))->getOptionLabelUsing(fn (mixed $value, Get $get): ?string => is_numeric($value) && is_numeric($get('original')) ? $this->sustitutosQuery->etiqueta((int) $value, (int) $get('original')) : null)->required(),
                    TextInput::make('cantidad')->label('Cantidad del sustituto en su unidad')->numeric()->minValue(0.0001)->required(),
                    Textarea::make('motivo')->label('Motivo y autorización del cliente')->required()->maxLength(500),
                ];
            })
            ->action(function (array $data, array $arguments): void {
                abort_unless(self::canAccess(), 403);
                try {
                    app(SustituirIngredienteEnPreparacion::class)->ejecutar(
                        is_numeric($arguments['item'] ?? null) ? (int) $arguments['item'] : 0,
                        is_numeric($data['original'] ?? null) ? (int) $data['original'] : 0,
                        is_numeric($data['sustituta'] ?? null) ? (int) $data['sustituta'] : 0,
                        is_numeric($data['cantidad'] ?? null) ? (float) $data['cantidad'] : 0,
                        (int) auth()->id(), is_string($data['motivo'] ?? null) ? $data['motivo'] : '',
                    );
                    Notification::make()->title('Sustitución registrada. Revisa y confirma los lotes.')->success()->send();
                } catch (DomainException $exception) {
                    Notification::make()->title($exception->getMessage())->danger()->send();
                }
                $this->cargarPedidos();
            });
    }

    public function seleccionarLotesAction(): Action
    {
        return Action::make('seleccionarLotes')->label('Elegir otros lotes')
            ->fillForm(function (array $arguments): array {
                $id = is_numeric($arguments['item'] ?? null) ? (int) $arguments['item'] : 0;
                $item = app(ObtenerItemPedidoQuery::class)->bloquear($id);
                $plan = $item !== null ? app(ConfirmarRetiroComanda::class)->plan($item) : null;

                return ['lotes_elegidos' => $plan['lotes'] ?? []];
            })
            ->schema(fn (array $arguments): array => SeleccionLotesForm::schema($this->opcionesLotesComanda($arguments)))
            ->action(function (array $data, array $arguments): void {
                abort_unless(self::canAccess(), 403);
                $id = is_numeric($arguments['item'] ?? null) ? (int) $arguments['item'] : 0;
                try {
                    app(ConfirmarRetiroComanda::class)->ejecutar($id, '', auth()->id() !== null ? (int) auth()->id() : null, SeleccionLotes::cantidades($data['lotes_elegidos'] ?? null), is_string($data['motivo_lotes'] ?? null) ? $data['motivo_lotes'] : null);
                    Notification::make()->title('Retiro registrado')->success()->send();
                } catch (DomainException $exception) {
                    Notification::make()->title($exception->getMessage())->danger()->send();
                }
                $this->cargarPedidos();
            });
    }

    /** @param array<string, mixed> $arguments
     * @return array<int, string> */
    private function opcionesLotesComanda(array $arguments): array
    {
        $id = is_numeric($arguments['item'] ?? null) ? (int) $arguments['item'] : 0;
        $item = app(ObtenerItemPedidoQuery::class)->bloquear($id);

        return $item !== null ? (app(ConfirmarRetiroComanda::class)->plan($item)['opciones'] ?? []) : [];
    }

    public function confirmarRetiroComanda(int $itemId, string $confirmacion): void
    {
        abort_unless(self::canAccess(), 403);

        try {
            app(ConfirmarRetiroComanda::class)->ejecutar($itemId, $confirmacion, auth()->id() !== null ? (int) auth()->id() : null);
        } catch (DomainException $exception) {
            Notification::make()->title('No se pudo confirmar el retiro')->body($exception->getMessage())->danger()->send();
            $this->cargarPedidos();

            return;
        }

        Notification::make()->title('Lotes retirados y registrados')->success()->send();
        $this->cargarPedidos();
    }

    public function marcarItemListo(int $itemId): void
    {
        try {
            $item = $this->marcarItemListo->ejecutar($itemId);
        } catch (DomainException $exception) {
            Notification::make()->title('No se pudo completar el plato')->body($exception->getMessage())->danger()->send();

            return;
        }

        if ($item !== null) {
            Notification::make()->title("Platillo listo: {$item->plato?->nombre}")->success()->send();
        }

        $this->cargarPedidos();
    }

    public function marcarItemServido(int $itemId): void
    {
        try {
            $item = $this->marcarItemServido->ejecutar($itemId);
        } catch (DomainException $exception) {
            Notification::make()->title('No se pudo marcar como servido')->body($exception->getMessage())->danger()->send();

            return;
        }

        if ($item !== null) {
            Notification::make()->title("Platillo servido: {$item->plato?->nombre}")->success()->send();
        }

        $this->cargarPedidos();
    }

    public function anularItemPedido(int $itemId): void
    {
        try {
            $item = $this->anularItemPedido->ejecutar($itemId);
        } catch (DomainException $exception) {
            Notification::make()->title('No se pudo anular el plato')->body($exception->getMessage())->danger()->send();

            return;
        }

        if ($item !== null) {
            Notification::make()->title("Platillo anulado: {$item->plato?->nombre}")->warning()->send();
        }

        $this->cargarPedidos();
    }

    public function prepararAlimento(int $pedidoId): void
    {
        try {
            $pedidoParaAnalisis = Pedido::query()->with(['items.plato.receta'])->find($pedidoId);
            if ($pedidoParaAnalisis instanceof Pedido) {
                $faltantes = $this->analizarFaltantes->ejecutar($pedidoParaAnalisis);

                if ($faltantes !== []) {
                    $this->abrirSustitucionRapida($pedidoId, $faltantes);

                    return;
                }
            }

            $pedido = $this->enviarACocina->ejecutarPorId($pedidoId);
        } catch (DomainException $exception) {
            Notification::make()->title('No se pudo iniciar preparación')->body($exception->getMessage())->danger()->send();

            return;
        }

        Notification::make()->title('Preparación iniciada')->body("Pedido {$pedido->codigo} enviado a cocina.")->success()->send();

        $this->cargarPedidos();
    }

    /**
     * @param  list<array<string, mixed>>  $faltantes
     */
    private function abrirSustitucionRapida(int $pedidoId, array $faltantes): void
    {
        $this->pedidoConFaltantesId = $pedidoId;
        $this->faltantesPreparacion = $faltantes;
        $this->sustitucionData = ['sustitutos' => []];

        foreach ($faltantes as $index => $faltante) {
            $this->sustitucionData['sustitutos'][$index] = null;
        }

        $this->sustitucionForm->fill($this->sustitucionData);
        $this->dispatch('open-modal', id: 'modal-sustitucion-ingredientes');
    }

    public function autorizarSustitucionesEIniciar(): void
    {
        if ($this->pedidoConFaltantesId === null) {
            return;
        }

        try {
            $data = $this->sustitucionForm->getState();
            $sustitutos = is_array($data['sustitutos'] ?? null) ? $data['sustitutos'] : [];

            // Pre-cargar todos los PedidoItems en una sola query (evita N+1)
            $pedidoItemIds = array_filter(
                array_map(
                    fn (mixed $f): int => is_numeric($f['pedido_item_id'] ?? null) ? (int) $f['pedido_item_id'] : 0,
                    $this->faltantesPreparacion,
                ),
                fn (int $id): bool => $id > 0,
            );

            $itemsPorId = PedidoItem::query()
                ->whereIn('id', $pedidoItemIds)
                ->get()
                ->keyBy('id');

            foreach ($this->faltantesPreparacion as $index => $faltante) {
                $sustitutoId = isset($sustitutos[$index]) && is_numeric($sustitutos[$index])
                    ? (int) $sustitutos[$index]
                    : 0;

                if ($sustitutoId <= 0) {
                    throw new DomainException('Debe seleccionar un sustituto para cada ingrediente faltante.');
                }

                $pedidoItemId = is_numeric($faltante['pedido_item_id'] ?? null) ? (int) $faltante['pedido_item_id'] : 0;
                $varianteOriginalId = is_numeric($faltante['variante_original_id'] ?? null) ? (int) $faltante['variante_original_id'] : 0;
                $requeridoVal = is_numeric($faltante['requerido'] ?? null) ? (float) $faltante['requerido'] : 0.0;

                // Lookup O(1) desde la colección pre-cargada, sin query adicional
                $item = $itemsPorId->get($pedidoItemId);

                if (! $item instanceof PedidoItem) {
                    continue;
                }

                $this->autorizarSustitucion->ejecutar(
                    item: $item,
                    varianteOriginalId: $varianteOriginalId,
                    varianteSustitutaId: $sustitutoId,
                    cantidadRequerida: $requeridoVal,
                    cantidadUsada: $requeridoVal,
                    usuarioId: auth()->id() !== null ? (int) auth()->id() : null,
                    motivo: 'Sustitución rápida autorizada desde KDS antes de iniciar preparación.',
                );
            }

            $pedidoId = $this->pedidoConFaltantesId;
            $this->pedidoConFaltantesId = null;
            $this->faltantesPreparacion = [];
            $this->sustitutosSeleccionados = [];
            $this->sustitucionData = [];
            $this->dispatch('close-modal', id: 'modal-sustitucion-ingredientes');

            $pedido = $this->enviarACocina->ejecutarPorId($pedidoId);
        } catch (DomainException $exception) {
            Notification::make()->title('No se pudo autorizar la sustitución')->body($exception->getMessage())->danger()->send();

            return;
        }

        Notification::make()->title('Preparación iniciada')->body("Pedido {$pedido->codigo} enviado a cocina con sustituciones autorizadas.")->success()->send();

        $this->cargarPedidos();
    }

    /**
     * @return array<int, string> */
    public function opcionesSustitutos(int $varianteOriginalId): array
    {
        return $this->sustitutosQuery->buscar($varianteOriginalId);
    }

    public function sustitucionForm(Schema $schema): Schema
    {
        $sections = [];

        foreach ($this->faltantesPreparacion as $index => $faltante) {
            $ingrediente = is_string($faltante['ingrediente'] ?? null) ? $faltante['ingrediente'] : 'Ingrediente';
            $plato = is_string($faltante['plato'] ?? null) ? $faltante['plato'] : 'Platillo';
            $requerido = number_format(is_numeric($faltante['requerido'] ?? null) ? (float) $faltante['requerido'] : 0.0, 2);
            $disponible = number_format(is_numeric($faltante['disponible'] ?? null) ? (float) $faltante['disponible'] : 0.0, 2);
            $faltanteCantidad = number_format(is_numeric($faltante['faltante'] ?? null) ? (float) $faltante['faltante'] : 0.0, 2);
            $varianteOriginalId = is_numeric($faltante['variante_original_id'] ?? null) ? (int) $faltante['variante_original_id'] : 0;

            $sections[] = Section::make($ingrediente)
                ->description("{$plato} · requerido: {$requerido} · disponible: {$disponible} · falta: {$faltanteCantidad}")
                ->icon('heroicon-o-exclamation-triangle')
                ->compact()
                ->schema([
                    Grid::make([
                        'default' => 1,
                        'md' => 2,
                    ])
                        ->schema([
                            Select::make("sustitutos.{$index}")
                                ->label('Sustituto')
                                ->placeholder('Seleccione producto / variante')
                                ->options(fn (): array => $this->opcionesSustitutos($varianteOriginalId))
                                ->searchable()
                                ->getSearchResultsUsing(fn (string $search): array => $this->sustitutosQuery->buscar($varianteOriginalId, $search))
                                ->getOptionLabelUsing(fn (mixed $value): ?string => is_numeric($value) ? $this->sustitutosQuery->etiqueta((int) $value, $varianteOriginalId) : null)
                                ->native(false)
                                ->required(),
                        ]),
                ]);
        }

        return $schema
            ->schema($sections)
            ->statePath('sustitucionData');
    }

    public function tiempoTranscurrido(Pedido $pedido): string
    {
        return $pedido->created_at?->diffForHumans(null, CarbonInterface::DIFF_ABSOLUTE) ?? '';
    }

    protected function getPollingInterval(): string
    {
        return '6s';
    }

    private function normalizarAreaCocina(mixed $area): ?string
    {
        if (! is_string($area) || trim($area) === '') {
            return null;
        }

        return match (trim($area)) {
            'barra_bebidas' => 'bar',
            'cocina_caliente', 'cocina_fria' => 'cocina',
            'bar', 'cocina', 'postres', 'parrilla' => trim($area),
            default => null,
        };
    }

    /** @return list<Action|ActionGroup> */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('recepcionesCocina')->label('Recibir abastecimiento')->url(RecepcionesCocina::getUrl()),
            Action::make('controlCocina')->label('Control de cocina')->icon('heroicon-o-squares-2x2')->color('gray')->url(ControlCocina::getUrl()),
            MermaGlobalDiariaAction::make()
                ->color('gray'),
            SolicitudAbastecimientoCocinaAction::make()
                ->color('gray'),
            Action::make('verSolicitudesAbastecimiento')
                ->label('Ver Solicitudes')
                ->icon('heroicon-o-document-arrow-up')
                ->color('gray')
                ->url(fn (): string => SolicitudResource::getUrl('index')),
            ActionGroup::make([
                Action::make('conciliacionRecetas')
                    ->label('Conciliar Recetas')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->url(fn (): string => ConciliacionRecetasCocina::getUrl()),
                Action::make('materiaPrima')
                    ->label('Materia Prima')
                    ->icon('heroicon-o-beaker')
                    ->url(fn (): string => MateriaPrimaCocina::getUrl()),
                Action::make('trazabilidad')
                    ->label('Trazabilidad')
                    ->icon('heroicon-o-clipboard-document-list')
                    ->url(fn (): string => ProcesoCocinaResource::getUrl()),
                Action::make('pantallaTurnos')
                    ->label('Pantalla Turnos KDS')
                    ->icon('heroicon-o-tv')
                    ->url(fn (): string => PantallaPedidos::getUrl())
                    ->openUrlInNewTab(),
                Action::make('estacionBarra')
                    ->label('Estación Barra')
                    ->icon('heroicon-o-beaker')
                    ->url(fn (): string => self::getUrl(['area' => 'bar']))
                    ->openUrlInNewTab(),
                Action::make('estacionParrilla')
                    ->label('Estación Parrilla')
                    ->icon('heroicon-o-fire')
                    ->url(fn (): string => self::getUrl(['area' => 'parrilla']))
                    ->openUrlInNewTab(),
            ])
                ->label('Herramientas')
                ->icon('heroicon-o-wrench-screwdriver')
                ->color('gray')
                ->button(),
        ];
    }

    public static function canAccess(): bool
    {
        if (! app(VerificarRestauranteActivo::class)->estaActivo()) {
            return false;
        }

        /** @var User|null $user */
        $user = auth()->user();

        return $user?->can('Page:CocinaPedidos') ?? false;
    }
}
