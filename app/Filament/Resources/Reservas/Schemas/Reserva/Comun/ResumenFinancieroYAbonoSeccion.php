<?php

declare(strict_types=1);

namespace App\Filament\Resources\Reservas\Schemas\Reserva\Comun;

use App\BusinessLogic\Monedas\ConvertirMoneda;
use App\BusinessLogic\Reservas\Resolutores\ResolverTipoPagoReserva;
use App\Enums\Cuentas\MetodoPago;
use App\Enums\Cuentas\ModoCargo;
use App\Enums\Reservas\TipoPagoReserva;
use App\Repository\Models\Cuentas\Cuenta;
use App\Repository\Queries\Cuentas\ObtenerCargosFacturacionReservaQuery;
use App\Repository\Queries\Cuentas\ObtenerCuentaReservaQuery;
use App\Repository\Queries\Monedas\ObtenerMonedaPredeterminadaQuery;
use App\Repository\Queries\Monedas\ObtenerMonedasQuery;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Gate;

final class ResumenFinancieroYAbonoSeccion
{
    public static function make(): Section
    {
        return Section::make('Resumen financiero y forma de pago')
            ->columnSpanFull()
            ->icon(Heroicon::Banknotes)
            ->description('El total definitivo incluirá descuentos, servicios adicionales y cargos de facturación. Puede registrar un anticipo o pagar la reserva completa.')
            ->columns(1)
            ->schema([
                TextEntry::make('resumen_financiero_automatico')
                    ->label('Cálculo automático')
                    ->helperText(fn (Get $get) => ResumenFinancieroVistaPrevia::html($get))
                    ->columnSpanFull(),

                self::seccionCobroInicial(),

                self::listaCargosFacturacion(),
            ]);
    }

    public static function makeCobro(): Section
    {
        return Section::make('Cobro y cargos')
            ->columnSpanFull()
            ->icon(Heroicon::CreditCard)
            ->description('Revise el total en el panel lateral antes de registrar el pago.')
            ->columns(1)
            ->schema([
                self::seccionCobroInicial(),
                self::listaCargosFacturacion(),
            ]);
    }

    private static function seccionCobroInicial(): Section
    {
        return Section::make('Cobro inicial de la reserva')
            ->description('Seleccione cómo pagará el cliente. El monto se calcula automáticamente y no puede modificarse manualmente.')
            ->icon(Heroicon::CreditCard)
            ->columns(['default' => 1, 'sm' => 2])
            ->schema([
                TextEntry::make('politica_pago_cliente')
                    ->label('Política de pago del cliente')
                    ->state(fn (Get $get): ?string => self::politicaDelCliente($get)?->getLabel())
                    ->visible(fn (Get $get): bool => self::politicaDelCliente($get) !== null)
                    ->columnSpanFull(),

                TextEntry::make('permiso_cobro_inicial')
                    ->hiddenLabel()
                    ->state('Solicite a un usuario autorizado que registre el anticipo requerido.')
                    ->visible(fn (Get $get): bool => Gate::denies('registrarPago', Cuenta::class)
                        && self::tipoPagoEfectivo($get) !== TipoPagoReserva::SIN_PAGO)
                    ->columnSpanFull(),

                ToggleButtons::make('tipo_pago_reserva')
                    ->label('¿Cuánto pagará ahora?')
                    ->options(TipoPagoReserva::options())
                    ->default(TipoPagoReserva::SIN_PAGO->value)
                    ->required()
                    ->validationMessages([
                        'required' => 'Seleccione si registrará la reserva sin pago, con anticipo o con pago completo.',
                    ])
                    ->live()
                    ->inline()
                    ->columnSpanFull()
                    ->helperText('Se sugiere el anticipo configurado. Puede ingresar el monto realmente recibido. El pago completo debe coincidir con el total.')
                    ->visible(fn (Get $get, string $operation, $record): bool => Gate::allows('registrarPago', Cuenta::class) && self::politicaDelCliente($get) === null && self::mostrarCobroInicial($get, $operation, $record)),

                TextInput::make('monto_pago_reserva')
                    ->label('Monto recibido')
                    ->prefix(function (Get $get): string {
                        $monedaId = is_numeric($get('moneda_id')) ? (int) $get('moneda_id') : null;
                        $moneda = app(ObtenerMonedasQuery::class)->ejecutar()->firstWhere('id', $monedaId);

                        return $moneda !== null ? ($moneda->simbolo ?: $moneda->codigo) : 'C$';
                    })
                    ->prefixIcon(Heroicon::Banknotes)
                    ->numeric()
                    ->minValue(0.01)
                    ->step(0.01)
                    ->required(fn (Get $get): bool => self::tipoPagoEfectivo($get) !== TipoPagoReserva::SIN_PAGO)
                    ->validationMessages([
                        'required' => 'Ingrese el monto recibido del cliente.',
                        'numeric' => 'El monto recibido debe ser un número válido.',
                        'min' => 'El monto recibido debe ser mayor que cero.',
                    ])
                    ->placeholder(function (Get $get, string $operation, $record): string {
                        $montoBase = self::montoSugeridoPago($get, $operation, $record);
                        $monedaId = is_numeric($get('moneda_id')) ? (int) $get('moneda_id') : null;
                        $monto = app(ConvertirMoneda::class)->desdeBase($montoBase, $monedaId);

                        return number_format($monto, 2, '.', '');
                    })
                    ->helperText(fn (Get $get): string => self::tipoPagoEfectivo($get) === TipoPagoReserva::PAGO_COMPLETO
                        ? 'Ingrese el total indicado para dejar la reserva completamente pagada.'
                        : 'En edición se sugiere solo el faltante para que el pago acumulado cubra el anticipo de la reserva.')
                    ->visible(fn (Get $get, string $operation, $record): bool => self::mostrarCobroInicial($get, $operation, $record)
                        && Gate::allows('registrarPago', Cuenta::class)
                        && self::tipoPagoEfectivo($get) !== TipoPagoReserva::SIN_PAGO),

                Select::make('moneda_id')
                    ->label('Moneda del pago')
                    ->options(fn (): array => app(ObtenerMonedasQuery::class)->ejecutar()
                        ->mapWithKeys(fn ($moneda): array => [$moneda->id => "$moneda->codigo — $moneda->nombre"])
                        ->all())
                    ->default(fn (): ?int => app(ObtenerMonedaPredeterminadaQuery::class)->ejecutar()?->id)
                    ->required()
                    ->validationMessages([
                        'required' => 'Seleccione la moneda en la que se cobrará la reserva.',
                    ])
                    ->live()
                    ->native(false)
                    ->visible(fn (Get $get, string $operation, $record): bool => self::mostrarCobroInicial($get, $operation, $record)
                        && Gate::allows('registrarPago', Cuenta::class)
                        && self::tipoPagoEfectivo($get) !== TipoPagoReserva::SIN_PAGO),

                Select::make('metodo_pago_reserva')
                    ->label('Forma de pago')
                    ->options(MetodoPago::options())
                    ->default(MetodoPago::EFECTIVO->value)
                    ->required(fn (Get $get): bool => self::tipoPagoEfectivo($get) !== TipoPagoReserva::SIN_PAGO)
                    ->validationMessages([
                        'required' => 'Seleccione la forma de pago utilizada por el cliente.',
                    ])
                    ->visible(fn (Get $get, string $operation, $record): bool => self::mostrarCobroInicial($get, $operation, $record)
                        && self::tipoPagoEfectivo($get) !== TipoPagoReserva::SIN_PAGO)
                    ->native(false),

                TextInput::make('referencia_pago_reserva')
                    ->label('N° Referencia / Comprobante')
                    ->placeholder('Ej: Voucher #9876, Transf. #1234')
                    ->maxLength(100)
                    ->visible(fn (Get $get, string $operation, $record): bool => self::mostrarCobroInicial($get, $operation, $record)
                        && Gate::allows('registrarPago', Cuenta::class)
                        && self::tipoPagoEfectivo($get) !== TipoPagoReserva::SIN_PAGO),
            ])
            ->visible(fn (Get $get, string $operation, $record): bool => self::mostrarCobroInicial($get, $operation, $record));
    }

    private static function listaCargosFacturacion(): CheckboxList
    {
        return CheckboxList::make('cargos_facturacion_ids')
            ->label('Cargos de facturación adicionales')
            ->options(fn (): array => app(ObtenerCargosFacturacionReservaQuery::class)->ejecutar()
                ->reject(fn ($cargo): bool => $cargo->obligatorio)
                ->mapWithKeys(fn ($cargo): array => [$cargo->id => sprintf(
                    '%s (%s)',
                    $cargo->nombre,
                    $cargo->modo_calculo === ModoCargo::Porcentaje
                        ? number_format((float) $cargo->valor, 2).' %'
                        : number_format((float) $cargo->valor, 2),
                )])
                ->all())
            ->descriptions(fn (): array => app(ObtenerCargosFacturacionReservaQuery::class)->ejecutar()
                ->reject(fn ($cargo): bool => $cargo->obligatorio)
                ->mapWithKeys(fn ($cargo): array => [
                    $cargo->id => 'Se calculará sobre la base configurada y aparecerá separado en la cuenta.',
                ])
                ->all())
            ->columns()
            ->bulkToggleable()
            ->live()
            ->visibleOn('create')
            ->columnSpanFull();
    }

    private static function politicaDelCliente(Get $get): ?TipoPagoReserva
    {
        return app(ResolverTipoPagoReserva::class)->resolverDesdeCliente(['cliente_id' => $get('cliente_id')]);
    }

    private static function tipoPagoEfectivo(Get $get): TipoPagoReserva
    {
        return app(ResolverTipoPagoReserva::class)->resolver([
            'cliente_id' => $get('cliente_id'),
            'tipo_pago_reserva' => $get('tipo_pago_reserva'),
        ]);
    }

    private static function mostrarCobroInicial(Get $get, string $operation, mixed $record): bool
    {
        if ($operation === 'create') {
            return true;
        }

        if ($operation !== 'edit' || ! is_object($record) || ! isset($record->id) || ! is_numeric($record->id)) {
            return false;
        }

        if (self::montoFaltanteAnticipo($get, $record) > 0) {
            return true;
        }

        return app(ObtenerCuentaReservaQuery::class)->ejecutar((int) $record->id) === null;
    }

    private static function montoSugeridoPago(Get $get, string $operation, mixed $record): float
    {
        $resumen = ResumenFinancieroVistaPrevia::calcular($get);
        $tipoPago = self::tipoPagoEfectivo($get);

        if ($operation === 'edit' && $record !== null && $tipoPago === TipoPagoReserva::ABONO_50) {
            return self::montoFaltanteAnticipo($get, $record);
        }

        $total = is_numeric($resumen['total'] ?? null) ? (float) $resumen['total'] : 0.0;

        return $tipoPago->monto($total);
    }

    private static function montoFaltanteAnticipo(Get $get, mixed $record): float
    {
        if (! is_object($record)) {
            return 0.0;
        }

        $resumen = ResumenFinancieroVistaPrevia::calcular($get);
        $pagado = (float) ($record->total_pagado ?? 0);
        $total = is_numeric($resumen['total'] ?? null) ? (float) $resumen['total'] : 0.0;
        $porcentaje = is_numeric($record->porcentaje_anticipo ?? null)
            ? (float) $record->porcentaje_anticipo
            : TipoPagoReserva::porcentajeAnticipoBase();

        if ($porcentaje < 0.0 || $porcentaje > 100.0) {
            $porcentaje = TipoPagoReserva::porcentajeAnticipoBase();
        }

        return round(max(0.0, ($total * $porcentaje / 100) - $pagado), 2);
    }
}
