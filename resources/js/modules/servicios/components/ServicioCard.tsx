import { Link } from '@inertiajs/react';
import { ArrowRight, Tag } from 'lucide-react';
import { DynamicIcon } from '@/modules/shared/components/DynamicIcon';
import type { ServicioItem } from '../dtos';

interface PropsServicioCard {
    servicio: ServicioItem;
}

export const ServicioCard = ({ servicio }: PropsServicioCard) => {
    const enlaceDetalle = servicio.slug
        ? `/servicios/${servicio.slug}`
        : `/servicios/${servicio.id}`;

    return (
        <div className="group flex flex-col overflow-hidden rounded-2xl border border-border bg-card">
            {/* Imagen con Aspect Ratio 16:9 */}
            <div className="relative aspect-16/9 w-full overflow-hidden bg-muted">
                <img
                    src={servicio.imagen || '/images/service-kitchen.webp'}
                    alt={servicio.nombre}
                    className="h-full w-full object-cover motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:scale-[1.03]"
                    loading="lazy"
                />
                {servicio.categoria && (
                    <span className="absolute top-3.5 left-3.5 rounded-full border border-white/20 bg-background/90 px-3 py-0.5 text-[11px] font-black text-foreground shadow-xs backdrop-blur-md">
                        {servicio.categoria}
                    </span>
                )}

                {servicio.precio !== undefined &&
                servicio.precio !== null &&
                Number(servicio.precio) > 0 ? (
                    <span className="absolute right-3.5 bottom-3.5 flex items-center gap-1 rounded-full border border-white/20 bg-foreground/90 px-2.5 py-0.5 text-xs font-black text-background shadow-xs backdrop-blur-md">
                        <Tag className="size-3" />
                        <span>
                            {servicio.moneda || '$'}
                            {Number(servicio.precio).toFixed(2)}
                        </span>
                    </span>
                ) : (
                    <span className="absolute right-3.5 bottom-3.5 flex items-center gap-1.5 rounded-full border border-white/20 bg-primary/90 px-2.5 py-0.5 text-xs font-black text-primary-foreground shadow-xs backdrop-blur-md">
                        <DynamicIcon
                            name={servicio.icono}
                            fallback="ConciergeBell"
                            className="size-3"
                        />
                        <span>Consultar tarifa</span>
                    </span>
                )}
            </div>

            {/* Contenido */}
            <div className="flex flex-1 flex-col justify-between p-4 sm:p-5">
                <div>
                    <div className="flex items-center gap-2">
                        {servicio.icono && (
                            <div className="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                                <DynamicIcon
                                    name={servicio.icono}
                                    className="size-4"
                                />
                            </div>
                        )}
                        <h3 className="text-lg font-black tracking-tight text-foreground transition-colors group-hover:text-primary sm:text-xl">
                            {servicio.nombre}
                        </h3>
                    </div>
                    {servicio.descripcion && (
                        <p className="mt-2 line-clamp-3 text-sm leading-relaxed text-muted-foreground">
                            {servicio.descripcion}
                        </p>
                    )}
                </div>

                <div className="mt-6 flex items-center justify-between border-t border-border/60 pt-4">
                    <Link
                        href={enlaceDetalle}
                        aria-label={`Ver detalles de ${servicio.nombre}`}
                        className="inline-flex min-h-11 items-center gap-1.5 text-xs font-black text-primary hover:underline"
                    >
                        <span>Ver detalles</span>
                        <ArrowRight className="size-3.5 transition-transform group-hover:translate-x-1" />
                    </Link>
                </div>
            </div>
        </div>
    );
};

export default ServicioCard;
