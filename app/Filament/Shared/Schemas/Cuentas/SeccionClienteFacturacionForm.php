<?php

declare(strict_types=1);

namespace App\Filament\Shared\Schemas\Cuentas;

use App\BusinessLogic\Personas\PersonaNatural\ValidCedulaNicaragua;
use App\Enums\Personas\TipoIdentificacion;
use App\Filament\Shared\Forms\SelectorCliente;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;

final class SeccionClienteFacturacionForm
{
    public static function make(): Group
    {
        return Group::make([
            SelectorCliente::single('cliente_id')
                ->hidden(fn (Get $get): bool => (bool) $get('registrar_nuevo_cliente')),

            Toggle::make('registrar_nuevo_cliente')
                ->label('Registrar cliente rápidamente')
                ->live(),

            Grid::make(2)->schema([
                Select::make('nuevo_cliente_tipo_persona')
                    ->label('Tipo de Cliente')
                    ->options([
                        'natural' => 'Persona Natural',
                        'juridica' => 'Persona Jurídica / Empresa',
                    ])
                    ->default('natural')
                    ->required(fn (Get $get): bool => (bool) $get('registrar_nuevo_cliente'))
                    ->native(false)
                    ->live()
                    ->columnSpan(2),

                // Campos Persona Natural
                TextInput::make('nuevo_cliente_nombre')
                    ->label('Nombres')
                    ->required(fn (Get $get): bool => (bool) $get('registrar_nuevo_cliente') && ($get('nuevo_cliente_tipo_persona') ?? 'natural') === 'natural')
                    ->visible(fn (Get $get): bool => ($get('nuevo_cliente_tipo_persona') ?? 'natural') === 'natural')
                    ->columnSpan(1),

                TextInput::make('nuevo_cliente_apellido')
                    ->label('Apellidos')
                    ->required(fn (Get $get): bool => (bool) $get('registrar_nuevo_cliente') && ($get('nuevo_cliente_tipo_persona') ?? 'natural') === 'natural')
                    ->visible(fn (Get $get): bool => ($get('nuevo_cliente_tipo_persona') ?? 'natural') === 'natural')
                    ->columnSpan(1),

                Select::make('nuevo_cliente_tipo_identificacion')
                    ->label('Tipo de Documento')
                    ->options(TipoIdentificacion::class)
                    ->default('cedula')
                    ->live()
                    ->native(false)
                    ->visible(fn (Get $get): bool => ($get('nuevo_cliente_tipo_persona') ?? 'natural') === 'natural')
                    ->columnSpan(1),

                TextInput::make('nuevo_cliente_identificacion')
                    ->label('Nro. de Identificación')
                    ->placeholder('Ej. 001-010190-0001A')
                    ->rules([
                        fn (Get $get) => in_array($get('nuevo_cliente_tipo_identificacion'), ['cedula', TipoIdentificacion::Cedula, TipoIdentificacion::Cedula->value], true)
                            ? new ValidCedulaNicaragua
                            : null,
                    ])
                    ->visible(fn (Get $get): bool => ($get('nuevo_cliente_tipo_persona') ?? 'natural') === 'natural')
                    ->columnSpan(1),

                // Campos Persona Jurídica / Empresa
                TextInput::make('nuevo_cliente_razon_social')
                    ->label('Razón Social / Nombre Comercial')
                    ->placeholder('Ej: Distribuidora S.A.')
                    ->required(fn (Get $get): bool => (bool) $get('registrar_nuevo_cliente') && $get('nuevo_cliente_tipo_persona') === 'juridica')
                    ->visible(fn (Get $get): bool => $get('nuevo_cliente_tipo_persona') === 'juridica')
                    ->columnSpan(1),

                TextInput::make('nuevo_cliente_ruc')
                    ->label('Número RUC')
                    ->placeholder('Ej: J0310000000001')
                    ->required(fn (Get $get): bool => (bool) $get('registrar_nuevo_cliente') && $get('nuevo_cliente_tipo_persona') === 'juridica')
                    ->visible(fn (Get $get): bool => $get('nuevo_cliente_tipo_persona') === 'juridica')
                    ->columnSpan(1),

                // Campo compartido
                TextInput::make('nuevo_cliente_telefono')
                    ->label('Teléfono')
                    ->placeholder('88888888')
                    ->columnSpan(1),
            ])->visible(fn (Get $get): bool => (bool) $get('registrar_nuevo_cliente')),
        ]);
    }
}
