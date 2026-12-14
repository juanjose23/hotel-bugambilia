import { Link } from '@inertiajs/react';
import { usePage } from '@inertiajs/react';
import { MessageCircle, Phone, Send } from 'lucide-react';
import { Button, buttonVariants } from '@/modules/shared/components/ui/button';
import { construirEnlaceWhatsApp } from '@/modules/shared/mappers';
import type { PromocionItem } from '../interfaces';

interface PromocionAccionesProps {
    promocion: PromocionItem;
    onReservarPortal: () => void;
}

export function PromocionAcciones({
    promocion,
    onReservarPortal,
}: PromocionAccionesProps) {
    const { hotel } = usePage().props as {
        hotel?: { whatsapp?: string; telefono?: string; name?: string };
    };
    const whatsapp = hotel?.whatsapp ?? hotel?.telefono;

    const mensajeReserva = encodeURIComponent(
        `Hola, me interesa reservar la promoción "${promocion.nombre}" (código: ${promocion.codigo}) desde el portal de Hotel Bugambilias. ¿Podrían confirmarme disponibilidad y precios?`,
    );

    const mensajeCotizacion = encodeURIComponent(
        `Hola, me gustaría solicitar una cotización para la promoción "${promocion.nombre}" (código: ${promocion.codigo}) de Hotel Bugambilias. ¿Cuáles son las opciones disponibles, precios y fechas? Gracias.`,
    );

    const urlWhatsAppReserva = whatsapp
        ? construirEnlaceWhatsApp(whatsapp, mensajeReserva)
        : null;
    const urlWhatsAppCotizacion = whatsapp
        ? construirEnlaceWhatsApp(whatsapp, mensajeCotizacion)
        : null;

    return (
        <div className="space-y-3">
            <div className="flex flex-col sm:flex-row sm:gap-3">
                {urlWhatsAppReserva ? (
                    <a
                        href={urlWhatsAppReserva}
                        target="_blank"
                        rel="noopener noreferrer"
                        className={buttonVariants({
                            variant: 'outline',
                            size: 'lg',
                            className:
                                'min-h-12 w-full flex-1 items-center justify-center gap-2.5 sm:w-auto',
                        })}
                    >
                        <Phone className="size-5" aria-hidden="true" />
                        <span>Reservar por WhatsApp</span>
                    </a>
                ) : (
                    <Button
                        variant="outline"
                        size="lg"
                        disabled
                        className="pointer-events-none min-h-12 w-full flex-1 items-center justify-center gap-2.5 opacity-60 sm:w-auto"
                    >
                        <Phone className="size-5" aria-hidden="true" />
                        <span>Reservar por WhatsApp</span>
                    </Button>
                )}
                <Link
                    href={promocion.url_reserva ?? ''}
                    onClick={onReservarPortal}
                    className={buttonVariants({
                        size: 'lg',
                        className:
                            'min-h-12 w-full flex-1 items-center justify-center gap-2.5 sm:w-auto',
                    })}
                >
                    <Send className="size-5" aria-hidden="true" />
                    <span>Reservar en el portal</span>
                </Link>
            </div>

            {urlWhatsAppCotizacion ? (
                <a
                    href={urlWhatsAppCotizacion}
                    target="_blank"
                    rel="noopener noreferrer"
                    className={buttonVariants({
                        variant: 'ghost',
                        size: 'lg',
                        className:
                            'min-h-11 w-full flex-1 items-center justify-center gap-2.5',
                    })}
                >
                    <MessageCircle className="size-5" aria-hidden="true" />
                    <span>Solicitar cotización por WhatsApp</span>
                </a>
            ) : (
                <Button
                    variant="ghost"
                    size="lg"
                    disabled
                    className="pointer-events-none min-h-11 w-full flex-1 items-center justify-center gap-2.5 opacity-60"
                >
                    <MessageCircle className="size-5" aria-hidden="true" />
                    <span>Solicitar cotización por WhatsApp</span>
                </Button>
            )}

            {!whatsapp && (
                <p className="mt-3 text-center text-xs text-muted-foreground">
                    WhatsApp no configurado. Usa "Reservar en el portal" o
                    contáctanos directamente.
                </p>
            )}
        </div>
    );
}
