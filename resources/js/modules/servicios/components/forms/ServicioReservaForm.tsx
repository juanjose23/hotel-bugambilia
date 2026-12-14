import { Link, usePage } from '@inertiajs/react';
import { useCallback, useState } from 'react';
import { useForm, useWatch } from 'react-hook-form';
import { SelectorBeneficioAnticipo } from '@/modules/reservas/components/forms/SelectorBeneficioAnticipo';
import { StripePaymentForm } from '@/modules/reservas/components/forms/StripePaymentForm';
import { useBeneficioAnticipo } from '@/modules/reservas/hooks/useBeneficioAnticipo';
import { reservasService } from '@/modules/reservas/services/reservasService';
import type {
    ReservaCreadaResponse,
    StripePaymentData,
} from '@/modules/reservas/types';
import { ContactoCuenta } from '@/modules/shared/components/booking/ContactoCuenta';
import { Button } from '@/modules/shared/components/ui/button';
import { Input } from '@/modules/shared/components/ui/input';
import { Textarea } from '@/modules/shared/components/ui/textarea';
import { useContactoReserva } from '@/modules/shared/hooks/useContactoReserva';
import { leerSeleccionReserva } from '@/modules/shared/utils/seleccionReserva';
import type { DatosServicio, ServicioItem } from '../../dtos';
import { crearReservaServicio } from '../../services/reservaServicio';

export function ServicioReservaForm({
    servicio,
    fechaMinima,
}: {
    servicio: ServicioItem;
    fechaMinima: string;
}) {
    const contacto = useContactoReserva();
    const grupo = leerSeleccionReserva(usePage().url, 1);
    const {
        register,
        control,
        handleSubmit,
        setError,
        clearErrors,
        formState: { errors, isSubmitting },
    } = useForm<DatosServicio>({
        defaultValues: {
            adultos: grupo.adultos,
            ninos: grupo.ninos,
            fecha_check_in: grupo.checkIn,
            hora_reserva: grupo.hora,
            notas: '',
            nombre_cliente: contacto?.nombre ?? '',
            email_cliente: contacto?.correo ?? '',
            telefono_cliente: contacto?.telefono ?? '',
        },
    });
    const fechaCheckIn = useWatch({ control, name: 'fecha_check_in' });
    const [pagarAnticipo, setPagarAnticipo] = useState(false);
    const totalEstimado = Number(servicio.precio ?? 0);
    const anticipo = useBeneficioAnticipo(pagarAnticipo, {
        monto: totalEstimado,
        fecha: fechaCheckIn,
    });
    const [pago, setPago] = useState<StripePaymentData | null>(null);
    const [reserva, setReserva] = useState<ReservaCreadaResponse | null>(null);
    const manejarErrorStripe = useCallback(() => {}, []);

    const enviar = handleSubmit(async (datos) => {
        clearErrors('root');

        try {
            if (!anticipo.listo) {
                throw new Error(
                    'Selecciona un beneficio de anticipo para continuar.',
                );
            }

            const resultado = await crearReservaServicio({
                ...datos,
                servicio_id: servicio.id,
                tipo_pago_reserva: pagarAnticipo ? 'abono_50' : 'pago_completo',
                beneficio_anticipo_id: pagarAnticipo
                    ? anticipo.beneficio?.id
                    : undefined,
            });

            if (resultado.reserva) {
                setReserva(resultado.reserva);
            } else if (resultado.stripe_pago) {
                setPago(resultado.stripe_pago);
            } else {
                throw new Error(
                    'No fue posible preparar la reserva. Intenta nuevamente.',
                );
            }
        } catch (error) {
            setError('root', {
                message:
                    error instanceof Error
                        ? error.message
                        : 'No fue posible consultar el horario.',
            });
        }
    });

    const confirmar = async (id: string) => {
        const resultado = await reservasService.finalizarReservaPago({
            payment_intent_id: id,
        });
        setReserva(resultado.reserva);
        setPago(null);
    };

    return (
        <section
            id="reservar-servicio"
            aria-labelledby="servicio-reserva-titulo"
            className="booking-panel scroll-mt-24"
        >
            <h2
                id="servicio-reserva-titulo"
                className="font-serif text-2xl font-semibold"
            >
                {reserva
                    ? 'Reserva registrada'
                    : pago
                      ? 'Completa el pago'
                      : 'Reserva tu servicio'}
            </h2>
            {reserva ? (
                <div className="mt-4 space-y-3" role="status">
                    <p>
                        Tu código de reserva es{' '}
                        <strong>{reserva.codigo_reserva}</strong>.
                    </p>
                    <Link
                        className="font-semibold text-primary underline"
                        href={`/portal/reservas/${reserva.id}?codigo=${encodeURIComponent(reserva.codigo_reserva)}`}
                    >
                        Consultar mi reserva
                    </Link>
                </div>
            ) : pago ? (
                <div className="mt-4">
                    <StripePaymentForm
                        stripeData={pago}
                        onSuccess={confirmar}
                        onError={manejarErrorStripe}
                        onCancel={() => setPago(null)}
                    />
                </div>
            ) : (
                <form onSubmit={enviar} className="mt-4 min-w-0 space-y-5">
                    <fieldset className="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-3">
                        <legend className="mb-2 text-sm font-semibold">
                            Fecha y participantes
                        </legend>
                        <label className="grid min-w-0 gap-1 text-sm">
                            Fecha
                            <Input
                                type="date"
                                required
                                min={fechaMinima}
                                className="w-full min-w-0"
                                {...register('fecha_check_in')}
                            />
                        </label>
                        <label className="grid min-w-0 gap-1 text-sm">
                            Hora
                            <Input
                                type="time"
                                required
                                className="w-full min-w-0"
                                {...register('hora_reserva')}
                            />
                        </label>
                        <label className="grid gap-1 text-sm">
                            Adultos
                            <Input
                                type="number"
                                required
                                min={1}
                                step={1}
                                className="h-11"
                                {...register('adultos', {
                                    valueAsNumber: true,
                                })}
                            />
                        </label>
                        <label className="grid gap-1 text-sm">
                            Niños
                            <Input
                                type="number"
                                min={0}
                                max={20}
                                required
                                className="h-11"
                                {...register('ninos', { valueAsNumber: true })}
                            />
                        </label>
                    </fieldset>
                    {contacto && <ContactoCuenta contacto={contacto} />}
                    {
                        <fieldset className="grid min-w-0 gap-3 sm:grid-cols-2">
                            <legend className="mb-2 text-sm font-semibold">
                                Contacto
                            </legend>
                            {!contacto?.nombre && (
                                <label className="grid gap-1 text-sm sm:col-span-2">
                                    Nombre
                                    <Input
                                        autoComplete="name"
                                        required
                                        maxLength={150}
                                        className="h-11"
                                        {...register('nombre_cliente')}
                                    />
                                </label>
                            )}
                            {!contacto?.correo && (
                                <label className="grid gap-1 text-sm">
                                    Correo
                                    <Input
                                        autoComplete="email"
                                        type="email"
                                        required
                                        maxLength={150}
                                        className="h-11"
                                        {...register('email_cliente')}
                                    />
                                </label>
                            )}
                            {
                                <label className="grid gap-1 text-sm">
                                    Teléfono
                                    <Input
                                        autoComplete="tel"
                                        type="tel"
                                        required
                                        maxLength={20}
                                        className="h-11"
                                        {...register('telefono_cliente')}
                                    />
                                    <span className="text-xs text-muted-foreground">
                                        Se guardará como teléfono de tu cuenta.
                                    </span>
                                </label>
                            }
                        </fieldset>
                    }
                    <details>
                        <summary className="cursor-pointer py-2 text-sm font-medium">
                            Agregar una nota
                        </summary>
                        <Textarea
                            aria-label="Nota para el hotel"
                            maxLength={2000}
                            {...register('notas')}
                        />
                    </details>
                    {errors.root?.message && (
                        <p role="alert" className="text-sm text-destructive">
                            {errors.root.message}
                        </p>
                    )}
                    {totalEstimado > 0 && (
                        <label className="flex items-center gap-2 text-sm">
                            <input
                                type="checkbox"
                                checked={pagarAnticipo}
                                onChange={(evento) =>
                                    setPagarAnticipo(evento.target.checked)
                                }
                            />
                            Pagar un anticipo
                        </label>
                    )}
                    {pagarAnticipo && (
                        <SelectorBeneficioAnticipo
                            anticipo={anticipo}
                            total={totalEstimado}
                            moneda={servicio.moneda}
                        />
                    )}
                    <Button
                        type="submit"
                        disabled={isSubmitting}
                        className="min-h-11 w-full sm:w-auto"
                    >
                        {isSubmitting
                            ? 'Comprobando disponibilidad…'
                            : 'Continuar con la reserva'}
                    </Button>
                </form>
            )}
        </section>
    );
}
