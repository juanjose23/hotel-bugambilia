<?php

declare(strict_types=1);

namespace App\Interactors\Reservas\Gestion;

use App\Enums\Reservas\EstadoReserva;
use App\Notifications\Reservas\NotificadorReservas;
use App\Repository\Queries\Reservas\ObtenerDestinatariosRecordatorioReservaQuery;
use App\Repository\Queries\Reservas\ObtenerReservaBloqueadaQuery;
use App\Repository\Queries\Reservas\ObtenerReservasPendientesExpiradasQuery;
use Illuminate\Support\Facades\DB;

final readonly class LimpiarReservasNoConfirmadas
{
    public function __construct(
        private CancelarReserva $cancelarReserva,
        private ObtenerDestinatariosRecordatorioReservaQuery $obtenerDestinatarios,
        private NotificadorReservas $notificador,
        private ObtenerReservasPendientesExpiradasQuery $pendientesExpiradas,
        private ObtenerReservaBloqueadaQuery $obtenerReservaBloqueada,
    ) {}

    public function ejecutar(): int
    {
        $hoy = now()->startOfDay();

        $pendientesExpiradas = $this->pendientesExpiradas->ejecutar($hoy, now());

        $procesadas = 0;

        foreach ($pendientesExpiradas as $reserva) {
            $procesadas += (int) DB::transaction(function () use ($reserva): bool {
                $reserva = $this->obtenerReservaBloqueada->ejecutar($reserva->id);
                if ($reserva->estado !== EstadoReserva::PENDIENTE) {
                    return false;
                }

                $this->cancelarReserva->ejecutar($reserva, null, 'Cancelación automática por tiempo de confirmación expirado');

                $usuarios = $this->obtenerDestinatarios->ejecutar($reserva);
                if ($usuarios->isNotEmpty()) {
                    $this->notificador->reservaNoConfirmadaExpirada($reserva, $usuarios);
                }

                return true;
            });
        }

        return $procesadas;
    }
}
