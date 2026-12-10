import { PublicCatalogHero } from '@/modules/shared/components/PublicCatalogHero';

export const PromocionHero = ({
    totalPromociones = 0,
}: {
    totalPromociones?: number;
}) => (
    <PublicCatalogHero
        titulo="Promociones y paquetes"
        descripcion="Consulta las fechas, los servicios incluidos y las condiciones de cada promoción."
        imagen="/images/hero-main.webp"
    >
        {totalPromociones > 0 && (
            <p className="mt-4 text-sm font-medium text-emerald-100">
                {totalPromociones}{' '}
                {totalPromociones === 1
                    ? 'promoción publicada'
                    : 'promociones publicadas'}
            </p>
        )}
    </PublicCatalogHero>
);

export default PromocionHero;
