import { Head, Link } from '@inertiajs/react';
import { Users, CheckCircle2, Calendar, Clock, Briefcase } from 'lucide-react';
import { useCallback, useState } from 'react';
import { useEspacioReservaForm } from '@/modules/espacios/hooks/useEspacioReservaForm';
import type { EspacioReservarProps } from '@/modules/espacios/types';
import { StripePaymentForm } from '@/modules/reservas/components/forms/StripePaymentForm';
import { reservasService } from '@/modules/reservas/services/reservasService';
import type {
    ReservaCreadaResponse,
    StripePaymentData,
} from '@/modules/reservas/types';
import { BookingSummary } from '@/modules/shared/components/booking';
import { BookingHeading } from '@/modules/shared/components/booking/BookingHeading';
import { Button } from '@/modules/shared/components/ui/button';
import {
    EspacioCamposContacto,
    EspacioCamposFecha,
    EspacioCamposMontaje,
} from '../components/forms/EspacioCamposEvento';
export const EspacioReservar = ({
    space,
    fechaMinima,
    whatsappEventos,
}: EspacioReservarProps) => {
    const {
        control,
        register,
        manejarSubmit,
        watch,
        errors,
        isSubmitting,
        enlaceWhatsApp,
        prepararReserva,
        setError,
        reset,
    } = useEspacioReservaForm({ space, fechaMinima, whatsappEventos });

    const [stripeData, setStripeData] = useState<StripePaymentData | null>(
        null,
    );
    const [reserva, setReserva] = useState<ReservaCreadaResponse | null>(null);
    const manejarErrorStripe = useCallback(() => {
        // StripePaymentForm presenta el error y permite reintentar la confirmación.
    }, []);

    const reservar = prepararReserva(async (datos) => {
        try {
            const resultado = await reservasService.crearReservaEspacio({
                espacio_id: space.id,
                nombre_cliente: datos.nombre,
                email_cliente: datos.email,
                telefono_cliente: datos.telefono,
                fecha_check_in: datos.fecha,
                hora_reserva: datos.hora_inicio,
                hora_fin: datos.hora_fin,
                adultos: Number(datos.asistentes),
                ninos: Number(datos.ninos ?? 0),
                notas: [
                    `Tipo de evento: ${datos.tipo_evento}`,
                    datos.requiere_catering
                        ? 'Solicita cotización de catering.'
                        : '',
                    datos.notas,
                ]
                    .filter(Boolean)
                    .join('\n'),
            });

            if (resultado.reserva) {
                setReserva(resultado.reserva);

                return;
            }

            if (!resultado.stripe_pago) {
                throw new Error('No se pudo preparar el pago de la reserva.');
            }

            setStripeData(resultado.stripe_pago);
        } catch (error) {
            setError('root', {
                message:
                    error instanceof Error
                        ? error.message
                        : 'No se pudo preparar la reserva.',
            });
        }
    });

    const confirmarPago = async (paymentIntentId: string) => {
        const resultado = await reservasService.finalizarReservaPago({
            payment_intent_id: paymentIntentId,
        });

        setReserva(resultado.reserva);
        setStripeData(null);
    };

    const imagen =
        space.imagenes && space.imagenes.length > 0
            ? space.imagenes[0]
            : '/images/service-events.webp';

    const tipoEventoSeleccionado = watch('tipo_evento');
    const fechaSeleccionada = watch('fecha');
    const horaInicio = watch('hora_inicio');
    const horaFin = watch('hora_fin');
    const asistentes = watch('asistentes');
    const ninos = watch('ninos');

    const summaryRows = [
        {
            label: 'Tipo de Evento',
            value: tipoEventoSeleccionado,
            icon: <Briefcase className="size-3.5 text-primary" />,
        },
        {
            label: 'Fecha',
            value: fechaSeleccionada || 'Sin definir',
            icon: <Calendar className="size-3.5 text-primary" />,
        },
        {
            label: 'Horario',
            value:
                horaInicio && horaFin
                    ? `${horaInicio} — ${horaFin}`
                    : 'A convenir',
            icon: <Clock className="size-3.5 text-muted-foreground" />,
        },
        {
            label: 'Aforo proyectado',
            value: asistentes
                ? `${Number(asistentes) + Number(ninos ?? 0)} asistentes`
                : 'Sin definir',
            subvalue: space.capacidad
                ? `Capacidad máxima: ${space.capacidad} personas`
                : undefined,
            icon: <Users className="size-3.5 text-muted-foreground" />,
        },
    ];

    return (
        <div className="min-h-screen bg-background font-sans text-foreground">
            <Head>
                <title>{`Reservar ${space.nombre} — Hotel Bugambilias`}</title>
                <meta
                    name="description"
                    content={`Planifica tu evento en ${space.nombre}, Hotel Bugambilias. Montaje personalizado, catering y tecnología.`}
                />
            </Head>

            <div className="booking-screen">
                <BookingHeading
                    title="Reserva tu espacio"
                    resource={space.nombre}
                    backHref={'/espacios/' + (space.slug || space.id)}
                    backLabel="Volver al espacio"
                />
                <div className="booking-grid">
                    {/* Columna Izquierda: Formulario en Pasos (8 cols) */}
                    <div>
                        <div className="booking-panel">
                            {reserva ? (
                                <div className="space-y-4">
                                    <h2 className="text-xl font-semibold">
                                        Reserva registrada
                                    </h2>
                                    <p>
                                        Tu código de reserva es{' '}
                                        <strong>
                                            {reserva.codigo_reserva}
                                        </strong>
                                        .
                                    </p>
                                    <Link
                                        className="font-semibold text-primary underline"
                                        href={`/portal/reservas/${reserva.id}?codigo=${encodeURIComponent(reserva.codigo_reserva)}`}
                                    >
                                        Ver mi reserva
                                    </Link>
                                </div>
                            ) : stripeData ? (
                                <StripePaymentForm
                                    stripeData={stripeData}
                                    onSuccess={confirmarPago}
                                    onError={manejarErrorStripe}
                                    onCancel={() => setStripeData(null)}
                                />
                            ) : enlaceWhatsApp ? (
                                <div className="flex flex-col items-center justify-center py-10 text-center">
                                    <div className="flex size-16 items-center justify-center rounded-full bg-success-surface text-success">
                                        <CheckCircle2 className="size-10" />
                                    </div>
                                    <h3 className="mt-4 text-xl font-black text-foreground">
                                        Continúa en WhatsApp
                                    </h3>
                                    <p className="mt-2 max-w-md text-xs leading-relaxed text-muted-foreground">
                                        Revisa y envía el mensaje en WhatsApp
                                        para solicitar una cotización de{' '}
                                        {space.nombre}.
                                    </p>
                                    <a
                                        href={enlaceWhatsApp}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="mt-4 rounded-full bg-primary px-5 py-3 text-sm text-primary-foreground"
                                    >
                                        Abrir WhatsApp
                                    </a>
                                    <Link
                                        href="/espacios"
                                        className="mt-6 inline-flex items-center gap-2 rounded-2xl bg-foreground px-6 py-3 text-xs font-bold text-background shadow-md hover:bg-foreground/90"
                                    >
                                        Explorar más espacios
                                    </Link>
                                    <Button
                                        type="button"
                                        variant="outline"
                                        onClick={reset}
                                        className="mt-4"
                                    >
                                        Volver al formulario
                                    </Button>
                                </div>
                            ) : (
                                <form
                                    id="reserva-espacio"
                                    noValidate
                                    onSubmit={reservar}
                                    className="space-y-6"
                                >
                                    {errors.root?.message && (
                                        <p
                                            role="alert"
                                            className="text-sm text-destructive"
                                        >
                                            {errors.root.message}
                                        </p>
                                    )}
                                    <fieldset className="space-y-3">
                                        <legend className="font-semibold">
                                            Fecha y asistentes
                                        </legend>
                                        <EspacioCamposFecha
                                            prefijo="evento"
                                            control={control}
                                            registro={register}
                                            errores={errors}
                                            fechaMinima={fechaMinima}
                                            capacidad={space.capacidad}
                                        />
                                    </fieldset>
                                    <fieldset className="space-y-3 border-t border-border pt-4">
                                        <legend className="font-semibold">
                                            Tus datos de contacto
                                        </legend>
                                        <EspacioCamposContacto
                                            prefijo="evento"
                                            registro={register}
                                            errores={errors}
                                        />
                                    </fieldset>
                                    <details className="rounded-xl border border-border p-4">
                                        <summary className="cursor-pointer text-sm font-medium">
                                            Agregar montaje, alimentos o notas
                                        </summary>
                                        <div className="pt-4">
                                            <EspacioCamposMontaje
                                                prefijo="evento"
                                                control={control}
                                                registro={register}
                                                errores={errors}
                                            />
                                        </div>
                                    </details>
                                    <div className="flex flex-wrap gap-3">
                                        <Button
                                            type="submit"
                                            disabled={isSubmitting}
                                            className="hidden min-h-11 lg:inline-flex"
                                        >
                                            {isSubmitting
                                                ? 'Procesando…'
                                                : 'Continuar con la reserva'}
                                        </Button>
                                        <Button
                                            type="button"
                                            variant="outline"
                                            disabled={isSubmitting}
                                            onClick={manejarSubmit}
                                            className="min-h-11"
                                        >
                                            Pedir cotización por WhatsApp
                                        </Button>
                                    </div>
                                </form>
                            )}
                        </div>
                    </div>

                    {/* Columna Derecha: Sticky BookingSummary (4 cols) */}
                    <div>
                        <BookingSummary
                            title="Tu evento"
                            subtitle="Revisa la fecha, el horario y los asistentes"
                            resourceName={space.nombre}
                            resourceCategory={
                                space.tipo_label ||
                                space.tipo ||
                                'Salón de Eventos'
                            }
                            resourceImage={imagen}
                            rows={summaryRows}
                            mobileAction={
                                !reserva &&
                                !stripeData &&
                                !enlaceWhatsApp && (
                                    <Button
                                        type="submit"
                                        form="reserva-espacio"
                                        className="min-h-11"
                                        disabled={isSubmitting}
                                    >
                                        Continuar
                                    </Button>
                                )
                            }
                            notaPrecio={
                                space.precio_por_hora && space.moneda
                                    ? `Tarifa publicada: ${space.moneda}${space.precio_por_hora} por hora. Verás el importe antes de pagar.`
                                    : space.precio_base && space.moneda
                                      ? `Tarifa publicada: ${space.moneda}${space.precio_base} por evento. Verás el importe antes de pagar.`
                                      : 'Solicita una cotización para conocer el importe.'
                            }
                        />
                    </div>
                </div>
            </div>
        </div>
    );
};

export default EspacioReservar;
