import { router } from '@inertiajs/react';

export function cancelarReservaAction(
    reservaId: number,
    codigoReserva?: string,
    confirmMessage = '¿Estás seguro de que deseas cancelar tu reserva?',
): void {
    if (typeof window !== 'undefined' && !window.confirm(confirmMessage)) {
        return;
    }

    router.post(
        `/reservas/${reservaId}/cancelar`,
        {
            codigo: codigoReserva,
        },
        {
            preserveScroll: true,
        },
    );
}
