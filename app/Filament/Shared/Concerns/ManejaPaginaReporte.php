<?php

declare(strict_types=1);

namespace App\Filament\Shared\Concerns;

use App\Enums\Reportes\FormatoReporte;
use App\Filament\Shared\Forms\ReporteFormSchema;
use App\Interactors\Reportes\Financiero\AutorizarReporteFinanciero;
use App\Interactors\Reportes\GenerarArchivoReporte;
use App\Interactors\Reportes\SolicitarGeneracionReporte;
use App\Repository\Models\User;
use App\Support\Barcode\Support\ReporteConfig;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Illuminate\Support\Facades\Log;

trait ManejaPaginaReporte
{
    /** @var array<string, mixed>|null */
    public ?array $reportData = [];

    public string $pageSize = 'letter';

    public string $orientation = 'portrait';

    public ?string $reporteEnProcesoUrl = null;

    public ?string $reporteListoUrl = null;

    public ?string $reporteListoNombre = null;

    abstract public function getModuloReportes(): string;

    /** @return array<string, mixed> */
    protected function getForms(): array
    {
        return [
            'reportForm' => $this->makeSchema()
                ->schema(ReporteFormSchema::construir(
                    modulo: $this->getModuloReportes(),
                    camposEspecificos: $this->getCamposFiltrosEspecificos(),
                    labelReporte: $this->getLabelReporte(),
                    incluirFechas: $this->incluyeFechasReporte(),
                    onFechasActualizadas: $this->getOnFechasActualizadasCallback(),
                ))
                ->statePath('reportData'),
        ];
    }

    /** @return array<int, Component> */
    protected function getCamposFiltrosEspecificos(): array
    {
        return [];
    }

    protected function getLabelReporte(): string
    {
        return 'Reporte Analítico';
    }

    protected function incluyeFechasReporte(): bool
    {
        return true;
    }

    protected function getOnFechasActualizadasCallback(): ?Closure
    {
        return null;
    }

    /** @return list<Action> */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('configuracionPagina')
                ->label('Configuración de Página')
                ->icon('heroicon-o-adjustments-horizontal')
                ->color('gray')
                ->modalHeading('Configurar Formato de Impresión PDF')
                ->modalDescription('Selecciona el tamaño de papel y la orientación deseada para los reportes PDF.')
                ->modalSubmitActionLabel('Guardar Configuración')
                ->modalWidth('md')
                ->fillForm(fn (): array => [
                    'pageSize' => $this->pageSize,
                    'orientation' => $this->orientation,
                ])
                ->schema([
                    Select::make('pageSize')
                        ->label('Tamaño de Papel')
                        ->options([
                            'letter' => 'Carta (Letter - 216mm x 279mm)',
                            'a4' => 'A4 (210mm x 297mm)',
                            'legal' => 'Oficio (Legal - 216mm x 356mm)',
                        ])
                        ->required()
                        ->native(false),

                    Select::make('orientation')
                        ->label('Orientación de Página')
                        ->options([
                            'portrait' => 'Vertical (Retrato / Portrait)',
                            'landscape' => 'Horizontal (Apaisado / Landscape)',
                        ])
                        ->required()
                        ->native(false),
                ])
                ->action(function (array $data): void {
                    $this->pageSize = is_string($data['pageSize'] ?? null) ? $data['pageSize'] : 'letter';
                    $this->orientation = is_string($data['orientation'] ?? null) ? $data['orientation'] : 'portrait';

                    Notification::make()
                        ->title('Configuración de página actualizada')
                        ->body('Formato: '.strtoupper($this->pageSize).' ('.ucfirst($this->orientation).')')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function aplicarPresetFecha(string $preset): void
    {
        $this->reportData ??= [];

        match ($preset) {
            'hoy' => [
                $this->reportData['fecha_inicio'] = now()->format('Y-m-d'),
                $this->reportData['fecha_fin'] = now()->format('Y-m-d'),
                $this->reportData['fecha_desde'] = now()->format('Y-m-d'),
                $this->reportData['fecha_hasta'] = now()->format('Y-m-d'),
            ],
            'este_mes' => [
                $this->reportData['fecha_inicio'] = now()->startOfMonth()->format('Y-m-d'),
                $this->reportData['fecha_fin'] = now()->format('Y-m-d'),
                $this->reportData['fecha_desde'] = now()->startOfMonth()->format('Y-m-d'),
                $this->reportData['fecha_hasta'] = now()->format('Y-m-d'),
            ],
            'mes_anterior' => [
                $this->reportData['fecha_inicio'] = now()->subMonth()->startOfMonth()->format('Y-m-d'),
                $this->reportData['fecha_fin'] = now()->subMonth()->endOfMonth()->format('Y-m-d'),
                $this->reportData['fecha_desde'] = now()->subMonth()->startOfMonth()->format('Y-m-d'),
                $this->reportData['fecha_hasta'] = now()->subMonth()->endOfMonth()->format('Y-m-d'),
            ],
            'ultimos_30' => [
                $this->reportData['fecha_inicio'] = now()->subDays(30)->format('Y-m-d'),
                $this->reportData['fecha_fin'] = now()->format('Y-m-d'),
                $this->reportData['fecha_desde'] = now()->subDays(30)->format('Y-m-d'),
                $this->reportData['fecha_hasta'] = now()->format('Y-m-d'),
            ],
            'este_ano' => [
                $this->reportData['fecha_inicio'] = now()->startOfYear()->format('Y-m-d'),
                $this->reportData['fecha_fin'] = now()->format('Y-m-d'),
                $this->reportData['fecha_desde'] = now()->startOfYear()->format('Y-m-d'),
                $this->reportData['fecha_hasta'] = now()->format('Y-m-d'),
            ],
            default => null,
        };

        if (property_exists($this, 'reportForm')) {
            $this->reportForm->fill($this->reportData);
        }
    }

    /**
     * Procesa la solicitud de reporte usando el dispatcher directo del dominio
     * y genera el PDF en disco antes de tirarlo al visor en nueva pestaña.
     *
     * @param  array<string, mixed>  $params
     */
    public function procesarDescargaReporte(string $modulo, string $reporte, array $params, FormatoReporte $formato = FormatoReporte::Pdf): ?string
    {
        $codigo = ReporteConfig::getCodigo($modulo, $reporte) ?? $reporte;
        if (app(AutorizarReporteFinanciero::class)->esFinanciero($codigo)) {
            app(AutorizarReporteFinanciero::class)->ejecutar($codigo);
        }
        $this->reporteListoUrl = null;
        $this->reporteListoNombre = null;
        $this->reporteEnProcesoUrl = null;
        try {
            $params['pageSize'] = $this->pageSize;
            $params['orientation'] = $this->orientation;
            $solicitud = app(SolicitarGeneracionReporte::class)->ejecutar($codigo, $params, $formato);
            $pendiente = $solicitud->token !== null;
            $token = $solicitud->token ?? app(GenerarArchivoReporte::class)->ejecutar($solicitud->codigo, $solicitud->parametros, (int) auth()->id(), $formato);
            $url = route('admin.reportes.visor', ['token' => $token]);
            if ($pendiente) {
                $this->reporteEnProcesoUrl = $url;
            } else {
                $this->reporteListoUrl = $url;
                $this->reporteListoNombre = $codigo;
            }
            $notif = Notification::make()->title($pendiente ? 'Generando reporte en segundo plano' : 'Reporte listo')
                ->body($pendiente ? 'Puedes continuar trabajando. Recibirás una notificación al terminar.' : 'El archivo ya está disponible.')
                ->actions([Action::make('abrir')->label($pendiente ? 'Ver progreso' : 'Abrir reporte')->url($url, shouldOpenInNewTab: true)]);
            $pendiente ? $notif->info() : $notif->success();
            $notif->send();
            $usuario = auth()->user();
            if (! $pendiente && $usuario instanceof User) {
                $notif->sendToDatabase($usuario);
            }
            $this->dispatch('open-new-tab', url: $url);

            return $pendiente ? null : $url;
        } catch (\Throwable $e) {
            Log::error('Error al solicitar reporte', ['exception' => $e]);
            $this->dispatch('close-pending-tab');
            Notification::make()->title('No se pudo solicitar el reporte')->body('Revisa los filtros y vuelve a intentarlo.')->danger()->send();

            return null;
        }
    }

    public function descargarReporte(): ?string
    {
        if (! property_exists($this, 'reportForm') && ! isset($this->reportForm)) {
            $this->dispatch('close-pending-tab');

            return null;
        }

        try {
            $data = $this->reportForm->getState();
        } catch (\Throwable $e) {
            $this->dispatch('close-pending-tab');
            throw $e;
        }

        if (isset($data['reportData']) && is_array($data['reportData'])) {
            $data = array_merge($this->reportData ?? [], $data['reportData']);
        } else {
            $data = array_merge($this->reportData ?? [], $data);
        }

        $rawReporte = $data['reporte'] ?? null;
        $reporte = is_string($rawReporte) ? $rawReporte : '';

        if (! $reporte) {
            $this->dispatch('close-pending-tab');

            Notification::make()
                ->title('Seleccione un reporte')
                ->body('Por favor seleccione un reporte analítico de la lista antes de generar el documento.')
                ->warning()
                ->send();

            return null;
        }

        $params = array_filter($data + [
            'fecha_inicio' => $data['fecha_inicio'] ?? $data['fecha_desde'] ?? null,
            'fecha_fin' => $data['fecha_fin'] ?? $data['fecha_hasta'] ?? null,
            'fecha_desde' => $data['fecha_desde'] ?? $data['fecha_inicio'] ?? null,
            'fecha_hasta' => $data['fecha_hasta'] ?? $data['fecha_fin'] ?? null,
            'estado' => $data['estado'] ?? null,
            'tipo' => $data['tipo'] ?? null,
            'tipo_pago' => $data['tipo_pago'] ?? null,
            'categoria_id' => $data['categoria_id'] ?? null,
            'meses' => $data['meses'] ?? null,
            'dias' => $data['dias'] ?? null,
            'pageSize' => $this->pageSize,
            'orientation' => $this->orientation,
        ], fn ($val) => $val !== null && $val !== '');

        return $this->procesarDescargaReporte($this->getModuloReportes(), $reporte, $params);
    }

    public function descargarExcel(): ?string
    {
        if (! property_exists($this, 'reportForm') && ! isset($this->reportForm)) {
            $this->dispatch('close-pending-tab');

            return null;
        }

        try {
            $data = $this->reportForm->getState();
        } catch (\Throwable $e) {
            $this->dispatch('close-pending-tab');
            throw $e;
        }

        if (isset($data['reportData']) && is_array($data['reportData'])) {
            $data = array_merge($this->reportData ?? [], $data['reportData']);
        } else {
            $data = array_merge($this->reportData ?? [], $data);
        }

        $rawReporte = $data['reporte'] ?? null;
        $reporte = is_string($rawReporte) ? $rawReporte : '';

        if (! $reporte) {
            $this->dispatch('close-pending-tab');

            Notification::make()
                ->title('Seleccione un reporte')
                ->body('Por favor seleccione un reporte analítico de la lista antes de exportar a Excel.')
                ->warning()
                ->send();

            return null;
        }

        $params = array_filter($data + [
            'fecha_inicio' => $data['fecha_inicio'] ?? $data['fecha_desde'] ?? null,
            'fecha_fin' => $data['fecha_fin'] ?? $data['fecha_hasta'] ?? null,
            'fecha_desde' => $data['fecha_desde'] ?? $data['fecha_inicio'] ?? null,
            'fecha_hasta' => $data['fecha_hasta'] ?? $data['fecha_fin'] ?? null,
            'estado' => $data['estado'] ?? null,
            'tipo' => $data['tipo'] ?? null,
        ], fn ($val) => $val !== null && $val !== '');

        return $this->procesarDescargaReporte($this->getModuloReportes(), $reporte, $params, FormatoReporte::Excel);
    }
}
