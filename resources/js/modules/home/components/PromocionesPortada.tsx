import { Link } from '@inertiajs/react';
import { ArrowUpRight } from 'lucide-react';
import {
    formatearVigenciaPromocion,
    obtenerTextoDescuentoPromocion,
    obtenerUrlDetallePromocion,
} from '@/modules/promociones/utils';
import type { PromocionHomeItem } from '../interfaces';

export function PromocionesPortada({
    promociones,
}: {
    promociones: PromocionHomeItem[];
}) {
    if (promociones.length === 0) {
        return null;
    }

    return (
        <section
            aria-labelledby="titulo-promociones-home"
            className="home-offers site-container"
        >
            <div className="home-offers-board">
                <div className="home-offers-heading">
                    <h2 id="titulo-promociones-home" className="font-serif">
                        Promociones vigentes
                    </h2>
                    <Link
                        href="/promociones"
                        className="inline-flex min-h-11 items-center gap-2 text-sm font-semibold underline underline-offset-4"
                    >
                        Ver todas las promociones{' '}
                        <ArrowUpRight className="size-4" aria-hidden="true" />
                    </Link>
                </div>
                <ul className="home-offers-list">
                    {promociones.slice(0, 3).map((promocion) => {
                        const descuento =
                            obtenerTextoDescuentoPromocion(promocion);

                        return (
                            <li key={promocion.id}>
                                <Link
                                    href={obtenerUrlDetallePromocion(promocion)}
                                    className="home-offer"
                                >
                                    <img
                                        src={
                                            promocion.imagen ||
                                            '/images/hero-secondary.webp'
                                        }
                                        alt=""
                                        width="96"
                                        height="112"
                                        decoding="async"
                                    />
                                    <div className="min-w-0">
                                        {descuento && (
                                            <p className="mb-1 text-xs font-semibold text-primary">
                                                {descuento}
                                            </p>
                                        )}
                                        <h3 className="font-serif text-xl leading-tight">
                                            {promocion.nombre}
                                        </h3>
                                        <p className="mt-1 text-xs text-muted-foreground">
                                            {formatearVigenciaPromocion(
                                                promocion,
                                            )}
                                        </p>
                                        <p className="mt-2 text-sm text-muted-foreground">
                                            {promocion.moneda}{' '}
                                            {new Intl.NumberFormat(
                                                'es-NI',
                                            ).format(promocion.precio_final)}
                                        </p>
                                    </div>
                                </Link>
                            </li>
                        );
                    })}
                </ul>
            </div>
        </section>
    );
}
