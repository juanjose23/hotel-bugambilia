<?php

declare(strict_types=1);

namespace App\Interactors\Reservas\Gestion;

use App\Interactors\Facturacion\Stripe\ConfirmarPagoStripe;
use App\Repository\Models\Facturacion\PagoTransaccion;
use App\Repository\Models\Reservas\Reserva;
use App\Repository\Persistencia\Facturacion\PagoTransaccionPersistencia;
use App\Repository\Queries\Facturacion\PagoTransaccionQuery;
use App\WebServices\Stripe\StripePaymentIntentClient;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Crea la reserva únicamente cuando Stripe confirma que el pago se completó
 * (status "succeeded"). La reserva se reconstruye desde el borrador guardado
 * en la transacción de pago y se vincula a ella antes de confirmar el cobro.
 */
final readonly class FinalizarReservaPasarela
{
    public function __construct(
        private StripePaymentIntentClient $stripe,
        private PagoTransaccionQuery $pagoTransaccionQuery,
        private PagoTransaccionPersistencia $pagoTransaccionPersistencia,
        private CrearReserva $crearReserva,
        private ConfirmarPagoStripe $confirmarPago,
    ) {}

    /**
     * @throws Throwable
     */
    public function ejecutar(string $paymentIntentId): Reserva
    {
        $intent = $this->stripe->obtenerPaymentIntent($paymentIntentId);

        $estado = is_string($intent['status'] ?? null) ? $intent['status'] : null;

        if ($estado !== 'succeeded') {
            throw new DomainException('El pago aún no se ha completado. Verifica el estado e inténtalo de nuevo.');
        }

        return DB::transaction(function () use ($paymentIntentId): Reserva {
            $transaccion = $this->pagoTransaccionQuery->porReferenciaPasarelaRequerida($paymentIntentId, ['reserva']);

            if ($transaccion->reserva !== null) {
                return $transaccion->reserva;
            }

            $reserva = $this->crearReservaDesdeTransaccion($transaccion);

            $this->pagoTransaccionPersistencia->actualizar($transaccion, ['reserva_id' => $reserva->id]);

            $this->confirmarPago->ejecutarParaReserva($paymentIntentId);

            return $reserva->refresh();
        });
    }

    /**
     * @throws Throwable
     */
    private function crearReservaDesdeTransaccion(PagoTransaccion $transaccion): Reserva
    {
        $payload = $transaccion->request_payload ?? [];

        /** @var array<string, mixed> $datos */
        $datos = is_array($payload['datos'] ?? null) ? $payload['datos'] : [];

        if ($datos === []) {
            throw new DomainException('No se encontraron los datos para reconstruir la reserva.');
        }

        return $this->crearReserva->ejecutar(
            $datos,
            $this->extraerLista($payload, 'servicios_adicionales'),
            $this->extraerLista($payload, 'espacios_adicionales'),
            $this->extraerLista($payload, 'habitaciones_adicionales'),
            beneficioAnticipoConfirmado: $this->beneficioDesdePayload($payload['beneficio_anticipo'] ?? null),
            porcentajeAnticipoConfirmado: is_numeric($payload['porcentaje_anticipo'] ?? null) ? (float) $payload['porcentaje_anticipo'] : null,
        );
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<int, mixed>
     */
    private function extraerLista(array $payload, string $clave): array
    {
        $valor = $payload[$clave] ?? null;

        return is_array($valor) ? array_values($valor) : [];
    }

    /**
     * @return array{
     *     id: int,
     *     nombre: string,
     *     porcentaje: float,
     *     descripcion: string|null,
     *     vigente_hasta: string|null,
     *     promocion: string|null,
     *     condiciones: Collection<int, string>
     * }|null
     */
    private function beneficioDesdePayload(mixed $valor): ?array
    {
        if (! is_array($valor)) {
            return null;
        }

        $id = $valor['id'] ?? null;
        $nombre = $valor['nombre'] ?? null;
        $porcentaje = $valor['porcentaje'] ?? null;

        if (! is_numeric($id) || ! is_string($nombre) || ! is_numeric($porcentaje)) {
            return null;
        }

        $descripcion = $valor['descripcion'] ?? null;
        $vigenteHasta = $valor['vigente_hasta'] ?? null;
        $promocion = $valor['promocion'] ?? null;
        $condiciones = $valor['condiciones'] ?? [];

        $coleccionCondiciones = collect(is_array($condiciones) ? $condiciones : [])
            ->filter(fn (mixed $condicion): bool => is_string($condicion))
            ->values();

        return [
            'id' => (int) $id,
            'nombre' => $nombre,
            'porcentaje' => (float) $porcentaje,
            'descripcion' => is_string($descripcion) ? $descripcion : null,
            'vigente_hasta' => is_string($vigenteHasta) ? $vigenteHasta : null,
            'promocion' => is_string($promocion) ? $promocion : null,
            'condiciones' => $coleccionCondiciones,
        ];
    }
}
