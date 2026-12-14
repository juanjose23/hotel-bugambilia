import { Link } from '@inertiajs/react';
import {
    ArrowLeft,
    CalendarDays,
    MessageCircle,
    MessageSquare,
    Tag,
} from 'lucide-react';
import { useState } from 'react';
import { Button, buttonVariants } from '@/modules/shared/components/ui/button';
import type { ServicioItem } from '../dtos';

interface PropsServicioDetalleHero {
    service: ServicioItem;
    alAbrirConsulta: () => void;
    telefonoWhatsApp?: string;
}

export const ServicioDetalleHero = ({
    service,
    alAbrirConsulta,
    telefonoWhatsApp,
}: PropsServicioDetalleHero) => {
    const [fotoActiva, setFotoActiva] = useState(0);
    const imagenes =
        service.imagenes && service.imagenes.length > 0
            ? service.imagenes
            : [service.imagen || '/images/service-kitchen.webp'];

    const mensajeWhatsApp = encodeURIComponent(
        `¡Hola Hotel Bugambilias! Deseo más información o reservar el servicio "${service.nombre}".`,
    );

    return (
        <div className="font-sans">
            {/* Barra de Navegación de Retorno */}
            <div className="border-b border-border bg-card/60 py-3.5 backdrop-blur-md">
                <div className="site-container flex items-center justify-between px-4 sm:px-6">
                    <Link
                        href="/servicios"
                        className="inline-flex items-center gap-1.5 text-xs font-black text-muted-foreground transition-colors hover:text-foreground"
                    >
                        <ArrowLeft className="size-3.5" />
                        <span>Volver a servicios</span>
                    </Link>

                    {service.categoria && (
                        <span className="rounded-full border border-border bg-muted px-3 py-0.5 text-xs font-bold text-foreground">
                            {service.categoria}
                        </span>
                    )}
                </div>
            </div>

            <div className="site-container px-4 py-8 sm:px-6 lg:max-w-7xl">
                <div className="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start">
                    {/* Galería / Imagen Principal (7 cols) */}
                    <div className="flex flex-col gap-3 lg:col-span-7">
                        <div className="relative aspect-[4/3] w-full overflow-hidden bg-muted sm:aspect-16/9">
                            <img
                                src={imagenes[fotoActiva] ?? imagenes[0]}
                                alt={service.nombre}
                                className="h-full w-full object-cover"
                            />
                            {service.precio !== undefined &&
                                service.precio !== null &&
                                Number(service.precio) > 0 && (
                                    <div className="absolute right-4 bottom-4 flex items-center gap-1.5 rounded-full border border-white/20 bg-foreground/95 px-3.5 py-1 text-sm font-black text-background shadow-lg backdrop-blur-md">
                                        <Tag className="size-4" />
                                        <span>
                                            {service.moneda || '$'}
                                            {Number(service.precio).toFixed(2)}
                                        </span>
                                    </div>
                                )}
                        </div>

                        {/* Miniaturas si hay múltiples imágenes */}
                        {imagenes.length > 1 && (
                            <div className="flex items-center gap-2 overflow-x-auto pb-1">
                                {imagenes.map((img, idx) => (
                                    <Button
                                        key={img}
                                        type="button"
                                        variant="outline"
                                        aria-label={'Ver foto ' + (idx + 1)}
                                        aria-pressed={fotoActiva === idx}
                                        onClick={() => setFotoActiva(idx)}
                                        className="relative aspect-16/9 h-16 shrink-0 overflow-hidden rounded-sm border border-border bg-muted p-0 aria-pressed:border-primary"
                                    >
                                        <img
                                            src={img}
                                            alt={`${service.nombre} ${idx + 1}`}
                                            className="h-full w-full object-cover"
                                        />
                                    </Button>
                                ))}
                            </div>
                        )}
                    </div>

                    {/* Información y Acciones (5 cols) */}
                    <div className="flex flex-col justify-between border-t-2 border-[#a18459] pt-5 lg:col-span-5">
                        <div>
                            <h1 className="mt-2 font-serif text-4xl font-medium tracking-tight text-foreground sm:text-5xl">
                                {service.nombre}
                            </h1>

                            {service.descripcion && (
                                <p className="mt-3 text-sm leading-relaxed text-muted-foreground">
                                    {service.descripcion}
                                </p>
                            )}
                            {!!service.duracion_minutos && (
                                <p className="mt-3 text-sm text-muted-foreground">
                                    Duración aproximada ·{' '}
                                    {service.duracion_minutos} min
                                </p>
                            )}
                        </div>

                        {/* Botones de Acción */}
                        <div className="mt-8 flex flex-col gap-3 border-t border-border/60 pt-6">
                            {service.reserva_en_linea && (
                                <a
                                    href="#reservar-servicio"
                                    className={buttonVariants({
                                        className: 'min-h-11',
                                    })}
                                >
                                    <CalendarDays
                                        aria-hidden="true"
                                        className="size-4"
                                    />
                                    Reservar servicio
                                </a>
                            )}
                            {telefonoWhatsApp && (
                                <a
                                    href={`https://wa.me/${telefonoWhatsApp}?text=${mensajeWhatsApp}`}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="flex w-full cursor-pointer items-center justify-center gap-2 rounded-2xl border border-border bg-background py-3.5 text-sm font-semibold text-foreground transition-colors hover:bg-muted"
                                >
                                    <MessageCircle className="size-4" />
                                    <span>Consultar por WhatsApp</span>
                                </a>
                            )}

                            <Button
                                type="button"
                                variant="outline"
                                onClick={alAbrirConsulta}
                                className="flex w-full cursor-pointer items-center justify-center gap-2 rounded-2xl border border-border py-3 text-xs font-bold text-foreground shadow-xs transition-all hover:bg-muted active:scale-95"
                            >
                                <MessageSquare className="size-3.5" />
                                <span>Solicitar cotización</span>
                            </Button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default ServicioDetalleHero;
