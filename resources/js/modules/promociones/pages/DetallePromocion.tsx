import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowLeft, ArrowRight } from 'lucide-react';
import { PromocionDetallePageSkeleton } from '@/modules/shared/components/skeletons';
import { buttonVariants } from '@/modules/shared/components/ui/button';
import {
    Carousel,
    CarouselContent,
    CarouselItem,
    CarouselNext,
    CarouselPrevious,
} from '@/modules/shared/components/ui/carousel';
import { conservarSeleccionReserva } from '@/modules/shared/utils/seleccionReserva';
import { PromocionDatos } from '../components/PromocionDatos';
import { PromocionIncluidos } from '../components/PromocionIncluidos';
import { PromocionPrecio } from '../components/PromocionPrecio';
import type { PromocionItem } from '../interfaces';
import { obtenerGaleriaPromocion, obtenerUrlReservaPromocion } from '../utils';

export function DetallePromocion({ promocion }: { promocion: PromocionItem }) {
    const { url } = usePage();

    if (!promocion) {
        return <PromocionDetallePageSkeleton />;
    }

    const fotos = obtenerGaleriaPromocion(promocion);
    const reservar = conservarSeleccionReserva(
        obtenerUrlReservaPromocion(promocion),
        url,
    );

    return (
        <div className="site-container pt-4 pb-32 md:pb-12">
            <Head title={promocion.nombre} />
            <Link
                href="/promociones"
                className="inline-flex min-h-11 items-center gap-2 text-sm font-medium text-primary hover:underline"
            >
                <ArrowLeft className="size-4" aria-hidden="true" />
                Todas las promociones
            </Link>
            <header className="mt-3 mb-6 max-w-4xl">
                <h1 className="font-serif text-4xl leading-tight font-medium tracking-tight text-balance sm:text-6xl">
                    {promocion.nombre}
                </h1>
                <div className="mt-4">
                    <PromocionDatos promocion={promocion} />
                </div>
            </header>

            <div className="grid items-start gap-7 lg:grid-cols-[minmax(0,1fr)_minmax(17rem,22rem)] lg:gap-12">
                <div className="min-w-0">
                    <Carousel
                        aria-label="Fotografías de la promoción"
                        className="overflow-hidden bg-muted"
                    >
                        <CarouselContent className="ml-0">
                            {fotos.map((foto, indice) => (
                                <CarouselItem key={foto} className="pl-0">
                                    <img
                                        src={foto}
                                        alt={
                                            promocion.nombre +
                                            ', foto ' +
                                            (indice + 1)
                                        }
                                        className="aspect-[5/4] w-full object-cover sm:aspect-[16/9]"
                                        loading={
                                            indice === 0 ? 'eager' : 'lazy'
                                        }
                                    />
                                </CarouselItem>
                            ))}
                        </CarouselContent>
                        {fotos.length > 1 && (
                            <div className="absolute right-3 bottom-3 flex gap-2">
                                <CarouselPrevious
                                    aria-label="Foto anterior"
                                    className="static size-11 bg-card! text-foreground!"
                                />
                                <CarouselNext
                                    aria-label="Foto siguiente"
                                    className="static size-11 bg-card! text-foreground!"
                                />
                            </div>
                        )}
                    </Carousel>
                    <div className="space-y-6 py-6 sm:py-9">
                        {promocion.descripcion && (
                            <p className="max-w-prose text-base leading-relaxed text-muted-foreground sm:text-lg">
                                {promocion.descripcion}
                            </p>
                        )}
                        <PromocionIncluidos promocion={promocion} />
                        {promocion.condiciones && (
                            <section
                                aria-labelledby="promocion-condiciones"
                                className="border-t border-border pt-5"
                            >
                                <h2
                                    id="promocion-condiciones"
                                    className="font-serif text-2xl"
                                >
                                    Condiciones de la oferta
                                </h2>
                                <p className="mt-3 max-w-prose leading-relaxed whitespace-pre-line text-muted-foreground">
                                    {promocion.condiciones}
                                </p>
                            </section>
                        )}
                    </div>
                </div>

                <aside
                    aria-label="Tarifa y reserva"
                    className="border border-border bg-card p-5 sm:p-7 lg:sticky lg:top-24"
                >
                    <h2 className="mb-4 font-serif text-2xl">
                        Tarifa de la oferta
                    </h2>
                    <PromocionPrecio promocion={promocion} />
                    <p className="mt-4 text-sm leading-relaxed text-muted-foreground">
                        El total se confirma según las fechas y la
                        disponibilidad.
                    </p>
                    <Link
                        href={reservar}
                        className={buttonVariants({
                            size: 'lg',
                            className:
                                'mt-6 min-h-12 w-full justify-between rounded-sm',
                        })}
                    >
                        Consultar fechas{' '}
                        <ArrowRight className="size-4" aria-hidden="true" />
                    </Link>
                    <Link
                        href="/contacto"
                        className="mt-3 inline-flex min-h-11 items-center text-sm font-medium text-primary underline underline-offset-4"
                    >
                        Consultar con recepción
                    </Link>
                </aside>
            </div>
            <div className="fixed inset-x-0 bottom-[calc(4rem+env(safe-area-inset-bottom))] z-30 border-t border-border bg-background px-4 py-2 md:hidden">
                <Link
                    href={reservar}
                    className={buttonVariants({
                        className: 'min-h-11 w-full rounded-sm',
                    })}
                >
                    Consultar fechas
                </Link>
            </div>
        </div>
    );
}

export default DetallePromocion;
