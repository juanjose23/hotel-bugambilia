import type { CrearReservaFormValues } from '../schemas/crearReservaSchema';
import type { ReservaCreadaResponse, StripePaymentData } from '../types';

export interface CrearReservaApiResponse {
    reserva: ReservaCreadaResponse | null;
    requiere_pago_stripe?: boolean;
    stripe_pago?: StripePaymentData | null;
    message?: string;
}

export interface ConfirmarPagoApiResponse {
    message: string;
    lifecycle: {
        estado_reserva: string | null;
        saldo_reserva: string | number | null;
    };
}

export interface FinalizarReservaApiResponse {
    message?: string;
    reserva: ReservaCreadaResponse;
}

const obtenerCsrfToken = (): string => {
    return (
        (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)
            ?.content || ''
    );
};

export async function enviarReserva(
    url: string,
    payload: object,
): Promise<CrearReservaApiResponse> {
    const response = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': obtenerCsrfToken(),
        },
        body: JSON.stringify(payload),
    });

    const result = await response.json();

    if (!response.ok) {
        const primerError = Object.values<string[]>(
            result.errors ?? {},
        )[0]?.[0];
        throw new Error(
            primerError || result.message || 'Error al procesar la reserva.',
        );
    }

    return result;
}

interface DatosReservaEspacio {
    espacio_id: number;
    nombre_cliente: string;
    email_cliente: string;
    telefono_cliente: string;
    fecha_check_in: string;
    hora_reserva: string;
    hora_fin: string;
    adultos: number;
    notas: string;
}

export const reservasService = {
    crearReserva(payload: CrearReservaFormValues) {
        return enviarReserva('/reservas', payload);
    },

    crearReservaEspacio(payload: DatosReservaEspacio) {
        return enviarReserva('/espacios/reservas', payload);
    },

    async obtenerIntentoPago(payload: {
        reserva_id: number;
        codigo_reserva: string;
        monto?: number;
    }): Promise<StripePaymentData> {
        const response = await fetch('/pagos/stripe/reservas/intento', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': obtenerCsrfToken(),
            },
            body: JSON.stringify(payload),
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Error al conectar con Stripe.');
        }

        return data;
    },

    async confirmarPagoStripe(payload: {
        reserva_id: number;
        codigo_reserva: string;
        payment_intent_id: string;
    }): Promise<ConfirmarPagoApiResponse> {
        const response = await fetch('/pagos/stripe/reservas/confirmar', {
            signal: AbortSignal.timeout(30_000),
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': obtenerCsrfToken(),
            },
            body: JSON.stringify(payload),
        });

        const res = await response.json();

        if (!response.ok) {
            throw new Error(
                res.message || 'Error al confirmar el pago en el servidor.',
            );
        }

        return res;
    },

    async finalizarReservaPago(payload: {
        payment_intent_id: string;
    }): Promise<FinalizarReservaApiResponse> {
        const response = await fetch('/pagos/stripe/reservas/finalizar', {
            signal: AbortSignal.timeout(30_000),
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': obtenerCsrfToken(),
            },
            body: JSON.stringify(payload),
        });

        const res = await response.json();

        if (!response.ok) {
            throw new Error(
                res.message || 'Error al completar la reserva tras el pago.',
            );
        }

        return res;
    },
};

export default reservasService;
