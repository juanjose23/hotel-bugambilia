import { Link, usePage } from '@inertiajs/react';
import { buttonVariants } from '@/modules/shared/components/ui/button';
import { construirEnlaceWhatsApp } from '@/modules/shared/mappers';
import { MENSAJE_WHATSAPP_HOME } from '../constants';

export function BookingCtaBanner() {
    const { hotel } = usePage().props as {
        hotel?: { whatsapp?: string; telefono?: string };
    };
    const telefono = hotel?.whatsapp || hotel?.telefono;
    const whatsappUrl = telefono
        ? construirEnlaceWhatsApp(telefono, MENSAJE_WHATSAPP_HOME)
        : null;
    const contactoClass = buttonVariants({
        size: 'lg',
        className:
            'rounded-md bg-white px-5 text-(--hotel-brand)! hover:bg-[#f2e6ed]',
    });

    return (
        <section
            aria-labelledby="titulo-cta-banner"
            className="bg-(--hotel-brand) text-white"
        >
            <div className="mx-auto flex max-w-7xl flex-col gap-8 px-5 py-14 sm:px-8 md:flex-row md:items-center md:justify-between md:py-20">
                <div>
                    <h2
                        id="titulo-cta-banner"
                        className="font-serif text-4xl font-medium tracking-tight sm:text-5xl"
                    >
                        Habla con recepción
                    </h2>
                    <p className="mt-3 max-w-md leading-relaxed text-white/80">
                        Consulta la disponibilidad, las condiciones de tu
                        reserva o los servicios del hotel.
                    </p>
                </div>

                <div className="flex shrink-0 flex-wrap items-center gap-5">
                    {whatsappUrl && (
                        <a
                            href={whatsappUrl}
                            target="_blank"
                            rel="noopener noreferrer"
                            className={contactoClass}
                        >
                            Reservar por WhatsApp
                        </a>
                    )}
                    <Link
                        href="/contacto"
                        className={
                            whatsappUrl
                                ? 'text-sm font-medium underline underline-offset-4'
                                : contactoClass
                        }
                    >
                        Ver opciones de contacto
                    </Link>
                </div>
            </div>
        </section>
    );
}
