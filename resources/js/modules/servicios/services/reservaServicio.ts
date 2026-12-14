import { enviarReserva } from '@/modules/reservas/services/reservasService';
import type { DatosServicio } from '../dtos';

export function crearReservaServicio(
    datos: DatosServicio & {
        servicio_id: number;
        tipo_pago_reserva?: 'abono_50' | 'pago_completo';
        beneficio_anticipo_id?: number;
    },
) {
    return enviarReserva('/servicios/reservas', datos);
}
