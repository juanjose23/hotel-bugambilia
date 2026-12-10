import { Head, Link } from '@inertiajs/react';
import {
    ArrowLeft,
    ArrowRight,
    CreditCard,
    CheckCircle2,
    Lock,
    Loader2,
    AlertCircle,
    Hotel,
    Calendar,
    Users,
    Clock,
} from 'lucide-react';
import { ReservaPasoCliente } from '@/modules/reservas/components/forms/ReservaPasoCliente';
import { ReservaPasoFechas } from '@/modules/reservas/components/forms/ReservaPasoFechas';
import { ReservaPasoPago } from '@/modules/reservas/components/forms/ReservaPasoPago';
import { ReservaPasoServicios } from '@/modules/reservas/components/forms/ReservaPasoServicios';
import { StripePaymentForm } from '@/modules/reservas/components/forms/StripePaymentForm';
import { ReservaConfirmada } from '@/modules/reservas/components/ReservaConfirmada';
import { useCrearReservaForm } from '@/modules/reservas/hooks/useCrearReservaForm';
import type {
    BeneficioClienteItem,
    ServicioAdicionalItem,
    PoliticaReserva,
} from '@/modules/reservas/types';
import {
    BookingSummary,
    CompactBookingProgress,
} from '@/modules/shared/components/booking';
import { Button } from '@/modules/shared/components/ui/button';
import { Checkbox } from '@/modules/shared/components/ui/checkbox';
import {
    Field,
    FieldLabel,
    FieldError,
} from '@/modules/shared/components/ui/field';
import { Input } from '@/modules/shared/components/ui/input';
import type { RoomItem } from '@/modules/shared/types';

const manejarErrorStripe = () => {};

interface ReservarHabitacionProps {
    room: RoomItem & {
        precio?: number | string;
        precio_desde?: number | string;
        moneda?: string;
        categoria_id?: number;
        politicas?: PoliticaReserva[];
        imagenes?: string[];
        imagen?: string;
        capacidad?: number;
        categoria?: string;
        slug?: string;
    };
    serviciosDisponibles?: ServicioAdicionalItem[];
    beneficiosCliente?: BeneficioClienteItem[];
    diasAgotados?: string[];
    initialCheckIn?: string;
    initialCheckOut?: string;
    initialHuespedes?: string | number;
}

const PASOS_HABITACION = [
    { num: 1, title: 'Estancia', subtitle: 'Fechas y huéspedes' },
    { num: 2, title: 'Huésped', subtitle: 'Datos de contacto' },
    { num: 3, title: 'Pago', subtitle: 'Garantía y confirmación' },
];

export const ReservarHabitacion = ({
    room,
    serviciosDisponibles = [],
    beneficiosCliente = [],
    diasAgotados = [],
    initialCheckIn = '',
    initialCheckOut = '',
    initialHuespedes = 2,
}: ReservarHabitacionProps) => {
    const {
        register,
        handleSubmit,
        setValue,
        watch,
        errors,
        isSubmitting,
        pasoActual,
        irAlPaso,
        checkIn,
        checkOut,
        adultos,
        ninos,
        canalPago,
        tipoPago,
        noches,
        precioNoche,
        subtotalHabitacion,
        subtotalServicios,
        montoDescuento,
        totalNeto,
        montoACobrarAhora,
        serviciosSeleccionados,
        toggleServicio,
        cambiarCantidadServicio,
        stripeData,
        reservaConfirmada,
        porcentajeAnticipoPolitica,
        cancelarStripe,
        errorServidor,
        handleStripeSuccess,
        beneficioAnticipoReducido,
        tieneBeneficioAnticipoReducido,
        tieneConflictoFechas,
        diasAgotados: diasAgotadosActualizados,
    } = useCrearReservaForm({
        room,
        serviciosDisponibles,
        beneficiosCliente,
        diasAgotados,
        initialCheckIn,
        initialCheckOut,
        initialHuespedes,
    });

    const moneda = room.moneda || '$';
    const imagenPrincipal =
        room.imagenes?.[0] || room.imagen || '/images/main-room.webp';

    const summaryRows = [
        {
            label: 'Check-in',
            value: checkIn || 'Sin seleccionar',
            icon: <Calendar className="size-3.5 text-primary" />,
        },
        {
            label: 'Check-out',
            value: checkOut || 'Sin seleccionar',
            icon: <Calendar className="size-3.5 text-primary" />,
        },
        {
            label: 'Duración',
            value: `${noches} ${noches === 1 ? 'noche' : 'noches'}`,
            icon: <Clock className="size-3.5 text-muted-foreground" />,
        },
        {
            label: 'Huéspedes',
            value: `${adultos} adultos${ninos > 0 ? `, ${ninos} niños` : ''}`,
            icon: <Users className="size-3.5 text-muted-foreground" />,
        },
    ];

    const pricingData = {
        subtotal: subtotalHabitacion,
        subtotalLabel: `Habitación (${moneda}${precioNoche} × ${noches} ${noches === 1 ? 'noche' : 'noches'})`,
        servicesTotal: subtotalServicios,
        servicesLabel: 'Servicios adicionales',
        discount: montoDescuento,
        discountLabel: 'Beneficio exclusivo aplicado',
        total: totalNeto,
        dueToday: montoACobrarAhora,
        dueTodayLabel: 'Monto a pagar hoy:',
        currency: moneda,
    };

    return (
        <div className="min-h-screen bg-background font-sans text-foreground">
            <Head>
                <title>{`Reservar ${room.nombre} — Hotel Bugambilias`}</title>
                <meta
                    name="description"
                    content={`Proceso de reserva seguro para la suite ${room.nombre} en Hotel Bugambilias Estelí.`}
                />
            </Head>

            {/* Contenido Principal */}
            <div className="site-container px-4 py-6 pb-28 sm:px-6 lg:max-w-6xl lg:pb-12">
                {/* Subheader con retorno y suite badge */}
                <div className="mb-6 flex flex-wrap items-center justify-between gap-3 border-b border-border/60 pb-4">
                    <Link
                        href={`/habitaciones/${room.slug || room.id}`}
                        className="inline-flex items-center gap-2 text-xs font-bold text-muted-foreground transition-colors hover:text-foreground"
                    >
                        <ArrowLeft className="size-4" />
                        <span>Volver al detalle de la suite</span>
                    </Link>

                    <div className="flex items-center gap-3">
                        <div className="hidden items-center gap-1.5 text-xs font-medium text-muted-foreground sm:flex">
                            <Lock className="size-3.5 text-emerald-600 dark:text-emerald-400" />
                            <span>Reserva Segura SSL 256-bit</span>
                        </div>
                        <div className="flex items-center gap-1.5 rounded-full bg-primary/10 px-3 py-1 text-xs font-black text-primary">
                            <Hotel className="size-3.5" />
                            <span>{room.nombre}</span>
                        </div>
                    </div>
                </div>

                {/* Stepper Superior Compacto */}
                <div className="mb-8">
                    <CompactBookingProgress
                        steps={PASOS_HABITACION}
                        currentStep={pasoActual}
                        onStepClick={(p) => irAlPaso(p as 1 | 2 | 3)}
                    />
                </div>

                {/* Layout Principal: 2 Columnas */}
                <div className="grid grid-cols-1 gap-8 lg:grid-cols-12">
                    {/* Columna Izquierda: Formulario y Pasos o Pasarela Stripe Integrada */}
                    <div className="space-y-6 lg:col-span-7 xl:col-span-8">
                        {errorServidor && (
                            <div className="flex items-center gap-2.5 rounded-2xl border border-destructive/30 bg-destructive/10 p-4 text-xs font-bold text-destructive">
                                <AlertCircle className="size-5 shrink-0" />
                                <span>{errorServidor}</span>
                            </div>
                        )}

                        {stripeData ? (
                            <div className="rounded-3xl border border-border bg-card p-6 shadow-sm">
                                <div className="mb-4">
                                    <h2 className="text-lg font-black tracking-tight text-foreground sm:text-xl">
                                        Paso 4: Completar Pago Seguro
                                    </h2>
                                    <p className="mt-0.5 text-xs text-muted-foreground">
                                        Ingresa los datos de tu tarjeta para
                                        procesar el cobro y asegurar tu estancia
                                        al instante.
                                    </p>
                                </div>

                                <StripePaymentForm
                                    stripeData={stripeData}
                                    onSuccess={handleStripeSuccess}
                                    onError={manejarErrorStripe}
                                    onCancel={cancelarStripe}
                                />
                            </div>
                        ) : (
                            <form onSubmit={handleSubmit} className="space-y-6">
                                {pasoActual === 1 && (
                                    <ReservaPasoFechas
                                        checkIn={checkIn}
                                        checkOut={checkOut}
                                        diasAgotados={diasAgotadosActualizados}
                                        capacidadMaxima={room.capacidad || 4}
                                        register={register}
                                        setValue={setValue}
                                        errors={errors}
                                    />
                                )}

                                {pasoActual === 2 && (
                                    <>
                                        <ReservaPasoCliente
                                            beneficiosCliente={
                                                beneficiosCliente
                                            }
                                            register={register}
                                            errors={errors}
                                            titulo="Información del Huésped Principal"
                                            subtitulo="Enviaremos los detalles de confirmación y factura electrónica a estos contactos."
                                        />

                                        {/* Facturación opcional */}
                                        <div className="mt-4 space-y-4 rounded-2xl border border-border/60 bg-muted/20 p-4">
                                            <div className="flex items-center gap-3">
                                                <Checkbox
                                                    id="requiere_factura"
                                                    checked={
                                                        watch(
                                                            'requiere_factura',
                                                        ) ?? false
                                                    }
                                                    onCheckedChange={(val) =>
                                                        setValue(
                                                            'requiere_factura',
                                                            !!val,
                                                        )
                                                    }
                                                />
                                                <label
                                                    htmlFor="requiere_factura"
                                                    className="cursor-pointer text-xs font-bold"
                                                >
                                                    ¿Desea Factura con RUC /
                                                    Razón Social?
                                                </label>
                                            </div>
                                            {watch('requiere_factura') && (
                                                <div className="space-y-3 border-t border-border/60 pt-3">
                                                    <Field>
                                                        <FieldLabel className="text-xs font-bold">
                                                            Razón Social *
                                                        </FieldLabel>
                                                        <Input
                                                            {...register(
                                                                'razon_social',
                                                            )}
                                                            placeholder="Empresa S.A. de C.V."
                                                        />
                                                        {errors.razon_social && (
                                                            <FieldError>
                                                                {
                                                                    errors
                                                                        .razon_social
                                                                        .message
                                                                }
                                                            </FieldError>
                                                        )}
                                                    </Field>
                                                    <Field>
                                                        <FieldLabel className="text-xs font-bold">
                                                            RUC / NIT *
                                                        </FieldLabel>
                                                        <Input
                                                            {...register('ruc')}
                                                            placeholder="J0310000000000"
                                                        />
                                                        {errors.ruc && (
                                                            <FieldError>
                                                                {
                                                                    errors.ruc
                                                                        .message
                                                                }
                                                            </FieldError>
                                                        )}
                                                    </Field>
                                                    <Field>
                                                        <FieldLabel className="text-xs font-bold">
                                                            Dirección Fiscal
                                                        </FieldLabel>
                                                        <Input
                                                            {...register(
                                                                'direccion_fiscal',
                                                            )}
                                                            placeholder="Dirección registrada"
                                                        />
                                                        {errors.direccion_fiscal && (
                                                            <FieldError>
                                                                {
                                                                    errors
                                                                        .direccion_fiscal
                                                                        .message
                                                                }
                                                            </FieldError>
                                                        )}
                                                    </Field>
                                                </div>
                                            )}
                                        </div>
                                    </>
                                )}

                                {pasoActual === 3 && (
                                    <>
                                        {serviciosDisponibles.length > 0 && (
                                            <details className="mb-5 rounded-2xl border border-border p-4">
                                                <summary className="cursor-pointer text-sm font-semibold">
                                                    Agregar servicios opcionales
                                                </summary>
                                                <div className="mt-4">
                                                    <ReservaPasoServicios
                                                        serviciosDisponibles={
                                                            serviciosDisponibles
                                                        }
                                                        serviciosSeleccionados={
                                                            serviciosSeleccionados
                                                        }
                                                        toggleServicio={
                                                            toggleServicio
                                                        }
                                                        cambiarCantidadServicio={
                                                            cambiarCantidadServicio
                                                        }
                                                    />
                                                </div>
                                            </details>
                                        )}
                                        <ReservaPasoPago
                                            politicas={room.politicas}
                                            canalPago={canalPago}
                                            tipoPago={tipoPago}
                                            totalNeto={totalNeto}
                                            porcentajeAnticipoPolitica={
                                                porcentajeAnticipoPolitica
                                            }
                                            moneda={moneda}
                                            beneficioAnticipoReducido={
                                                beneficioAnticipoReducido
                                            }
                                            tieneBeneficioAnticipoReducido={
                                                tieneBeneficioAnticipoReducido
                                            }
                                            setValue={setValue}
                                        />
                                    </>
                                )}

                                {/* Botones de Navegación del Stepper */}
                                <div className="flex flex-wrap items-center justify-between gap-3 border-t border-border pt-6">
                                    {pasoActual > 1 ? (
                                        <Button
                                            type="button"
                                            variant="outline"
                                            onClick={() =>
                                                irAlPaso(
                                                    (pasoActual - 1) as
                                                        1 | 2 | 3,
                                                )
                                            }
                                            className="h-11 rounded-2xl px-5 text-xs font-bold"
                                        >
                                            <ArrowLeft className="mr-2 size-4" />
                                            <span>Paso Anterior</span>
                                        </Button>
                                    ) : (
                                        <div />
                                    )}

                                    {pasoActual < 3 ? (
                                        <Button
                                            type="button"
                                            disabled={
                                                pasoActual === 1 &&
                                                (tieneConflictoFechas ||
                                                    !checkIn ||
                                                    !checkOut)
                                            }
                                            onClick={() =>
                                                irAlPaso(
                                                    (pasoActual + 1) as
                                                        1 | 2 | 3,
                                                )
                                            }
                                            className="h-11 rounded-2xl bg-primary px-8 text-xs font-black text-primary-foreground shadow-lg hover:bg-primary/90 disabled:opacity-50"
                                        >
                                            <span>
                                                {pasoActual === 1
                                                    ? 'Continuar a datos del huésped'
                                                    : 'Continuar al pago'}
                                            </span>
                                            <ArrowRight className="ml-2 size-4" />
                                        </Button>
                                    ) : (
                                        <Button
                                            type="submit"
                                            disabled={isSubmitting}
                                            className="h-12 rounded-2xl bg-primary px-8 text-xs font-black text-primary-foreground shadow-xl hover:bg-primary/90"
                                        >
                                            {isSubmitting ? (
                                                <>
                                                    <Loader2 className="mr-2 size-4 animate-spin" />
                                                    <span>
                                                        Procesando reserva...
                                                    </span>
                                                </>
                                            ) : canalPago === 'stripe' ? (
                                                <>
                                                    <CreditCard className="mr-2 size-4" />
                                                    <span>
                                                        Proceder al Pago Seguro
                                                        ({moneda}
                                                        {montoACobrarAhora.toFixed(
                                                            2,
                                                        )}
                                                        )
                                                    </span>
                                                </>
                                            ) : (
                                                <>
                                                    <CheckCircle2 className="mr-2 size-4" />
                                                    <span>
                                                        Confirmar Reserva de
                                                        Suite
                                                    </span>
                                                </>
                                            )}
                                        </Button>
                                    )}
                                </div>
                            </form>
                        )}
                    </div>

                    {/* Columna Derecha: Sticky BookingSummary & Mobile Bottom Drawer */}
                    <div className="lg:col-span-5 xl:col-span-4">
                        <BookingSummary
                            title="Tu Estancia"
                            resourceName={room.nombre}
                            resourceCategory={
                                room.categoria || 'Suite Boutique'
                            }
                            resourceImage={imagenPrincipal}
                            rows={summaryRows}
                            pricing={pricingData}
                        />
                    </div>
                </div>
            </div>

            {/* Modal de Reserva Confirmada Exitosamente con "Añadir a mi estancia" */}
            {reservaConfirmada && !stripeData && (
                <div className="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/75 p-4 backdrop-blur-md">
                    <div className="my-auto max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-3xl border border-border bg-card p-6 shadow-2xl">
                        <ReservaConfirmada
                            codigoReserva={reservaConfirmada.codigo_reserva}
                            reservaId={reservaConfirmada.id}
                            estado={reservaConfirmada.estado}
                            titulo={
                                reservaConfirmada.estado === 'pendiente'
                                    ? 'Reserva pendiente de confirmación'
                                    : '¡Te esperamos en Hotel Bugambilias!'
                            }
                            subtitulo={
                                reservaConfirmada.estado === 'pendiente'
                                    ? 'Guarda tu código para consultar el estado de la reserva y las instrucciones de pago.'
                                    : 'Guarda tu código o descarga el voucher de tu estancia.'
                            }
                            checkInDate={
                                reservaConfirmada.fecha_check_in || checkIn
                            }
                            checkOutDate={
                                reservaConfirmada.fecha_check_out || checkOut
                            }
                            guestCount={adultos}
                            detalles={[
                                ...(reservaConfirmada.habitacion_nombre
                                    ? [
                                          {
                                              label: 'Suite / Habitación',
                                              valor: reservaConfirmada.habitacion_nombre,
                                          },
                                      ]
                                    : []),
                                ...(reservaConfirmada.fecha_check_in &&
                                reservaConfirmada.fecha_check_out
                                    ? [
                                          {
                                              label: 'Fechas de Estancia',
                                              valor: `${reservaConfirmada.fecha_check_in} — ${reservaConfirmada.fecha_check_out}`,
                                          },
                                      ]
                                    : []),
                                {
                                    label: 'Total de la Reserva',
                                    valor: `${moneda}${totalNeto.toFixed(2)}`,
                                },
                            ]}
                            urlRetorno="/habitaciones"
                            textoRetorno="Explorar más Suites"
                            variante="modal"
                            alCerrar={() => {}}
                        />
                    </div>
                </div>
            )}
        </div>
    );
};

export default ReservarHabitacion;
