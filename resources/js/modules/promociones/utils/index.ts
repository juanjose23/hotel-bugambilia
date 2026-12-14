import { IMAGEN_PROMOCION_DEFECTO } from '../constants';
import type {
    PromocionIncluidoVista,
    PromocionItem,
    PromocionPrecioVista,
} from '../interfaces';

export function normalizarTextoPromocion(valor: string): string {
    return valor
        .normalize('NFD')
        .replace(/\p{Diacritic}/gu, '')
        .toLowerCase()
        .trim();
}

export function formatearPrecioPromocion(
    monto: number,
    moneda: string,
): string {
    const seguro = Number.isFinite(monto) ? monto : 0;
    const tieneDecimales = !Number.isInteger(seguro);

    return `${moneda} ${seguro.toLocaleString('es-NI', {
        minimumFractionDigits: tieneDecimales ? 2 : 0,
        maximumFractionDigits: tieneDecimales ? 2 : 0,
    })}`;
}

export function formatearFechaPromocion(fecha?: string): string | null {
    if (!fecha) {
        return null;
    }

    const [anio, mes, dia] = fecha.split('-').map(Number);

    if (!anio || !mes || !dia) {
        return null;
    }

    const valor = new Date(anio, mes - 1, dia);

    if (Number.isNaN(valor.getTime())) {
        return null;
    }

    return new Intl.DateTimeFormat('es-NI', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    }).format(valor);
}

export function formatearVigenciaPromocion(
    promocion: PromocionItem,
): string | null {
    const fin = formatearFechaPromocion(promocion.fecha_fin);

    if (fin) {
        return `Vigente hasta el ${fin}`;
    }

    const inicio = formatearFechaPromocion(promocion.fecha_inicio);

    return inicio ? `Disponible desde el ${inicio}` : null;
}

export function obtenerTextoDescuentoPromocion(
    promocion: PromocionItem,
): string | null {
    const porcentaje = Number(promocion.descuento_porcentaje ?? 0);

    if (porcentaje > 0) {
        return `Ahorra ${Math.round(porcentaje)}%`;
    }

    const monto = Number(promocion.descuento_monto ?? 0);

    if (monto > 0) {
        return `Ahorra ${formatearPrecioPromocion(monto, promocion.moneda)}`;
    }

    return null;
}

export function obtenerPrecioPromocion(
    promocion: PromocionItem,
): PromocionPrecioVista {
    const original = Number(promocion.precio_original ?? 0);

    if (original > 0) {
        return {
            principal: formatearPrecioPromocion(
                promocion.precio_final,
                promocion.moneda,
            ),
            secundaria: 'por paquete',
            original:
                original > promocion.precio_final
                    ? formatearPrecioPromocion(original, promocion.moneda)
                    : undefined,
        };
    }

    const porcentaje = Number(promocion.descuento_porcentaje ?? 0);

    if (porcentaje > 0) {
        return {
            principal: `${Math.round(porcentaje)}% de descuento`,
            secundaria: 'sobre la tarifa vigente',
        };
    }

    const monto = Number(promocion.descuento_monto ?? 0);

    if (monto > 0) {
        return {
            principal: `${formatearPrecioPromocion(monto, promocion.moneda)} de descuento`,
            secundaria: 'sobre la tarifa vigente',
        };
    }

    return {
        principal: 'Precio según disponibilidad',
        secundaria: 'confírmalo al elegir tus fechas',
    };
}

export function obtenerIncluidosPromocion(
    promocion: PromocionItem,
): PromocionIncluidoVista[] {
    const recursos = (promocion.items ?? [])
        .filter((item) => item.incluido && item.nombre)
        .map((item) => ({
            id: `recurso-${item.id}`,
            nombre: item.nombre ?? item.tipo,
        }));
    const beneficios = (promocion.beneficios ?? []).map((beneficio) => ({
        id: `beneficio-${beneficio.id}`,
        nombre: beneficio.titulo,
        descripcion: beneficio.descripcion,
    }));

    return [...recursos, ...beneficios];
}

export function obtenerImagenPromocion(promocion: PromocionItem): string {
    return promocion.imagen || IMAGEN_PROMOCION_DEFECTO;
}

export function obtenerGaleriaPromocion(promocion: PromocionItem): string[] {
    const galeria = (promocion.imagenes ?? []).filter(
        (imagen) => imagen.trim() !== '',
    );

    return galeria.length > 0 ? galeria : [obtenerImagenPromocion(promocion)];
}

export function obtenerUrlReservaPromocion(promocion: PromocionItem): string {
    return (
        promocion.url_reserva ??
        `/promociones/${encodeURIComponent(promocion.codigo)}/reservar`
    );
}

export function obtenerUrlDetallePromocion(promocion: PromocionItem): string {
    if (promocion.url_detalle) {
        return promocion.url_detalle;
    }

    const codigo = promocion.codigo ?? promocion.id;

    return `/promociones/${encodeURIComponent(String(codigo))}`;
}

export function etiquetaTipoRecursoPromocion(tipo: string): string {
    const etiqueta = tipo.trim().toLowerCase().replaceAll('_', ' ');

    return etiqueta
        ? etiqueta.charAt(0).toUpperCase() + etiqueta.slice(1)
        : 'Recurso';
}
