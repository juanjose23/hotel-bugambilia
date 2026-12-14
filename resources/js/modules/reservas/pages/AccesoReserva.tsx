import { Head } from '@inertiajs/react';
import { ArrowRight } from 'lucide-react';
import { BookingHeading } from '@/modules/shared/components/booking/BookingHeading';
import { Button } from '@/modules/shared/components/ui/button';
import {
    Field,
    FieldError,
    FieldLabel,
} from '@/modules/shared/components/ui/field';
import { Input } from '@/modules/shared/components/ui/input';
import { useAccesoReservaForm } from '../hooks/useAccesoReservaForm';

interface AccesoReservaProps {
    tipo: string;
    urlLogin: string;
    urlSolicitud: string;
    urlCatalogo: string;
}

export default function AccesoReserva({
    tipo,
    urlLogin,
    urlSolicitud,
    urlCatalogo,
}: AccesoReservaProps) {
    const { form, continuar } = useAccesoReservaForm(urlLogin, urlSolicitud);
    const mostrarSalida = tipo === 'habitación' || tipo === 'promoción';
    const { errors } = form.formState;

    return (
        <div className="booking-screen">
            <Head title="Cómo hacer tu reserva" />
            <BookingHeading
                title={'Reserva de ' + tipo}
                backHref={urlCatalogo}
                backLabel="Volver al catálogo"
            />
            <form
                onSubmit={continuar('login')}
                noValidate
                className="grid max-w-4xl booking-panel grid-cols-2 gap-3 sm:grid-cols-4"
            >
                <Field>
                    <FieldLabel htmlFor="reserva-acceso-adultos">
                        Adultos
                    </FieldLabel>
                    <Input
                        id="reserva-acceso-adultos"
                        type="number"
                        min={1}
                        max={30}
                        className="h-11"
                        {...form.register('adultos', { valueAsNumber: true })}
                    />
                    <FieldError errors={[errors.adultos]} />
                </Field>
                <Field>
                    <FieldLabel htmlFor="reserva-acceso-ninos">
                        Niños
                    </FieldLabel>
                    <Input
                        id="reserva-acceso-ninos"
                        type="number"
                        min={0}
                        max={20}
                        className="h-11"
                        {...form.register('ninos', { valueAsNumber: true })}
                    />
                    <FieldError errors={[errors.ninos]} />
                </Field>
                <Field>
                    <FieldLabel htmlFor="reserva-acceso-fecha">
                        Fecha
                    </FieldLabel>
                    <Input
                        id="reserva-acceso-fecha"
                        type="date"
                        className="h-11"
                        {...form.register('checkIn')}
                    />
                </Field>
                {mostrarSalida ? (
                    <Field>
                        <FieldLabel htmlFor="reserva-acceso-salida">
                            Salida
                        </FieldLabel>
                        <Input
                            id="reserva-acceso-salida"
                            type="date"
                            className="h-11"
                            {...form.register('checkOut')}
                        />
                        <FieldError errors={[errors.checkOut]} />
                    </Field>
                ) : (
                    <Field>
                        <FieldLabel htmlFor="reserva-acceso-hora">
                            Hora
                        </FieldLabel>
                        <Input
                            id="reserva-acceso-hora"
                            type="time"
                            className="h-11"
                            {...form.register('hora')}
                        />
                    </Field>
                )}
            </form>
            <div className="mt-7 grid max-w-4xl gap-4 sm:grid-cols-2">
                <section
                    aria-labelledby="reserva-en-linea"
                    className="flex booking-panel flex-col"
                >
                    <h2 id="reserva-en-linea" className="font-serif text-2xl">
                        Reserva en línea
                    </h2>
                    <p className="mt-2 mb-5 flex-1 text-sm leading-relaxed text-muted-foreground">
                        Inicia sesión o crea una cuenta para continuar con tu
                        selección y confirmar la reserva.
                    </p>
                    <Button
                        type="button"
                        size="lg"
                        className="min-h-11 justify-between text-left whitespace-normal"
                        onClick={continuar('login')}
                    >
                        Iniciar sesión y continuar{' '}
                        <ArrowRight className="size-4" aria-hidden="true" />
                    </Button>
                </section>
                <section
                    aria-labelledby="solicitar-reserva"
                    className="flex booking-panel flex-col"
                >
                    <h2 id="solicitar-reserva" className="font-serif text-2xl">
                        Solicita una reserva
                    </h2>
                    <p className="mt-2 mb-5 flex-1 text-sm leading-relaxed text-muted-foreground">
                        Envía tu solicitud sin cuenta. Recepción revisará la
                        disponibilidad y se comunicará contigo.
                    </p>
                    <Button
                        type="button"
                        size="lg"
                        variant="outline"
                        className="min-h-11 justify-between text-left whitespace-normal"
                        onClick={continuar('solicitud')}
                    >
                        Enviar solicitud{' '}
                        <ArrowRight className="size-4" aria-hidden="true" />
                    </Button>
                </section>
            </div>
        </div>
    );
}
