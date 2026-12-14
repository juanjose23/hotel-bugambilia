<?php

declare(strict_types=1);

namespace App\Http\Requests\Promociones;

use App\Http\Requests\Concerns\ReutilizaContactoDeReserva;
use Illuminate\Foundation\Http\FormRequest;

final class ReservarPromocionRequest extends FormRequest
{
    use ReutilizaContactoDeReserva;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array{
     *     opcion: string,
     *     nombre_cliente: string,
     *     telefono_cliente: string,
     *     email_cliente: string,
     *     fecha_check_in: string,
     *     fecha_check_out: string|null,
     *     hora_reserva: string,
     *     adultos: int,
     *     ninos: int|null,
     *     duracion_horas: int,
     *     tipo_pago_reserva: string,
     *     notas: string|null,
     *     beneficio_anticipo_id: int|null,
     *     agenda: list<array{recurso: string, fecha: string, hora: string}>
     * }
     */
    public function datosParaReserva(): array
    {
        $datos = $this->validated();

        $agenda = [];
        $agendaCruda = $datos['agenda'] ?? [];

        if (is_array($agendaCruda)) {
            foreach ($agendaCruda as $item) {
                if (! is_array($item)) {
                    continue;
                }

                $recurso = $item['recurso'] ?? null;
                $fecha = $item['fecha'] ?? null;
                $hora = $item['hora'] ?? null;

                if (! is_string($recurso) || ! is_string($fecha) || ! is_string($hora)) {
                    continue;
                }

                $agenda[] = ['recurso' => $recurso, 'fecha' => $fecha, 'hora' => $hora];
            }
        }

        $fechaCheckOut = $datos['fecha_check_out'] ?? null;
        $ninos = $datos['ninos'] ?? null;
        $beneficio = $datos['beneficio_anticipo_id'] ?? null;
        $notas = $datos['notas'] ?? null;

        return [
            'opcion' => $this->textoValidado($datos, 'opcion'),
            'nombre_cliente' => $this->textoValidado($datos, 'nombre_cliente'),
            'telefono_cliente' => $this->textoValidado($datos, 'telefono_cliente'),
            'email_cliente' => $this->textoValidado($datos, 'email_cliente'),
            'fecha_check_in' => $this->textoValidado($datos, 'fecha_check_in'),
            'fecha_check_out' => is_string($fechaCheckOut) ? $fechaCheckOut : null,
            'hora_reserva' => $this->textoValidado($datos, 'hora_reserva'),
            'adultos' => is_numeric($datos['adultos'] ?? null) ? (int) $datos['adultos'] : 0,
            'ninos' => is_numeric($ninos) ? (int) $ninos : null,
            'duracion_horas' => is_numeric($datos['duracion_horas'] ?? null) ? (int) $datos['duracion_horas'] : 1,
            'tipo_pago_reserva' => $this->textoValidado($datos, 'tipo_pago_reserva'),
            'notas' => is_string($notas) ? $notas : null,
            'beneficio_anticipo_id' => is_numeric($beneficio) ? (int) $beneficio : null,
            'agenda' => $agenda,
        ];
    }

    /**
     * @param  array<string, mixed>  $datos
     */
    private function textoValidado(array $datos, string $clave): string
    {
        $valor = $datos[$clave] ?? null;

        if (is_string($valor)) {
            return $valor;
        }

        return is_numeric($valor) ? (string) $valor : '';
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'opcion' => ['required', 'string', 'max:80'],
            'nombre_cliente' => ['required', 'string', 'min:3', 'max:150'],
            'telefono_cliente' => ['required', 'string', 'min:8', 'max:20'],
            'email_cliente' => ['required', 'email', 'max:150'],
            'fecha_check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'fecha_check_out' => ['nullable', 'date_format:Y-m-d', 'after:fecha_check_in'],
            'hora_reserva' => ['required', 'date_format:H:i'],
            'adultos' => ['required', 'integer', 'min:1', 'max:30'],
            'ninos' => ['nullable', 'integer', 'min:0', 'max:20'],
            'duracion_horas' => ['required', 'integer', 'min:1', 'max:5'],
            'beneficio_anticipo_id' => ['nullable', 'integer', 'min:1'],
            'tipo_pago_reserva' => ['required', 'in:sin_pago,abono_50,pago_total'],
            'agenda' => ['nullable', 'array', 'max:30'],
            'agenda.*.recurso' => ['required', 'string', 'regex:/^(servicio|espacio):[1-9][0-9]*$/D', 'distinct'],
            'agenda.*.fecha' => ['required', 'date_format:Y-m-d'],
            'agenda.*.hora' => ['required', 'date_format:H:i'],
            'notas' => ['nullable', 'string', 'max:255'],
        ];
    }
}
