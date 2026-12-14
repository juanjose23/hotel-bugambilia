import { enviarReserva } from '@/modules/reservas/services/reservasService';
import type { DatosServicio } from '../dtos';

export function crearReservaServicio(
    datos: DatosServicio & { servicio_id: number },
) {
    return enviarReserva('/servicios/reservas', datos);
}
