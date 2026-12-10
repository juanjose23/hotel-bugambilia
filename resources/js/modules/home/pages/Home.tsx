import { Head, Link } from '@inertiajs/react';
import { Hotel, LayoutGrid, SlidersHorizontal } from 'lucide-react';
import { useMemo, useState } from 'react';
import { BookingCtaBanner } from '@/modules/home/components/BookingCtaBanner';
import { CategoryBar } from '@/modules/home/components/CategoryBar';
import { HomeTarifasTable } from '@/modules/home/components/data-table/HomeTarifasTable';
import { FilterSheet } from '@/modules/home/components/FilterSheet';
import { Hero } from '@/modules/home/components/Hero';
import { ServicesSection } from '@/modules/home/components/ServicesSection';
import { mapearResumenTarifasHome } from '@/modules/home/mappers';
import type { PropiedadesHomePage } from '@/modules/home/types';
import { CatalogEmptyState } from '@/modules/shared/components/CatalogEmptyState';
import { RoomCard } from '@/modules/shared/components/RoomCard';
import { Button, buttonVariants } from '@/modules/shared/components/ui/button';
import { useFiltrosHabitaciones } from '@/modules/shared/hooks/useFiltrosHabitaciones';

export const Home = ({
    hotelInfo,
    habitaciones = [],
    servicios = [],
    espacios = [],
    filtrosDisponibles = {
        categorias: [],
        servicios: [],
        capacidades: [1, 2, 3, 4],
        precioMin: 35,
        precioMax: 150,
    },
}: PropiedadesHomePage) => {
    const {
        filtros,
        setFiltros,
        sheetFiltrosAbierto,
        setSheetFiltrosAbierto,
        totalFiltrosActivos,
        habitacionesFiltradas,
        manejarReset,
    } = useFiltrosHabitaciones({ habitaciones, filtrosDisponibles });

    const nombre =
        typeof hotelInfo?.nombre === 'string'
            ? hotelInfo.nombre
            : 'Hotel Bugambilias';

    const [vistaMobileGrid, setVistaMobileGrid] = useState(false);
    const resumenTarifas = useMemo(
        () => mapearResumenTarifasHome(habitacionesFiltradas),
        [habitacionesFiltradas],
    );

    return (
        <div className="min-h-screen bg-background font-sans">
            <Head title="Habitaciones y reservas en Estelí">
                <meta
                    name="description"
                    content="Reserva en Hotel Bugambilias Estelí. Habitaciones de lujo, piscina tropical, restaurante Absoluto y servicio de primera categoría."
                />
            </Head>

            {/* Hero Principal con Cápsula de Búsqueda RHF */}
            <Hero
                nombre={nombre}
                categorias={filtrosDisponibles.categorias}
                capacidades={filtrosDisponibles.capacidades}
            />

            {/* Barra de Categorías Dinámicas con Botón de Filtros */}
            <CategoryBar
                categoriaActiva={filtros.categoria}
                alSeleccionarCategoria={(cat) =>
                    setFiltros((prev) => ({ ...prev, categoria: cat }))
                }
                categorias={filtrosDisponibles.categorias}
                alAbrirFiltros={() => setSheetFiltrosAbierto(true)}
                totalFiltrosActivos={totalFiltrosActivos}
            />

            {/* Sheet Lateral con Filtros Dinámicos */}
            <FilterSheet
                abierto={sheetFiltrosAbierto}
                alCerrar={() => setSheetFiltrosAbierto(false)}
                filtros={filtros}
                alCambiarFiltros={setFiltros}
                alResetearFiltros={manejarReset}
                filtrosDisponibles={filtrosDisponibles}
                totalResultados={habitacionesFiltradas.length}
            />

            {/* Listado de Habitaciones con Soporte Anti-Scroll Móvil */}
            <section
                id="seccion-habitaciones"
                aria-label="Catálogo de Habitaciones y Suites"
                className="py-6 md:py-10"
            >
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="mb-5 flex items-center justify-between">
                        <div>
                            <h2 className="font-serif text-2xl font-semibold tracking-tight text-foreground sm:text-4xl">
                                Habitaciones y suites
                            </h2>
                            <p className="text-xs text-muted-foreground sm:text-sm">
                                {habitacionesFiltradas.length}{' '}
                                {habitacionesFiltradas.length === 1
                                    ? 'habitación en el catálogo'
                                    : 'habitaciones en el catálogo'}
                            </p>
                        </div>

                        {/* Botón de alternancia de vista móvil */}
                        <div className="flex items-center gap-2">
                            <Button
                                type="button"
                                variant="outline"
                                size="icon"
                                onClick={() =>
                                    setVistaMobileGrid(!vistaMobileGrid)
                                }
                                aria-label={
                                    vistaMobileGrid
                                        ? 'Cambiar a carrusel'
                                        : 'Cambiar a cuadrícula'
                                }
                                className="flex size-9 rounded-full sm:hidden"
                            >
                                {vistaMobileGrid ? (
                                    <SlidersHorizontal className="size-4" />
                                ) : (
                                    <LayoutGrid className="size-4" />
                                )}
                            </Button>
                        </div>
                    </div>

                    {/* Estados de Resultados */}
                    {habitacionesFiltradas.length === 0 ? (
                        <CatalogEmptyState
                            icon={<Hotel className="size-6" />}
                            title="No se encontraron habitaciones"
                            description="Prueba ajustando los filtros de precio, capacidad o amenidades."
                            actionLabel="Restablecer filtros"
                            onAction={manejarReset}
                        />
                    ) : (
                        <div
                            className={
                                vistaMobileGrid
                                    ? 'grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4'
                                    : '-mx-4 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-3 sm:mx-0 sm:grid sm:grid-cols-2 sm:overflow-visible sm:px-0 sm:pb-0 lg:grid-cols-3 xl:grid-cols-4'
                            }
                        >
                            {habitacionesFiltradas.map((room) => (
                                <div
                                    key={room.id}
                                    className={
                                        vistaMobileGrid
                                            ? 'min-w-0'
                                            : 'w-[min(80vw,280px)] shrink-0 snap-center sm:w-auto'
                                    }
                                >
                                    <RoomCard room={room} />
                                </div>
                            ))}
                        </div>
                    )}

                    {/* Botón Ver Todas */}
                    {habitacionesFiltradas.length > 0 && (
                        <div className="mt-6 flex justify-center">
                            <Link
                                href="/habitaciones"
                                className={buttonVariants({
                                    variant: 'outline',
                                    className:
                                        'rounded-full px-6 text-xs font-semibold',
                                })}
                            >
                                <Hotel className="size-3.5 text-primary" />
                                <span>Ver todas las habitaciones</span>
                            </Link>
                        </div>
                    )}

                    {resumenTarifas.length > 0 && (
                        <div className="mt-10">
                            <HomeTarifasTable rows={resumenTarifas} />
                        </div>
                    )}
                </div>
            </section>

            {/* Espacios Bugambilias & Amenidades desde BD */}
            <ServicesSection espacios={espacios} servicios={servicios} />

            {/* Banner de Reserva Directa & Preguntas Frecuentes */}
            <BookingCtaBanner />
        </div>
    );
};

export default Home;
