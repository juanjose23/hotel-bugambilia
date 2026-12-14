import { PublicCatalogHero } from '@/modules/shared/components/PublicCatalogHero';

export const HabitacionHero = ({
    totalHabitaciones = 0,
}: {
    totalHabitaciones?: number;
}) => (
    <PublicCatalogHero
        titulo="Habitaciones y suites"
        descripcion="Explora las opciones de estancia y consulta la disponibilidad para tus fechas."
        imagen="/images/hero-secondary.webp"
    >
        {totalHabitaciones > 0 && (
            <p className="mt-4 text-sm font-medium text-emerald-100">
                {totalHabitaciones}{' '}
                {totalHabitaciones === 1
                    ? 'opción en el catálogo'
                    : 'opciones en el catálogo'}
            </p>
        )}
    </PublicCatalogHero>
);

export default HabitacionHero;
