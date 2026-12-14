import { Link } from '@inertiajs/react';
import { Send } from 'lucide-react';
import { obtenerTextoDescuentoPromocion } from '@/modules/promociones/utils';
import { obtenerUrlDetallePromocion } from '@/modules/promociones/utils';
import { buttonVariants } from '@/modules/shared/components/ui/button';
import type { PromocionHomeItem } from '../interfaces';

interface PromocionesCarouselProps {
    promociones: PromocionHomeItem[];
}

export function PromocionesCarousel({ promociones }: PromocionesCarouselProps) {
    if (promociones.length === 0) {
        return null;
    }

    return (
        <section
            aria-labelledby="titulo-promociones-home"
            className="pb-12 md:pb-20"
        >
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div className="mb-6 flex items-center justify-between sm:mb-8">
                    <div className="flex flex-col gap-2">
                        <h2
                            id="titulo-promociones-home"
                            className="font-serif text-3xl leading-[1.1] font-medium text-foreground sm:text-4xl"
                        >
                            Más promociones
                        </h2>
                    </div>
                    <Link
                        href="/promociones"
                        className="inline-flex items-center gap-1.5 text-xs font-bold text-bugambilia-600 hover:underline sm:text-sm"
                    >
                        <span>Ver todas</span>
                        <Send className="size-4" aria-hidden="true" />
                    </Link>
                </div>

                <div className="grid grid-cols-1 gap-4 sm:gap-6 lg:grid-cols-2 xl:grid-cols-3">
                    {promociones.map((promocion) => {
                        const descuento =
                            obtenerTextoDescuentoPromocion(promocion);

                        return (
                            <article
                                key={promocion.id}
                                className="group flex flex-col overflow-hidden rounded-xl border border-border bg-card transition-all duration-300 hover:border-bugambilia-200/50"
                            >
                                <div className="relative aspect-[4/3] w-full overflow-hidden rounded-t-xl bg-muted">
                                    <img
                                        src={promocion.imagen}
                                        alt={promocion.nombre}
                                        loading="lazy"
                                        decoding="async"
                                        className="h-full w-full object-cover"
                                    />
                                    {descuento && (
                                        <p className="absolute bottom-3 left-3 rounded-xl bg-bugambilia-600 px-2.5 py-1 text-[10px] font-bold text-white shadow-md sm:px-3 sm:py-1.5 sm:text-xs">
                                            {descuento}
                                        </p>
                                    )}
                                </div>

                                <div className="flex flex-1 flex-col p-4">
                                    <h3 className="font-serif text-lg leading-[1.2] font-bold tracking-tight text-foreground sm:text-xl">
                                        {promocion.nombre}
                                    </h3>
                                    <p className="mt-2 line-clamp-2 text-sm leading-relaxed text-muted-foreground">
                                        {promocion.descripcion}
                                    </p>

                                    <div className="mt-auto pt-4">
                                        <div className="flex items-baseline gap-1">
                                            <span className="font-serif text-xl font-bold text-bugambilia-600 sm:text-2xl">
                                                {promocion.moneda}{' '}
                                                {promocion.precio_final}
                                            </span>
                                            <span className="text-xs text-muted-foreground sm:text-sm">
                                                paquete
                                            </span>
                                        </div>
                                        <div className="mt-3 grid grid-cols-[auto_minmax(0,1fr)] gap-2 sm:mt-4">
                                            <Link
                                                href={obtenerUrlDetallePromocion(
                                                    promocion,
                                                )}
                                                aria-label={`Ver detalles de ${promocion.nombre}`}
                                                className={buttonVariants({
                                                    variant: 'outline',
                                                    size: 'sm',
                                                    className:
                                                        'min-h-9 rounded-xl px-3 text-xs font-bold sm:min-h-10 sm:text-sm',
                                                })}
                                            >
                                                Detalles
                                            </Link>
                                            <Link
                                                href={promocion.url_reserva}
                                                aria-label={`Reservar ${promocion.nombre}`}
                                                className={buttonVariants({
                                                    size: 'sm',
                                                    className:
                                                        'min-h-9 rounded-xl px-3 text-xs font-bold sm:min-h-10 sm:text-sm',
                                                })}
                                            >
                                                <Send
                                                    className="mr-1.5 size-3 sm:size-3.5"
                                                    aria-hidden="true"
                                                />
                                                Reservar
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        );
                    })}
                </div>
            </div>
        </section>
    );
}
