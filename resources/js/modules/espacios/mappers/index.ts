import type { CatalogFilterOption } from '@/modules/shared/interfaces';
import {
    construirEnlaceWhatsApp,
    formatearMoneda,
} from '@/modules/shared/mappers';
import type { EspacioCapacidadRow } from '../interfaces';
import type { EspacioReservaFormData } from '../schemas/espacioReservaSchema';
import type { EspacioItem, TipoEspacioOpcion } from '../types';

export function mapearTiposEspacioOpciones(
    tipos: TipoEspacioOpcion[],
): CatalogFilterOption[] {
    return [
        { value: 'TODOS', label: 'Todos los Espacios' },
        ...tipos.map((t) => ({ value: t.tipo, label: t.label })),
    ];
}

export function mapearCapacidadesEspacios(
    espacios: EspacioItem[],
): EspacioCapacidadRow[] {
    return espacios.map((e) => {
        const moneda = e.moneda || 'C$';
        let tarifaTexto = 'A cotizar';

        if (e.precio_por_hora) {
            tarifaTexto = `${formatearMoneda(e.precio_por_hora, moneda)} / hora`;
        } else if (e.precio_base) {
            tarifaTexto = `${formatearMoneda(e.precio_base, moneda)} / evento`;
        } else if (e.precio) {
            tarifaTexto = formatearMoneda(e.precio, moneda);
        }

        return {
            id: e.id,
            slug: e.slug || String(e.id),
            nombre: e.nombre,
            tipo: e.tipo_label || e.tipo,
            capacidad: e.capacidad ?? 0,
            tarifaTexto,
            ubicacion: e.ubicacion || 'Hotel Bugambilias',
            esRestaurante: Boolean(e.es_restaurante),
        };
    });
}

export function mapearMensajeCotizacionEspacio(
    space: Pick<EspacioItem, 'nombre'>,
    data: EspacioReservaFormData,
    telefonoEventos: string | null | undefined,
): string | null {
    const mensaje =
        `Solicitud de Reserva de Espacio - Hotel Bugambilias\n\n` +
        `Espacio: ${space.nombre}\n` +
        `Tipo de Evento: ${data.tipo_evento}\n` +
        `Nombre del Solicitante: ${data.nombre}\n` +
        `Correo: ${data.email}\n` +
        `Teléfono: ${data.telefono}\n` +
        `Fecha: ${data.fecha}\n` +
        `Horario: ${data.hora_inicio} a ${data.hora_fin}\n` +
        `Asistentes: ${data.asistentes}\n` +
        `Catering: ${data.requiere_catering ? 'Sí' : 'No'}\n` +
        (data.notas ? `Notas: ${data.notas}\n` : '');

    return construirEnlaceWhatsApp(telefonoEventos, mensaje);
}
