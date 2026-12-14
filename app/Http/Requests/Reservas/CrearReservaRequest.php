<?php

declare(strict_types=1);

namespace App\Http\Requests\Reservas;

use App\Enums\Reservas\TipoPagoReserva;
use App\Enums\Reservas\TipoReserva;
use App\Http\Requests\Concerns\ReutilizaContactoDeReserva;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class CrearReservaRequest extends FormRequest
{
    use ReutilizaContactoDeReserva;

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        if ($this->routeIs('espacios.reservas.crear', 'servicios.reservas.crear')) {
            return [
                'nombre_cliente' => ['required', 'string', 'max:150'],
                'telefono_cliente' => ['required', 'string', 'min:8', 'max:20'],
                'email_cliente' => ['required', 'email', 'max:150'],
                'fecha_check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
                'hora_reserva' => ['required', 'date_format:H:i'],
                'adultos' => ['required', 'integer', 'min:1', 'max:32767'],
                'ninos' => ['nullable', 'integer', 'min:0', 'max:20'],
                'notas' => ['nullable', 'string', 'max:2000'],
                ...($this->routeIs('servicios.reservas.crear')
                    ? [
                        'servicio_id' => ['required', 'integer', 'exists:servicios,id'],
                        'tipo_pago_reserva' => ['nullable', Rule::in(['pago_completo', 'abono_50'])],
                        'beneficio_anticipo_id' => ['nullable', 'integer', 'min:1'],
                    ]
                    : [
                        'espacio_id' => ['required', 'integer', 'exists:espacios,id'],
                        'hora_fin' => ['required', 'date_format:H:i', 'after:hora_reserva'],
                    ]),
            ];
        }

        return [
            'nombre_cliente' => ['required', 'string', 'max:150'],
            'telefono_cliente' => ['required', 'string', 'min:8', 'max:20'],
            'email_cliente' => ['nullable', 'email', 'max:150'],
            'tipo_reserva' => ['required', Rule::enum(TipoReserva::class)],
            'habitacion_id' => ['nullable', 'required_if:tipo_reserva,habitacion', 'integer', 'exists:habitaciones,id'],
            'espacio_id' => ['nullable', 'required_if:tipo_reserva,restaurante', 'integer', 'exists:espacios,id'],
            'servicio_id' => ['nullable', 'required_if:tipo_reserva,servicio', 'integer', 'exists:servicios,id'],
            'promocion_id' => ['nullable', 'integer', 'exists:promociones,id'],
            'fecha_check_in' => ['required', 'date', 'after_or_equal:today'],
            'fecha_check_out' => ['nullable', 'required_if:tipo_reserva,habitacion', 'date', 'after:fecha_check_in'],
            'hora_reserva' => ['nullable', 'date_format:H:i'],
            'hora_fin' => ['nullable', 'date_format:H:i'],
            'adultos' => ['nullable', 'integer', 'min:1', 'max:20'],
            'ninos' => ['nullable', 'integer', 'min:0', 'max:20'],
            'solicita_cuenta' => ['nullable', 'boolean'],
            'limite_cuenta_solicitado' => ['nullable', 'numeric', 'min:0', 'max:9999999.99'],
            'beneficio_anticipo_id' => ['nullable', 'integer', 'min:1'],
            'tipo_pago_reserva' => ['nullable', Rule::enum(TipoPagoReserva::class)],
            'canal_pago_reserva' => ['nullable', 'string', Rule::in(['manual', 'stripe', 'transferencia', 'sin_pago'])],
            'origen_pago_reserva' => ['nullable', 'string', Rule::in(['publico', 'admin'])],
            'metodo_pago_reserva' => ['nullable', 'integer'],
            'notas' => ['nullable', 'string', 'max:2000'],
            'acompanantes' => ['nullable', 'array', 'max:20'],
            'acompanantes.*.nombre' => ['required_with:acompanantes', 'string', 'max:150'],
            'acompanantes.*.identificacion' => ['nullable', 'string', 'max:100'],
            'acompanantes.*.tipo' => ['nullable', 'string', 'max:50'],
            'servicios_adicionales' => ['nullable', 'array', 'max:20'],
            'servicios_adicionales.*.servicio_id' => ['required', 'integer', 'distinct', 'exists:servicios,id'],
            'servicios_adicionales.*.cantidad' => ['nullable', 'integer', 'min:1', 'max:100'],
            'espacios_adicionales' => ['nullable', 'array', 'max:20'],
            'espacios_adicionales.*.espacio_id' => ['required', 'integer', 'distinct', 'exists:espacios,id'],
            'espacios_adicionales.*.cantidad' => ['nullable', 'integer', 'min:1', 'max:1'],
            'requiere_factura' => ['nullable', 'boolean'],
            'razon_social' => ['nullable', 'required_if:requiere_factura,true', 'string', 'max:200'],
            'ruc' => ['nullable', 'required_if:requiere_factura,true', 'string', 'max:20'],
            'direccion_fiscal' => ['nullable', 'string', 'max:300'],
        ];
    }
}
