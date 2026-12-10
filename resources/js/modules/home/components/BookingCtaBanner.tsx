import { Link } from '@inertiajs/react';
import { CreditCard, Car, Clock, MessageCircle } from 'lucide-react';
import {
    Accordion,
    AccordionContent,
    AccordionItem,
    AccordionTrigger,
} from '@/modules/shared/components/ui/accordion';
import { usePropiedadesPagina } from '@/modules/shared/hooks/usePropiedadesPagina';

export const BookingCtaBanner = () => {
    const { hotel } = usePropiedadesPagina();
    const telefono = hotel?.whatsapp || hotel?.telefono;
    const telefonoWhatsApp = telefono?.replace(/\D/g, '');
    const whatsappUrl = `https://wa.me/${telefonoWhatsApp}?text=${encodeURIComponent('Hola Hotel Bugambilias, deseo consultar disponibilidad para una reserva.')}`;

    return (
        <section
            aria-labelledby="titulo-cta-banner"
            className="border-t border-border bg-card/50 py-12 font-sans md:py-16"
        >
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                {/* Banner de Reserva Directa */}
                <div className="relative overflow-hidden rounded-3xl bg-[var(--hotel-accent)] p-6 text-white sm:p-10 lg:p-12">
                    <div className="relative z-10 grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
                        <div className="lg:col-span-8">
                            <h2
                                id="titulo-cta-banner"
                                className="font-serif text-3xl font-semibold tracking-tight text-white sm:text-4xl"
                            >
                                Habla con recepción
                            </h2>

                            <p className="mt-3 max-w-xl text-xs leading-relaxed text-white/90 sm:text-sm">
                                Consulta la disponibilidad, las condiciones de
                                tu reserva o los servicios del hotel.
                            </p>
                        </div>

                        {/* Botón WhatsApp */}
                        <div className="flex flex-col gap-2.5 lg:col-span-4 lg:items-end">
                            {telefonoWhatsApp ? (
                                <>
                                    <a
                                        href={whatsappUrl}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="flex w-full cursor-pointer items-center justify-center gap-2.5 rounded-full bg-emerald-600 px-6 py-3.5 text-xs font-black text-white shadow-xl transition-all duration-300 hover:scale-105 hover:bg-emerald-700 active:scale-95 sm:w-auto sm:text-sm"
                                    >
                                        <MessageCircle className="size-4" />
                                        <span>Consultar por WhatsApp</span>
                                    </a>
                                    <p className="text-center text-[11px] font-medium text-white/70 sm:text-right">
                                        {telefono}
                                    </p>
                                </>
                            ) : (
                                <a
                                    href="/contacto"
                                    className="underline underline-offset-4"
                                >
                                    Ver opciones de contacto
                                </a>
                            )}
                        </div>
                    </div>
                </div>

                {/* Preguntas Frecuentes */}
                <div className="mx-auto mt-14 max-w-3xl">
                    <div className="mb-6 text-center">
                        <h3 className="mt-1 text-xl font-black text-foreground sm:text-2xl">
                            Preguntas frecuentes
                        </h3>
                    </div>

                    <Accordion className="w-full space-y-3">
                        <AccordionItem
                            value="item-1"
                            className="rounded-2xl border border-border bg-card px-5 shadow-xs"
                        >
                            <AccordionTrigger className="py-4 text-xs font-bold text-foreground hover:no-underline sm:text-sm">
                                <div className="flex items-center gap-2.5">
                                    <Clock className="size-4 shrink-0 text-primary" />
                                    <span>
                                        ¿Cuáles son los horarios de Check-in y
                                        Check-out?
                                    </span>
                                </div>
                            </AccordionTrigger>
                            <AccordionContent className="pb-4 text-xs leading-relaxed text-muted-foreground sm:text-sm">
                                Consulta los horarios en las políticas de tu
                                <Link
                                    href="/habitaciones"
                                    className="underline underline-offset-2"
                                >
                                    {' '}
                                    habitación
                                </Link>
                                . Para una llegada anticipada o una salida
                                tardía, comunícate con recepción.
                            </AccordionContent>
                        </AccordionItem>

                        <AccordionItem
                            value="item-2"
                            className="rounded-2xl border border-border bg-card px-5 shadow-xs"
                        >
                            <AccordionTrigger className="py-4 text-xs font-bold text-foreground hover:no-underline sm:text-sm">
                                <div className="flex items-center gap-2.5">
                                    <Car className="size-4 shrink-0 text-emerald-500" />
                                    <span>
                                        ¿El hotel cuenta con estacionamiento
                                        privado y seguro?
                                    </span>
                                </div>
                            </AccordionTrigger>
                            <AccordionContent className="pb-4 text-xs leading-relaxed text-muted-foreground sm:text-sm">
                                Consulta el estacionamiento y las condiciones de
                                acceso con{' '}
                                <Link
                                    href="/contacto"
                                    className="underline underline-offset-2"
                                >
                                    recepción
                                </Link>
                                .
                            </AccordionContent>
                        </AccordionItem>

                        <AccordionItem
                            value="item-3"
                            className="rounded-2xl border border-border bg-card px-5 shadow-xs"
                        >
                            <AccordionTrigger className="py-4 text-xs font-bold text-foreground hover:no-underline sm:text-sm">
                                <div className="flex items-center gap-2.5">
                                    <CreditCard className="size-4 shrink-0 text-amber-500" />
                                    <span>
                                        ¿Qué métodos de pago son aceptados?
                                    </span>
                                </div>
                            </AccordionTrigger>
                            <AccordionContent className="pb-4 text-xs leading-relaxed text-muted-foreground sm:text-sm">
                                Al reservar, el sistema muestra los medios de
                                pago disponibles para tu reserva.
                            </AccordionContent>
                        </AccordionItem>
                    </Accordion>
                </div>
            </div>
        </section>
    );
};

export default BookingCtaBanner;
