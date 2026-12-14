<?php

declare(strict_types=1);

namespace App\Http\Controllers\WebServices\Stripe;

use App\BusinessLogic\Facturacion\Stripe\VerificarFirmaWebhookStripe;
use App\Enums\Facturacion\EventoWebhookStripe;
use App\Exceptions\StripeApiException;
use App\Http\Controllers\Controller;
use App\Http\Requests\WebServices\Stripe\ConfirmarPagoStripeClienteRequest;
use App\Http\Requests\WebServices\Stripe\CrearIntentoPagoStripeRequest;
use App\Interactors\Facturacion\Stripe\ConfirmarPagoStripe;
use App\Interactors\Facturacion\Stripe\CrearIntentoPagoStripe;
use App\Interactors\Facturacion\Stripe\MarcarPagoStripeFallido;
use App\Interactors\Facturacion\Stripe\ProcesarReembolsoStripeWebhook;
use App\Interactors\Facturacion\Stripe\ResolverReservaPagoStripe;
use App\Interactors\Reservas\Gestion\CancelarReservaPorPagoFallido;
use App\Interactors\Reservas\Gestion\FinalizarReservaPasarela;
use App\Interactors\Restaurante\Pedidos\AplicarPagoPedidoStripe;
use App\Repository\Queries\Facturacion\ObtenerTransaccionPorReferenciaQuery;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

final class StripeReservaPaymentController extends Controller
{
    public function crearIntento(
        CrearIntentoPagoStripeRequest $request,
        CrearIntentoPagoStripe $crearIntentoPago,
        ResolverReservaPagoStripe $resolverReserva,
    ): JsonResponse {
        /** @var array{reserva_id: int, codigo_reserva: string, monto?: float|int|string|null} $datos */
        $datos = $request->validated();

        $reserva = $resolverReserva->ejecutar(
            reservaId: (int) $datos['reserva_id'],
            codigoReserva: (string) $datos['codigo_reserva'],
        );

        $monto = isset($datos['monto']) && is_numeric($datos['monto']) ? (float) $datos['monto'] : null;

        try {
            $resultado = $crearIntentoPago->ejecutarParaReserva($reserva, $monto);
        } catch (StripeApiException $exception) {
            report($exception);

            return response()->json([
                'message' => 'No se pudo conectar con Stripe. Intente nuevamente.',
                'error' => 'stripe_api_error',
                'details' => $exception->details(),
                'debug' => app()->hasDebugModeEnabled()
                    ? [
                        'exception' => $exception::class,
                        'code' => $exception->getCode(),
                        'file' => $exception->getFile(),
                        'line' => $exception->getLine(),
                    ]
                    : null,
            ], 502);
        } catch (DomainException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => app()->hasDebugModeEnabled()
                    ? $exception->getMessage()
                    : 'No se pudo preparar la conexion con Stripe.',
            ], 500);
        }

        return response()->json([
            'client_secret' => $resultado['client_secret'],
            'publishable_key' => $resultado['publishable_key'],
            'transaccion_id' => $resultado['transaccion']->id,
            'monto' => $resultado['monto'],
            'moneda' => $resultado['moneda'],
        ]);
    }

    public function confirmarCliente(
        ConfirmarPagoStripeClienteRequest $request,
        ConfirmarPagoStripe $confirmarPago,
    ): JsonResponse {
        /** @var array{reserva_id: int, codigo_reserva: string, payment_intent_id: string} $datos */
        $datos = $request->validated();

        try {
            $transaccion = $confirmarPago->ejecutarParaCliente(
                reservaId: (int) $datos['reserva_id'],
                codigoReserva: (string) $datos['codigo_reserva'],
                paymentIntentId: (string) $datos['payment_intent_id'],
            );
        } catch (StripeApiException $exception) {
            report($exception);

            return response()->json([
                'message' => 'No se pudo confirmar el pago con Stripe. Intente nuevamente.',
                'error' => 'stripe_api_error',
                'details' => app()->hasDebugModeEnabled() ? $exception->details() : null,
            ], 502);
        } catch (DomainException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        $transaccion->loadMissing('reserva', 'cuenta', 'pagoCuenta', 'conciliacion');

        return response()->json([
            'message' => 'Pago confirmado y abonado a la cuenta.',
            'payment_intent' => $datos['payment_intent_id'],
            'lifecycle' => [
                'transaccion_id' => $transaccion->id,
                'transaccion_estado' => $transaccion->estado->getLabel(),
                'cuenta_id' => $transaccion->cuenta?->id,
                'numero_cuenta' => $transaccion->cuenta?->numero_cuenta,
                'pago_cuenta_id' => $transaccion->pagoCuenta?->id,
                'reserva_id' => $transaccion->reserva?->id,
                'codigo_reserva' => $transaccion->reserva?->codigo_reserva,
                'estado_reserva' => $transaccion->reserva?->estado?->getLabel(),
                'total_reserva' => $transaccion->reserva?->total,
                'total_pagado_reserva' => $transaccion->reserva?->total_pagado,
                'saldo_reserva' => $transaccion->reserva?->saldo,
                'conciliacion_estado' => $transaccion->conciliacion?->estado?->getLabel(),
            ],
        ]);
    }

    public function finalizarReserva(
        Request $request,
        FinalizarReservaPasarela $finalizarReserva,
    ): JsonResponse {
        /** @var array{payment_intent_id: string} $datos */
        $datos = $request->validate([
            'payment_intent_id' => ['required', 'string', 'max:255'],
        ]);

        try {
            $reserva = $finalizarReserva->ejecutar((string) $datos['payment_intent_id']);
        } catch (StripeApiException $exception) {
            report($exception);

            return response()->json([
                'message' => 'No se pudo verificar el pago con Stripe. Intente nuevamente.',
                'error' => 'stripe_api_error',
                'details' => app()->hasDebugModeEnabled() ? $exception->details() : null,
            ], 502);
        } catch (DomainException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => app()->hasDebugModeEnabled()
                    ? $exception->getMessage()
                    : 'No se pudo completar la reserva.',
            ], 500);
        }

        $reserva->loadMissing('habitacion');

        return response()->json([
            'message' => "Reserva {$reserva->codigo_reserva} confirmada correctamente.",
            'reserva' => [
                'id' => $reserva->id,
                'codigo_reserva' => $reserva->codigo_reserva,
                'tipo_pago' => $reserva->tipo_pago->value,
                'estado' => $reserva->estado->value,
                'total' => (float) $reserva->total,
                'total_pagado' => (float) $reserva->total_pagado,
                'saldo' => (float) $reserva->saldo,
                'fecha_check_in' => $reserva->fecha_check_in?->format('Y-m-d'),
                'fecha_check_out' => $reserva->fecha_check_out?->format('Y-m-d'),
                'habitacion_nombre' => $reserva->habitacion?->nombre,
            ],
        ]);
    }

    public function webhook(
        Request $request,
        VerificarFirmaWebhookStripe $verificarFirma,
        ConfirmarPagoStripe $confirmarPago,
        MarcarPagoStripeFallido $marcarPagoFallido,
        ProcesarReembolsoStripeWebhook $procesarReembolso,
        CancelarReservaPorPagoFallido $cancelarPorPagoFallido,
        AplicarPagoPedidoStripe $aplicarPagoPedido,
        FinalizarReservaPasarela $finalizarReserva,
        ObtenerTransaccionPorReferenciaQuery $transacciones,
    ): JsonResponse {
        $payload = $request->getContent();
        $webhookSecret = config('services.stripe.webhook_secret');
        $webhookSecret = is_string($webhookSecret) ? $webhookSecret : null;

        try {
            $verificarFirma->verificar(
                payload: $payload,
                firma: $request->header('Stripe-Signature'),
                secret: $webhookSecret,
            );
        } catch (DomainException $exception) {
            return response()->json(['message' => $exception->getMessage()], 400);
        }

        $evento = json_decode($payload, true);

        if (! is_array($evento)) {
            return response()->json(['message' => 'Webhook de Stripe invalido.'], 400);
        }

        $eventType = is_string($evento['type'] ?? null) ? $evento['type'] : '';
        $tipoEvento = EventoWebhookStripe::tryFrom($eventType);
        $data = $evento['data'] ?? null;
        $object = is_array($data) ? ($data['object'] ?? null) : null;

        if ($tipoEvento?->esDeReembolso() === true) {
            $transaccion = $procesarReembolso->ejecutar($evento);

            return response()->json([
                'received' => true,
                'event' => $eventType,
                'reembolsada' => $transaccion !== null,
                'transaccion_id' => $transaccion?->id,
            ]);
        }

        $paymentIntentId = is_array($object)
            ? ($object['payment_intent'] ?? $object['id'] ?? null)
            : null;

        if (! is_string($paymentIntentId)) {
            return response()->json(['message' => 'PaymentIntent no encontrado en webhook.'], 400);
        }

        if ($tipoEvento !== EventoWebhookStripe::PaymentIntentSucceeded) {
            if ($tipoEvento?->esDeFallo() === true) {
                $transaccion = $marcarPagoFallido->ejecutar($paymentIntentId, $evento);

                if ($transaccion !== null) {
                    $cancelarPorPagoFallido->ejecutar($transaccion);
                }
            }

            return response()->json([
                'received' => true,
                'event' => $eventType,
                'payment_intent' => $paymentIntentId,
            ]);
        }

        try {
            $registrada = $transacciones->ejecutar($paymentIntentId);
            $pedidoId = $registrada?->request_payload['pedido_id'] ?? null;

            $esBorradorReserva = ! is_numeric($pedidoId)
                && $registrada !== null
                && $registrada->reserva_id === null
                && ($registrada->request_payload['tipo_flujo'] ?? null) === 'reserva';

            if ($esBorradorReserva) {
                $finalizarReserva->ejecutar($paymentIntentId);
                $transaccion = $transacciones->ejecutar($paymentIntentId);
            } elseif (is_numeric($pedidoId)) {
                $transaccion = $aplicarPagoPedido->ejecutar((int) $pedidoId, $paymentIntentId, $object, $evento);
            } else {
                $transaccion = $confirmarPago->ejecutarParaReserva($paymentIntentId, $evento);
            }

            if ($transaccion === null) {
                return response()->json(['message' => 'No se encontró la transacción del pago.'], 404);
            }
        } catch (DomainException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        $transaccion->loadMissing('reserva', 'cuenta', 'pagoCuenta', 'conciliacion');

        return response()->json([
            'received' => true,
            'event' => $eventType,
            'payment_intent' => $paymentIntentId,
            'lifecycle' => [
                'transaccion_id' => $transaccion->id,
                'transaccion_estado' => $transaccion->estado->getLabel(),
                'cuenta_id' => $transaccion->cuenta?->id,
                'numero_cuenta' => $transaccion->cuenta?->numero_cuenta,
                'pago_cuenta_id' => $transaccion->pagoCuenta?->id,
                'reserva_id' => $transaccion->reserva?->id,
                'codigo_reserva' => $transaccion->reserva?->codigo_reserva,
                'estado_reserva' => $transaccion->reserva?->estado?->getLabel(),
                'total_reserva' => $transaccion->reserva?->total,
                'total_pagado_reserva' => $transaccion->reserva?->total_pagado,
                'saldo_reserva' => $transaccion->reserva?->saldo,
                'conciliacion_estado' => $transaccion->conciliacion?->estado?->getLabel(),
            ],
        ]);
    }
}
