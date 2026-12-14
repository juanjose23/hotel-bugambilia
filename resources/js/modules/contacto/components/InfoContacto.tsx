import { Link } from '@inertiajs/react';
import { Clock, Mail, MapPin, MessageCircle, Phone } from 'lucide-react';
import { buttonVariants } from '@/modules/shared/components/ui/button';
import { construirEnlaceWhatsApp } from '@/modules/shared/mappers';
import type { ContactoPageProps } from '../types';

interface InfoContactoProps {
    hotelInfo: ContactoPageProps['hotelInfo'];
}

export function InfoContacto({ hotelInfo }: InfoContactoProps) {
    const nombre =
        typeof hotelInfo?.['nombre'] === 'string'
            ? (hotelInfo['nombre'] as string)
            : 'Hotel Bugambilias';
    const telefono = (hotelInfo?.['telefono'] as string) ?? '';
    const email = (hotelInfo?.['email'] as string) ?? '';
    const direccion = (hotelInfo?.['direccion'] as string) ?? '';
    const numeroWhatsApp = (hotelInfo?.['whatsapp'] as string) || telefono;
    const mapa =
        'https://www.google.com/maps/search/?api=1&query=' +
        encodeURIComponent(
            [nombre, direccion, 'Estelí, Nicaragua'].filter(Boolean).join(', '),
        );
    const whatsapp = numeroWhatsApp
        ? construirEnlaceWhatsApp(
              numeroWhatsApp,
              `Hola ${nombre}, me gustaría obtener información sobre sus habitaciones y promociones.`,
          )
        : null;

    const datosContacto = [
        {
            icono: Phone,
            titulo: 'Teléfono',
            texto: telefono || 'No disponible',
            enlace: telefono ? `tel:${telefono}` : undefined,
        },
        {
            icono: MessageCircle,
            titulo: 'WhatsApp',
            texto: 'Escríbenos ahora',
            enlace: whatsapp,
            esExterno: true,
        },
        {
            icono: Mail,
            titulo: 'Correo electrónico',
            texto: email || 'No disponible',
            enlace: email ? `mailto:${email}` : undefined,
        },
        {
            icono: MapPin,
            titulo: 'Dirección',
            texto: direccion || 'Estelí, Nicaragua',
        },
        {
            icono: Clock,
            titulo: 'Horario de atención',
            texto: 'Lunes a domingo · 7:00 AM - 10:00 PM',
        },
    ];

    return (
        <section
            aria-label="Información de contacto"
            className="border-t border-border/50 py-12 md:py-16"
        >
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div className="mb-10 flex flex-wrap items-start justify-between gap-6 sm:flex-row sm:items-end">
                    <div>
                        <h2 className="font-serif text-3xl font-semibold tracking-tight text-foreground sm:text-4xl">
                            Información de contacto
                        </h2>
                        <p className="mt-2 text-sm leading-relaxed text-muted-foreground">
                            Estamos aquí para ayudarte con tu reserva, consultas
                            o cualquier necesidad antes de tu llegada.
                        </p>
                    </div>
                    {whatsapp && (
                        <a
                            href={whatsapp}
                            target="_blank"
                            rel="noopener noreferrer"
                            className={buttonVariants({
                                size: 'lg',
                                className:
                                    'flex items-center gap-2 rounded-sm bg-primary text-primary-foreground hover:bg-primary/90',
                            })}
                        >
                            <MessageCircle
                                className="size-5"
                                aria-hidden="true"
                            />
                            <span>WhatsApp directo</span>
                        </a>
                    )}
                </div>

                <a
                    href={mapa}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="mb-4 inline-flex min-h-11 items-center gap-2 font-semibold text-primary underline underline-offset-4"
                >
                    <MapPin className="size-4" aria-hidden="true" /> Cómo llegar
                </a>
                <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
                    {datosContacto.map((dato) => {
                        const Icono = dato.icono;

                        return (
                            <div
                                key={dato.titulo}
                                className="border-t border-border p-5 transition-colors hover:border-bugambilia-600/50 sm:p-6"
                            >
                                <div className="mb-4 flex h-10 w-10 items-center justify-center rounded-xl bg-accent text-primary">
                                    <Icono
                                        className="size-5"
                                        aria-hidden="true"
                                    />
                                </div>
                                <h3 className="font-serif text-lg font-semibold tracking-tight text-foreground">
                                    {dato.titulo}
                                </h3>
                                {dato.enlace ? (
                                    <Link
                                        href={dato.enlace}
                                        target={
                                            dato.esExterno
                                                ? '_blank'
                                                : undefined
                                        }
                                        rel={
                                            dato.esExterno
                                                ? 'noopener noreferrer'
                                                : undefined
                                        }
                                        className={`mt-2 block text-sm font-semibold ${dato.esExterno ? 'text-primary hover:underline' : 'text-foreground hover:text-primary'}`}
                                    >
                                        {dato.texto}
                                    </Link>
                                ) : (
                                    <p className="mt-2 text-sm leading-relaxed text-muted-foreground">
                                        {dato.texto}
                                    </p>
                                )}
                            </div>
                        );
                    })}
                </div>
            </div>
        </section>
    );
}
