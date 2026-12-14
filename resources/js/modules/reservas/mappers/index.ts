import type { ReservaDesgloseRow } from '../interfaces';
import type { ServicioAdicionalItem } from '../types';

export function mapearDesgloseReserva(params: {
    habitacionNombre: string;
    noches: number;
    subtotalHabitacion: number;
    serviciosDisponibles: ServicioAdicionalItem[];
    serviciosSeleccionados: { servicio_id: number; cantidad: number }[];
    montoDescuento: number;
}): ReservaDesgloseRow[] {
    const rows: ReservaDesgloseRow[] = [
        {
            id: 'habitacion',
            concepto: params.habitacionNombre,
            detalle: `${params.noches} ${params.noches === 1 ? 'noche' : 'noches'} de hospedaje`,
            cantidad: params.noches,
            importe: params.subtotalHabitacion,
        },
    ];

    for (const sel of params.serviciosSeleccionados) {
        const srv = params.serviciosDisponibles.find(
            (s) => s.id === sel.servicio_id,
        );

        if (!srv) {
            continue;
        }

        rows.push({
            id: `srv-${srv.id}`,
            concepto: srv.nombre,
            detalle: 'Servicio adicional seleccionado',
            cantidad: sel.cantidad,
            importe: Number(srv.precio) * sel.cantidad,
        });
    }

    if (params.montoDescuento > 0) {
        rows.push({
            id: 'descuento',
            concepto: 'Descuento por beneficio de perfil',
            detalle: 'Aplicado automáticamente',
            cantidad: 1,
            importe: params.montoDescuento,
            esDescuento: true,
        });
    }

    return rows;
}
