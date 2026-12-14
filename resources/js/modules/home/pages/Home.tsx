import { Head, Link, usePage } from '@inertiajs/react';
import { BookingCtaBanner } from '../components/BookingCtaBanner';
import { CategoryBar } from '../components/CategoryBar';
import { FilterSheet } from '../components/FilterSheet';
import { HomeBusquedaForm } from '../components/forms/HomeBusquedaForm';
import { HabitacionesSection } from '../components/HabitacionesSection';
import { Hero } from '../components/Hero';
import { PromocionesPortada } from '../components/PromocionesPortada';
import { ServicesSection } from '../components/ServicesSection';
import { FILTROS_HOME_POR_DEFECTO } from '../constants';
import { useHomeHabitaciones } from '../hooks/useHomeHabitaciones';
import type { HomePageProps } from '../interfaces';
import '../home.css';

export const Home = ({
    hotelInfo,
    habitaciones = [],
    servicios = [],
    espacios = [],
    promociones = [],
    filtrosDisponibles = FILTROS_HOME_POR_DEFECTO,
}: HomePageProps) => {
    const { restaurante_activo } = usePage().props;
    const {
        filtros,
        setFiltros,
        sheetFiltrosAbierto,
        setSheetFiltrosAbierto,
        totalFiltrosActivos,
        habitacionesFiltradas,
        manejarReset,
    } = useHomeHabitaciones({ habitaciones, filtrosDisponibles });

    const nombre =
        typeof hotelInfo?.nombre === 'string'
            ? hotelInfo.nombre
            : 'Hotel Bugambilias';

    return (
        <div className="home-landing">
            <Head title="Habitaciones y promociones en Estelí">
                <meta
                    name="description"
                    content="Reserva en Hotel Bugambilias Estelí. Habitaciones de lujo, piscina tropical, restaurante Absoluto y promociones activas para tu estancia."
                />
            </Head>

            <Hero nombre={nombre} />
            <HomeBusquedaForm
                categorias={filtrosDisponibles.categorias}
                capacidades={filtrosDisponibles.capacidades}
            />
            <PromocionesPortada promociones={promociones} />

            <FilterSheet
                abierto={sheetFiltrosAbierto}
                alCerrar={() => setSheetFiltrosAbierto(false)}
                filtros={filtros}
                alCambiarFiltros={setFiltros}
                alResetearFiltros={manejarReset}
                filtrosDisponibles={filtrosDisponibles}
                totalResultados={habitacionesFiltradas.length}
            />

            <HabitacionesSection
                habitaciones={habitacionesFiltradas}

                alResetearFiltros={manejarReset}
            >
                <CategoryBar
                    categoriaActiva={filtros.categoria}
                    alSeleccionarCategoria={(categoria) =>
                        setFiltros((previos) => ({ ...previos, categoria }))
                    }
                    categorias={filtrosDisponibles.categorias}
                    alAbrirFiltros={() => setSheetFiltrosAbierto(true)}
                    totalFiltrosActivos={totalFiltrosActivos}
                />
            </HabitacionesSection>

            <ServicesSection espacios={espacios} servicios={servicios} />

            {restaurante_activo && (
                <section
                    aria-labelledby="titulo-restaurante-home"
                    className="site-container py-8 sm:py-12"
                >
                    <div className="grid overflow-hidden rounded-2xl bg-accent md:grid-cols-2">
                        <img
                            src="/images/restaurant-hero.jpg"
                            alt="Restaurante Absoluto"
                            loading="lazy"
                            className="aspect-video h-full w-full object-cover md:aspect-auto"
                        />
                        <div className="grid content-center gap-4 p-6 sm:p-9">
                            <h2
                                id="titulo-restaurante-home"
                                className="font-serif text-3xl sm:text-4xl"
                            >
                                Restaurante Absoluto
                            </h2>
                            <p className="text-muted-foreground">
                                Consulta el menú, los horarios de servicio y la
                                disponibilidad de mesas.
                            </p>
                            <Link
                                href="/restaurante"
                                className="inline-flex min-h-11 w-fit items-center rounded-lg bg-primary px-4 text-sm font-semibold text-primary-foreground"
                            >
                                Ver menú y horarios
                            </Link>
                        </div>
                    </div>
                </section>
            )}
            <BookingCtaBanner />
        </div>
    );
};

export default Home;
