import { Link } from '@inertiajs/react';
import { Send } from 'lucide-react';
import { buttonVariants } from '@/modules/shared/components/ui/button';
import { CANTIDAD_INCLUIDOS_EN_TARJETA } from '../constants';
import type { PromocionItem } from '../interfaces';
import {
    obtenerImagenPromocion,
    obtenerTextoDescuentoPromocion,
    obtenerUrlDetallePromocion,
    obtenerUrlReservaPromocion,
} from '../utils';
import { PromocionDatos } from './PromocionDatos';
import { PromocionIncluidos } from './PromocionIncluidos';
import { PromocionPrecio } from './PromocionPrecio';

interface PromocionCardProps {
    promocion: PromocionItem;
}

export function PromocionCard({ promocion }: PromocionCardProps) {
    const descuento = obtenerTextoDescuentoPromocion(promocion);
    const urlReserva = obtenerUrlReservaPromocion(promocion);
    const incluidos =
        (promocion.items?.filter((item) => item.incluido).length ?? 0) +
        (promocion.beneficios?.length ?? 0);

    return (
        <article className="group flex h-full flex-col overflow-hidden border border-border bg-card transition-colors hover:border-primary/40">
            <div className="relative aspect-[16/10] overflow-hidden bg-muted">
                <img
                    src={obtenerImagenPromocion(promocion)}
                    alt={promocion.nombre}
                    loading="lazy"
                    decoding="async"
                    className="h-full w-full object-cover motion-safe:transition-transform motion-safe:duration-700 motion-safe:group-hover:scale-[1.04]"
                />
                <span className="absolute top-4 left-4 max-w-[75%] rounded-full bg-background/95 px-3 py-1.5 text-xs font-semibold text-foreground shadow-sm backdrop-blur-md">
                    {promocion.tipo}
                </span>
                {descuento && (
                    <p className="absolute bottom-4 left-4 rounded-xl bg-primary px-3 py-2 text-sm font-bold text-primary-foreground">
                        {descuento}
                    </p>
                )}
            </div>

            <div className="flex flex-1 flex-col p-6">
                <div className="grid gap-2">
                    <h2 className="font-serif text-[1.55rem] leading-[1.15] font-semibold tracking-tight text-balance text-foreground">
                        {promocion.nombre}
                    </h2>
                    <PromocionPrecio promocion={promocion} compact />
                </div>

                <p className="mt-3 line-clamp-3 text-sm leading-relaxed text-muted-foreground">
                    {promocion.descripcion}
                </p>

                <div className="mt-4">
                    <PromocionDatos promocion={promocion} />
                </div>

                {incluidos > 0 && (
                    <div className="mt-5 border-t border-border/70 pt-4">
                        <PromocionIncluidos
                            promocion={promocion}
                            limite={CANTIDAD_INCLUIDOS_EN_TARJETA}
                            compact
                        />
                    </div>
                )}

                <div className="mt-auto pt-6">
                    <div className="grid grid-cols-[auto_minmax(0,1fr)] gap-2">
                        <Link
                            href={obtenerUrlDetallePromocion(promocion)}
                            aria-label={`Ver detalles de ${promocion.nombre}`}
                            className={buttonVariants({
                                variant: 'outline',
                                size: 'lg',
                                className: 'min-h-11 rounded-xl px-4',
                            })}
                        >
                            Detalles
                        </Link>
                        <Link
                            href={urlReserva}
                            aria-label={`Reservar ${promocion.nombre}`}
                            className={buttonVariants({
                                size: 'lg',
                                className: 'min-h-11 rounded-xl px-4',
                            })}
                        >
                            <Send className="mr-2 size-4" aria-hidden="true" />
                            Reservar oferta
                        </Link>
                    </div>
                </div>
            </div>
        </article>
    );
}
