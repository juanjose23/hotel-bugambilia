<?php

declare(strict_types=1);

namespace App\Http\Controllers\Reservas;

use App\Actions\Reservas\GuardarTelefonoDeCuenta;
use App\Actions\Voucher\GenerarVoucherPDF;
use App\BusinessLogic\Reservas\Data\CancelarReservaHabitacionData;
use App\BusinessLogic\Reservas\Data\ReservaPasarelaResultado;
use App\Enums\Reservas\EstadoReserva;
use App\Exceptions\StripeApiException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Reservas\CrearReservaRequest;
use App\Interactors\Reservas\Gestion\CancelarReserva;
use App\Interactors\Reservas\Gestion\CrearReserva;
use App\Interactors\Reservas\Gestion\ResolverClienteDeCuenta;
use App\Repository\Models\Reservas\Reserva;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class ReservaController extends Controller
{
    public function __construct(
        private readonly CrearReserva $crearReserva,
        private readonly CancelarReserva $cancelarReserva,
    ) {}

    public function crear(CrearReservaRequest $request, ResolverClienteDeCuenta $resolverCliente, GuardarTelefonoDeCuenta $guardarTelefono): JsonResponse|RedirectResponse
    {
        $datos = $request->validated();
        $guardarTelefono->ejecutar($request->user(), $datos['telefono_cliente'] ?? null);
        $datos['origen_pago_reserva'] = 'publico';

        if ($request->routeIs('espacios.reservas.crear', 'servicios.reservas.crear')) {
            $esServicio = $request->routeIs('servicios.reservas.crear');
            $datos['tipo_reserva'] = $esServicio ? 'servicio' : 'restaurante';
            $datos[$esServicio ? 'reserva_servicio_publica' : 'reserva_evento_publica'] = true;
            $datos['tipo_pago_reserva'] = $esServicio && ($datos['tipo_pago_reserva'] ?? null) === 'abono_50'
                ? 'abono_50'
                : 'pago_completo';
            $datos['canal_pago_reserva'] = 'stripe';
        }
        $servicios = is_array($datos['servicios_adicionales'] ?? null) ? $datos['servicios_adicionales'] : [];
        $espacios = is_array($datos['espacios_adicionales'] ?? null) ? $datos['espacios_adicionales'] : [];

        try {
            $resultado = $this->crearReserva->prepararConPasarela(
                datos: $datos,
                serviciosAdicionales: $servicios,
                espaciosAdicionales: $espacios,
                clienteId: $resolverCliente->ejecutar($request->user())?->id,
            );
            $reserva = $resultado->reserva;

            if ($request->expectsJson()) {
                return $this->construirRespuestaJson($resultado);
            }

            $destino = $this->resolverDestinoRedirect($resultado);

            if ($destino === null) {
                return back()->withErrors(['error' => 'Debes completar el pago para confirmar la reserva.']);
            }

            $codigo = $reserva->codigo_reserva;

            return redirect($destino)
                ->with('exito', "Reserva creada correctamente. Código de confirmación: {$codigo}.");
        } catch (StripeApiException $exception) {
            report($exception);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'No se pudo conectar con Stripe. No se creo la reserva.',
                    'error' => 'stripe_api_error',
                    'details' => app()->hasDebugModeEnabled() ? $exception->details() : null,
                ], 502);
            }

            return back()->withErrors(['error' => 'No se pudo procesar el pago con Stripe. Intente nuevamente.']);
        } catch (DomainException|InvalidArgumentException $exception) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $exception->getMessage()], 422);
            }

            return back()->withErrors(['error' => $exception->getMessage()]);
        }
    }

    /**
     * Construye la respuesta JSON con los datos de la reserva y Stripe.
     */
    private function construirRespuestaJson(ReservaPasarelaResultado $resultado): JsonResponse
    {
        $stripePago = $resultado->stripePago;

        $stripeData = $stripePago !== null ? [
            'payment_intent_id' => $stripePago['payment_intent_id'],
            'client_secret' => $stripePago['client_secret'],
            'publishable_key' => $stripePago['publishable_key'],
            'transaccion_id' => $stripePago['transaccion']->id,
            'monto' => $stripePago['monto'],
            'moneda' => $stripePago['moneda'],
        ] : null;

        if ($resultado->requierePagoStripe) {
            return response()->json([
                'message' => 'Reserva preparada. Completa el pago para confirmarla.',
                'reserva' => null,
                'requiere_pago_stripe' => true,
                'stripe_pago' => $stripeData,
            ]);
        }

        $reserva = $resultado->reserva;

        return response()->json([
            'message' => "Reserva creada correctamente. Código de confirmación: {$reserva->codigo_reserva}.",
            'reserva' => [
                'id' => $reserva->id,
                'codigo_reserva' => $reserva->codigo_reserva,
                'tipo_pago' => $reserva->tipo_pago->value,
                'estado' => strtolower($reserva->estado->name),
            ],
            'requiere_pago_stripe' => false,
            'stripe_pago' => null,
        ]);
    }

    /**
     * Resuelve la URL de destino para el redirect post-creación.
     */
    private function resolverDestinoRedirect(ReservaPasarelaResultado $resultado): ?string
    {
        if ($resultado->requierePagoStripe) {
            return null;
        }

        $reserva = $resultado->reserva;

        return route('portal.reservas.show', ['id' => $reserva->id, 'codigo' => $reserva->codigo_reserva]);
    }

    public function cancelar(Request $request, Reserva $reserva): RedirectResponse|JsonResponse
    {
        $codigoParam = $request->string('codigo')->toString();
        $esValidoPorCodigo = $codigoParam !== '' && $codigoParam === $reserva->codigo_reserva;
        $usuario = $request->user();
        $esAutorizadoUsuario = $usuario !== null && ($usuario->can('cancel', $reserva) || $usuario->is_admin);

        if (! $esValidoPorCodigo && ! $esAutorizadoUsuario) {
            $this->authorize('cancel', $reserva);
        }

        try {
            $resultado = $this->cancelarReserva->ejecutar(new CancelarReservaHabitacionData(
                reservaId: $reserva->id,
                motivo: $request->string('motivo')->toString() ?: 'Reserva cancelada por el cliente',
                usuarioId: $request->user()?->id,
            ));
        } catch (DomainException $exception) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $exception->getMessage()], 422);
            }

            return back()->withErrors(['error' => $exception->getMessage()]);
        }

        $mensaje = $resultado['reembolso_pendiente_administracion']
            ? 'Tu reserva fue cancelada. El reembolso quedó registrado para revisión administrativa.'
            : 'La reserva ha sido cancelada y el reembolso correspondiente fue enviado a tu tarjeta.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $mensaje,
                'codigo_reserva' => $resultado['reserva']->codigo_reserva,
                'estado' => $resultado['reserva']->estado->value,
                'reembolso' => [
                    'pendiente_administracion' => $resultado['reembolso_pendiente_administracion'],
                    'intentos_stripe' => $resultado['intentos_stripe'],
                ],
            ]);
        }

        return back()->with('exito', $mensaje);
    }

    public function voucher(Request $request, Reserva $reserva, GenerarVoucherPDF $action): StreamedResponse
    {
        $codigoParam = $request->string('codigo')->toString();
        $esValidoPorCodigo = $codigoParam !== '' && $codigoParam === $reserva->codigo_reserva;
        $usuario = $request->user();
        $esAutorizadoUsuario = $usuario !== null && $usuario->can('view', $reserva);

        if (! $esValidoPorCodigo && ! $esAutorizadoUsuario) {
            $this->authorize('view', $reserva);
        }

        abort_if(in_array($reserva->estado, [
            EstadoReserva::CANCELADA,
            EstadoReserva::NO_SHOW,
        ], true), 404);

        return $action->ejecutar($reserva);
    }
}
