import { construirEnlaceWhatsApp, formatearMoneda } from '@/modules/shared/mappers';
import type { HabitacionReservaFormValues } from '../schemas/habitacionReservaSchema';
import type { HabitacionDetalleData } from '../types';
import type { HabitacionEspecificacionRow } from '../interfaces';

export function mapearEspecificacionesHabitacion(
    room: HabitacionDetalleData,
): HabitacionEspecificacionRow[] {
    const filas: HabitacionEspecificacionRow[] = [];

    if (room.capacidad) {
        filas.push({
            id: 'cap-base',
            concepto: 'Capacidad estándar',
            detalle: `Hasta ${room.capacidad} huéspedes${room.adultos ? ` (${room.adultos} adultos${room.ninos ? `, ${room.ninos} niños` : ''})` : ''}`,
            categoria: 'Alojamiento',
            incluido: true,
        });
    }

    if (room.medidas) {
        filas.push({
            id: 'medidas',
            concepto: 'Superficie',
            detalle: room.medidas,
            categoria: 'Alojamiento',
            incluido: true,
        });
    }

    for (const servicio of room.serviciosIncluidos ?? []) {
        filas.push({
            id: `srv-${servicio.nombre}`,
            concepto: servicio.nombre,
            detalle: servicio.descripcion || 'Servicio incluido en tarifa',
            categoria: 'Servicios',
            incluido: servicio.incluido,
        });
    }

    for (const eq of room.equipamiento ?? []) {
        const nombre = typeof eq === 'string' ? eq : eq.nombre;
        const categoria =
            typeof eq === 'string' ? 'Equipamiento' : eq.categoria || 'Equipamiento';
        const cantidad = typeof eq === 'string' ? undefined : eq.cantidad;

        filas.push({
            id: `eq-${nombre}`,
            concepto: nombre,
            detalle: cantidad ? `Cantidad: ${cantidad}` : 'Disponible en la suite',
            categoria,
            incluido: true,
        });
    }

    return filas;
}

export function mapearMensajeWhatsAppHabitacion(
    room: HabitacionDetalleData,
    data: HabitacionReservaFormValues,
    noches: number,
    totalEstimado: number,
    telefonoWhatsApp: string,
): string | null {
    const moneda = room.moneda || 'C$';
    const mensaje =
        `Hola Hotel Bugambilias.\n\n` +
        `Deseo consultar disponibilidad para:\n` +
        `Habitación: ${room.nombre} (${room.categoria || 'Habitación'})\n` +
        `Llegada: ${data.check_in}\n` +
        `Salida: ${data.check_out}\n` +
        `Noches: ${noches}\n` +
        `Huéspedes: ${data.huespedes} personas\n` +
        `Total estimado: ${formatearMoneda(totalEstimado, moneda)}\n` +
        (data.notas ? `Notas: ${data.notas}\n` : '');

    return construirEnlaceWhatsApp(telefonoWhatsApp, mensaje);
}
