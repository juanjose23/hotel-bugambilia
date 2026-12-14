import { Head, Link } from '@inertiajs/react';
import { useCallback, useState } from 'react';
import { StripePaymentForm } from '@/modules/reservas/components/forms/StripePaymentForm';
import { usePagoReserva } from '@/modules/reservas/hooks/usePagoReserva';
import { BookingHeading } from '@/modules/shared/components/booking/BookingHeading';

interface DatosPago {
    id: number;
    codigoReserva: string;
    habitacion: string;
    total: number;
    saldo: number;
    montoPendiente: number;
    monedaCodigo: string | null;
    admitePago: boolean;
    beneficioAnticipo: { nombre: string; porcentaje: number } | null;
}

export default function Pago({
    datosReserva,
}: {
    datosReserva: DatosPago | null;
}) {
    const {
        stripeData,
        cargandoIntento,
        errorIntento,
        pagoCompletado,
        handleStripeSuccess,
    } = usePagoReserva(datosReserva?.admitePago ? datosReserva : null);
    const [errorStripe, setErrorStripe] = useState<string | null>(null);
    const manejarError = useCallback(
        (mensaje: string) => setErrorStripe(mensaje),
        [],
    );

    const reserva = datosReserva;
    const urlReserva = reserva
        ? '/portal/reservas/' +
          reserva.id +
          '?codigo=' +
          encodeURIComponent(reserva.codigoReserva)
        : '/portal/reservas';
    const moneda = reserva?.monedaCodigo ?? 'NIO';
    const importe = new Intl.NumberFormat('es-NI', {
        style: 'currency',
        currency: moneda,
    });
    const pago = Number(stripeData?.monto ?? reserva?.montoPendiente ?? 0);
    const saldo = Number(
        pagoCompletado?.lifecycle.saldo_reserva ?? reserva?.saldo ?? 0,
    );

    return (
        <div className="booking-screen max-w-2xl space-y-5">
            <Head title="Pago de reserva" />
            <BookingHeading
                title="Pago de reserva"
                resource={
                    reserva
                        ? reserva.habitacion + ' · ' + reserva.codigoReserva
                        : undefined
                }
            />
            {reserva && (
                <section className="booking-panel space-y-4">
                    {reserva.beneficioAnticipo && (
                        <p className="font-semibold">
                            {reserva.beneficioAnticipo.nombre} ·{' '}
                            {reserva.beneficioAnticipo.porcentaje} % de anticipo
                        </p>
                    )}
                    <dl className="space-y-2 text-sm">
                        <div className="flex justify-between gap-3">
                            <dt>Total de la reserva</dt>
                            <dd>{importe.format(reserva.total)}</dd>
                        </div>
                        {reserva.admitePago && !pagoCompletado && (
                            <div className="flex justify-between gap-3 font-semibold">
                                <dt>A pagar hoy</dt>
                                <dd>{importe.format(pago)}</dd>
                            </div>
                        )}
                        <div className="flex justify-between gap-3">
                            <dt>
                                {reserva.admitePago && !pagoCompletado
                                    ? 'Saldo después del pago'
                                    : 'Saldo pendiente'}
                            </dt>
                            <dd>
                                {importe.format(
                                    reserva.admitePago && !pagoCompletado
                                        ? Math.max(0, saldo - pago)
                                        : saldo,
                                )}
                            </dd>
                        </div>
                    </dl>
                    {cargandoIntento && (
                        <p role="status">Preparando el pago…</p>
                    )}
                    {(errorIntento || errorStripe) && (
                        <p role="alert" className="text-destructive">
                            {errorIntento ?? errorStripe}
                        </p>
                    )}
                    {pagoCompletado ? (
                        <p role="status" className="font-semibold">
                            Pago confirmado.
                        </p>
                    ) : (
                        stripeData && (
                            <StripePaymentForm
                                stripeData={stripeData}
                                onSuccess={handleStripeSuccess}
                                onError={manejarError}
                            />
                        )
                    )}
                </section>
            )}
            <Link
                href={urlReserva}
                className="text-sm font-medium text-primary underline"
            >
                {reserva ? 'Ver detalle de la reserva' : 'Buscar mi reserva'}
            </Link>
        </div>
    );
}
