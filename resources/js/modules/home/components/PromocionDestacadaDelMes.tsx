import { Link } from '@inertiajs/react';
import { Send } from 'lucide-react';
import {
    obtenerTextoDescuentoPromocion,
    obtenerUrlDetallePromocion,
} from '@/modules/promociones/utils';
import { buttonVariants } from '@/modules/shared/components/ui/button';
import type { PromocionHomeItem } from '../interfaces';

interface PromocionDestacadaDelMesProps {
    promocion: PromocionHomeItem;
}

export function PromocionDestacadaDelMes({
    promocion,
}: PromocionDestacadaDelMesProps) {
    const descuento = obtenerTextoDescuentoPromocion(promocion);

    return (
        <section
            id="promociones"
            aria-label="Promoción destacada del mes"
            className="py-12 md:py-20"
        >
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div className="relative overflow-hidden rounded-lg bg-[#42152d] text-white md:flex md:items-center">
                    <div className="px-4 py-8 sm:px-6 sm:py-12 md:w-1/2 lg:px-10 lg:py-16">
                        <div className="mb-4 flex items-center gap-2">
                            <span className="relative flex h-1.5 w-1.5 rounded-full bg-bugambilia-400" />
                            <span className="text-xs font-semibold text-[#f3cbdc] sm:text-sm">
                                Destacado del mes
                            </span>
                        </div>
                        <h2 className="font-serif text-3xl leading-[1.05] font-bold text-balance text-white sm:text-4xl lg:text-5xl">
                            {promocion.nombre}
                        </h2>
                        <p className="mt-4 max-w-md text-sm leading-relaxed text-white/90 sm:text-base">
                            {promocion.descripcion}
                        </p>
                        {descuento && (
                            <p className="mt-6 inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/20 px-3 py-1 text-xs font-bold text-white sm:px-3.5 sm:py-1.5 sm:text-xs">
                                {descuento}
                            </p>
                        )}
                        <div className="mt-10 flex flex-col sm:flex-row sm:gap-3">
                            <Link
                                href={obtenerUrlDetallePromocion(promocion)}
                                className={buttonVariants({
                                    variant: 'outline',
                                    size: 'lg',
                                    className:
                                        'w-full flex-1 items-center justify-center gap-2.5 border border-white/20 bg-white/10 font-bold text-white hover:bg-white/20 sm:w-auto',
                                })}
                            >
                                <Send className="size-5" aria-hidden="true" />
                                <span>Ver detalles</span>
                            </Link>
                            <Link
                                href={promocion.url_reserva}
                                className={buttonVariants({
                                    size: 'lg',
                                    className:
                                        'w-full flex-1 items-center justify-center gap-2.5 bg-white font-bold text-bugambilia-600 transition-colors hover:bg-bugambilia-50 sm:w-auto',
                                })}
                            >
                                <Send className="size-5" aria-hidden="true" />
                                <span>Reservar esta oferta</span>
                            </Link>
                        </div>
                    </div>
                    <div className="relative h-full min-h-[20rem] sm:min-h-[26rem] md:aspect-auto md:min-h-[32rem] md:w-1/2">
                        <img
                            src={promocion.imagen}
                            alt={promocion.nombre}
                            className="h-full w-full object-cover object-center"
                        />
                        <span className="absolute top-4 left-4 max-w-[75%] rounded-full border border-white/20 bg-background/90 px-2 py-0.5 text-[9px] font-bold text-foreground shadow-xs backdrop-blur-md sm:px-2.5 sm:py-1 sm:text-xs">
                            {promocion.tipo}
                        </span>
                        {descuento && (
                            <p className="absolute right-4 bottom-4 rounded-xl bg-bugambilia-600 px-3 py-1.5 text-xs font-bold text-white shadow-lg sm:px-3.5 sm:py-2 sm:text-sm">
                                {descuento}
                            </p>
                        )}
                    </div>
                </div>
            </div>
        </section>
    );
}
