import { cancelarReservaAction } from '../actions';

interface UseCancelarReservaOptions {
    confirmMessage?: string;
}

const MENSAJE_DEFECTO = '¿Estás seguro de que deseas cancelar tu reserva?';

export const useCancelarReserva = ({
    confirmMessage = MENSAJE_DEFECTO,
}: UseCancelarReservaOptions = {}) => {
    const cancelarReserva = (reservaId: number, codigoReserva?: string) => {
        cancelarReservaAction(reservaId, codigoReserva, confirmMessage);
    };

    return { cancelarReserva };
};

export default useCancelarReserva;
