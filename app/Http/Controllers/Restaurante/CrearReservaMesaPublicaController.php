<?php

declare(strict_types=1);

namespace App\Http\Controllers\Restaurante;

use App\Actions\Reservas\GuardarTelefonoDeCuenta;
use App\Http\Controllers\Controller;
use App\Http\Requests\Restaurante\CrearReservaMesaPublicaRequest;
use App\Interactors\Restaurante\Mesas\CrearReservaMesaPublica;
use DomainException;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;

final class CrearReservaMesaPublicaController extends Controller
{
    public function __invoke(
        CrearReservaMesaPublicaRequest $request,
        CrearReservaMesaPublica $interactor,
        GuardarTelefonoDeCuenta $guardarTelefono,
    ): JsonResponse {
        $validated = $request->validated();
        $guardarTelefono->ejecutar($request->user(), $validated['telefono_cliente'] ?? null);

        try {
            /** @var array{nombre_cliente: string, telefono_cliente: string, email_cliente?: ?string, fecha: string, hora: string, duracion_horas?: ?int, adultos: int, espacio_id?: ?int, tipo_pago_reserva?: ?string, canal_pago_reserva?: ?string, promocion_id?: ?int, items_preorden?: array<int, array{plato_id: int, cantidad: int, observaciones?: ?string}>, notas?: ?string} $validated */
            $resultado = $interactor->ejecutar($validated);

            return response()->json($resultado, 201);
        } catch (DomainException|InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
