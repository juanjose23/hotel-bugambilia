import { Link } from '@inertiajs/react';
import { PublicCatalogHero } from '@/modules/shared/components/PublicCatalogHero';
import { buttonVariants } from '@/modules/shared/components/ui/button';
import type { RestauranteData } from '../types';

interface PropsRestauranteHero {
    restaurante: RestauranteData;
}

const enlaceSecundario =
    'inline-flex min-h-11 items-center gap-2 px-2 text-sm font-semibold text-primary underline-offset-4 hover:underline focus-visible:ring-2 focus-visible:ring-ring';

export const RestauranteHero = ({ restaurante }: PropsRestauranteHero) => (
    <PublicCatalogHero
        titulo={restaurante.nombre}
        descripcion={restaurante.descripcion}
        imagen={restaurante.imagenes?.[0] || '/images/restaurant-hero.jpg'}
    >
        {(restaurante.tipo_cocina || restaurante.capacidad > 0) && (
            <p className="mt-4 flex flex-wrap gap-x-4 gap-y-1 text-sm text-muted-foreground">
                {restaurante.tipo_cocina && (
                    <span>{restaurante.tipo_cocina}</span>
                )}
                {restaurante.capacidad > 0 && (
                    <span>Capacidad de {restaurante.capacidad} personas</span>
                )}
            </p>
        )}
        <div className="mt-6 flex flex-wrap gap-2">
            <Link
                href="/restaurante/reservar"
                className={buttonVariants({
                    className: 'min-h-11 rounded-sm px-4',
                })}
            >
                Reservar mesa
            </Link>
            <a href="#menu-restaurante" className={enlaceSecundario}>
                Ver menú
            </a>
            <Link href="/contacto" className={enlaceSecundario}>
                Recepción
            </Link>
        </div>
    </PublicCatalogHero>
);

export default RestauranteHero;
