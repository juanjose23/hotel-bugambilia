import { router } from '@inertiajs/react';
import { CATEGORIA_TODAS_PROMOCIONES } from '../constants';
import type { ReservaPromocionRespuesta } from '../interfaces';
import type { PromocionFiltrosValues } from '../schemas/promocionFiltrosSchema';
import type { ReservarPromocionValues } from '../schemas/reservarPromocionSchema';

export function navegarCatalogoPromociones(
    filtros: PromocionFiltrosValues,
): Promise<void> {
    const parametros: Record<string, string> = {};

    if (
        filtros.categoria &&
        filtros.categoria !== CATEGORIA_TODAS_PROMOCIONES
    ) {
        parametros['categoria'] = filtros.categoria;
    }

    if (filtros.buscar.trim()) {
        parametros['buscar'] = filtros.buscar.trim();
    }

    return new Promise<void>((resolve) => {
        router.get('/promociones', parametros, {
            preserveScroll: true,
            replace: true,
            onCancel: resolve,
            onFinish: () => resolve(),
        });
    });
}

export class ErrorReservaPromocion extends Error {
    public readonly campos: Record<string, string[]>;

    constructor(mensaje: string, campos: Record<string, string[]> = {}) {
        super(mensaje);
        this.name = 'ErrorReservaPromocion';
        this.campos = campos;
    }
}

type ReservaPromocionPayload = Omit<
    ReservarPromocionValues,
    'fecha_check_out'
> & {
    fecha_check_out: string | null;
    beneficio_anticipo_id?: number;
};

export async function enviarReservaPromocion(
    codigoPromocion: string,
    datos: ReservaPromocionPayload,
): Promise<ReservaPromocionRespuesta> {
    let response: Response;

    try {
        response = await fetch(
            `/promociones/${encodeURIComponent(codigoPromocion)}/reservar`,
            {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN':
                        document.querySelector<HTMLMetaElement>(
                            'meta[name="csrf-token"]',
                        )?.content ?? '',
                },
                body: JSON.stringify(datos),
            },
        );
    } catch {
        throw new ErrorReservaPromocion(
            'No pudimos conectar con el hotel. Revisa tu conexión e inténtalo de nuevo.',
        );
    }

    const resultado = ((await response.json().catch(() => ({}))) ??
        {}) as ReservaPromocionRespuesta;

    if (!response.ok) {
        const primerError = Object.values(resultado.errors ?? {})[0]?.[0];

        throw new ErrorReservaPromocion(
            primerError ??
                resultado.message ??
                'No se pudo registrar la reserva.',
            resultado.errors,
        );
    }

    return resultado;
}
