<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publico;

use App\Actions\Reservas\GuardarTelefonoDeCuenta;
use App\BusinessLogic\Promociones\AgendaPromocionMixta;
use App\Enums\Reservas\TipoPagoReserva;
use App\Http\Controllers\Controller;
use App\Http\Requests\Promociones\ReservarPromocionRequest;
use App\Interactors\Promociones\ReservarPromocionPublica;
use App\Interactors\Reservas\Gestion\ResolverClienteDeCuenta;
use App\Presenters\Promociones\PromocionPresenter;
use App\Repository\Queries\Promociones\ObtenerBeneficiosClienteElegiblesQuery;
use App\Repository\Queries\Promociones\ObtenerOpcionesReservaPromocionQuery;
use App\Repository\Queries\Reservas\ObtenerPromocionReservaQuery;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

final class ReservarPromocionController extends Controller
{
    public function show(
        string $promocion,
        ObtenerPromocionReservaQuery $promociones,
        ObtenerOpcionesReservaPromocionQuery $opciones,
        PromocionPresenter $presenter,
        ResolverClienteDeCuenta $resolverCliente,
        ObtenerBeneficiosClienteElegiblesQuery $obtenerBeneficios,
        AgendaPromocionMixta $agenda,
    ): Response {
        try {
            $oferta = $promociones->vigente($promocion, publica: true);
        } catch (InvalidArgumentException) {
            abort(404, 'La promoción ya no está disponible.');
        }

        $cliente = $resolverCliente->ejecutar(Auth::user());
        $porcentajeAnticipo = TipoPagoReserva::porcentajeAnticipoBase();
        $puedeCoordinarConHotel = false;
        $politicasPago = [];

        if ($cliente !== null) {
            $beneficios = $obtenerBeneficios->paraCliente($cliente);

            $puedeCoordinarConHotel = $cliente->puede_coordinar_pago_hotel;

            $politicasPago = $beneficios->map(fn ($b) => [
                'titulo' => $b->tipo->getLabel(),
                'descripcion' => $b->descripcion ?? 'Aplican términos generales.',
            ])->toArray();
        }

        $tarjetaDisponible = filled(config('services.stripe.key'))
            && filled(config('services.stripe.secret'))
            && filled(config('services.stripe.webhook_secret'));

        return Inertia::render('promociones/ReservarPromocion', [
            'promocion' => $presenter->presentar($oferta),
            'opciones' => $opciones->ejecutar($oferta),
            'componentesAgenda' => $agenda->etiquetas($oferta),
            'tarjeta_disponible' => $tarjetaDisponible,
            'porcentaje_anticipo' => $porcentajeAnticipo,
            'puede_coordinar_pago_hotel' => $puedeCoordinarConHotel,
            'politicas_pago' => $politicasPago,
        ]);
    }

    public function store(ReservarPromocionRequest $request, string $promocion, ReservarPromocionPublica $reservar, GuardarTelefonoDeCuenta $guardarTelefono): JsonResponse
    {
        try {
            $datos = $request->datosParaReserva();
            $guardarTelefono->ejecutar($request->user(), $datos['telefono_cliente']);
            $resultado = $reservar->ejecutar($promocion, $datos);
            if (! isset($resultado['url_pago'])) {
                $resultado['url_pago'] = route('reservas.pago', ['reserva' => $resultado['reserva_id'], 'codigo' => $resultado['codigo_reserva']]);
            }
            unset($resultado['stripe_pago']);

            return response()->json($resultado, 201);
        } catch (DomainException|InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
    }
}
