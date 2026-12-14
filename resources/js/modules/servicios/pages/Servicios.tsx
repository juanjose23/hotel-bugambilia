import { Head, Link } from '@inertiajs/react';
import { ConciergeBell, RotateCcw } from 'lucide-react';
import { ServicioCard } from '@/modules/servicios/components/ServicioCard';
import { ServicioFiltros } from '@/modules/servicios/components/ServicioFiltros';
import { useFiltrosServicios } from '@/modules/servicios/hooks/useFiltrosServicios';
import type { ServiciosPageProps } from '@/modules/servicios/interfaces';
import { PublicCatalogHero } from '@/modules/shared/components/PublicCatalogHero';
import { ServicioGridSkeleton } from '@/modules/shared/components/skeletons';
import { Button, buttonVariants } from '@/modules/shared/components/ui/button';

export const Servicios = ({
    services = [],
    categorias = [],
    selectedCategory = null,
    searchQuery = '',
    pagination,
}: ServiciosPageProps) => {
    const {
        filtros,
        serviciosFiltrados,
        isPending,
        manejarCambioCategoria,
        manejarCambioBusqueda,
        manejarSubmitBusqueda,
        manejarReset,
    } = useFiltrosServicios({
        services,
        selectedCategory,
        searchQuery,
    });

    return (
        <div className="min-h-screen bg-background font-sans">
            <Head>
                <title>
                    Servicios & Experiencias — Hotel Bugambilias Estelí
                </title>
                <meta
                    name="description"
                    content="Descubre todos los servicios de Hotel Bugambilias en Estelí: Restaurante Absoluto, piscina tropical, coctelería de autor y salones de eventos."
                />
            </Head>

            {/* Cabecera Hero */}
            <PublicCatalogHero
                titulo="Servicios del hotel"
                descripcion="Explora los servicios y experiencias que puedes agregar a tu estancia."
                imagen="/images/service-kitchen.webp"
            />

            {/* Filtros y Buscador */}
            <ServicioFiltros
                categorias={categorias}
                categoriaActiva={filtros.categoria}
                alSeleccionarCategoria={manejarCambioCategoria}
                busqueda={filtros.buscar}
                alCambiarBusqueda={manejarCambioBusqueda}
                alBuscar={manejarSubmitBusqueda}
                alLimpiar={manejarReset}
                totalResultados={pagination?.total ?? serviciosFiltrados.length}
            />

            {/* Catálogo de Servicios */}
            <div className="site-container px-4 py-6 sm:px-6 sm:py-10">
                {isPending ? (
                    <ServicioGridSkeleton cantidad={3} />
                ) : serviciosFiltrados.length === 0 ? (
                    <div className="flex flex-col items-center justify-center rounded-3xl border border-dashed border-border bg-card/40 py-16 text-center">
                        <ConciergeBell className="size-12 text-muted-foreground/40" />
                        <h3 className="mt-4 text-base font-black text-foreground">
                            No se encontraron servicios con estos filtros
                        </h3>
                        <p className="mt-1 max-w-sm text-xs text-muted-foreground">
                            Intenta con otra palabra clave o selecciona otra
                            categoría de servicios.
                        </p>
                        <Button
                            type="button"
                            onClick={manejarReset}
                            className="mt-5 cursor-pointer rounded-full bg-primary px-5 py-2 text-xs font-black text-primary-foreground shadow-sm hover:bg-primary/90"
                        >
                            <RotateCcw className="mr-1.5 size-3.5" />
                            <span>Limpiar filtros</span>
                        </Button>
                    </div>
                ) : (
                    <div className="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        {serviciosFiltrados.map((servicio) => (
                            <ServicioCard
                                key={servicio.id}
                                servicio={servicio}
                            />
                        ))}
                    </div>
                )}
                {pagination && pagination.last_page > 1 && (
                    <nav
                        aria-label="Páginas de servicios"
                        className="mt-6 flex flex-wrap items-center justify-center gap-3"
                    >
                        {pagination.prev_page_url && (
                            <Link
                                className={buttonVariants({
                                    variant: 'outline',
                                })}
                                href={pagination.prev_page_url}
                            >
                                Anterior
                            </Link>
                        )}
                        <span className="text-sm text-muted-foreground">
                            Página {pagination.current_page} de{' '}
                            {pagination.last_page}
                        </span>
                        {pagination.next_page_url && (
                            <Link
                                className={buttonVariants({
                                    variant: 'outline',
                                })}
                                href={pagination.next_page_url}
                            >
                                Siguiente
                            </Link>
                        )}
                    </nav>
                )}
            </div>
            <section
                aria-labelledby="servicios-preguntas"
                className="site-container border-t border-border py-8 sm:py-12"
            >
                <h2
                    id="servicios-preguntas"
                    className="mb-4 font-serif text-3xl"
                >
                    Preguntas sobre los servicios
                </h2>
                <div className="max-w-2xl divide-y divide-border">
                    <details className="py-3">
                        <summary className="min-h-11 cursor-pointer py-2 font-medium">
                            ¿Cómo sé qué está incluido?
                        </summary>
                        <p className="pb-3 text-sm leading-relaxed text-muted-foreground">
                            Abre el detalle de tu alojamiento para ver los
                            servicios incluidos. Las fichas de servicios
                            adicionales muestran sus condiciones.
                        </p>
                    </details>
                    <details className="py-3">
                        <summary className="min-h-11 cursor-pointer py-2 font-medium">
                            ¿Cómo consulto horarios y disponibilidad?
                        </summary>
                        <p className="pb-3 text-sm leading-relaxed text-muted-foreground">
                            Revisa la ficha del servicio o{' '}
                            <Link
                                href="/contacto"
                                className="font-semibold text-primary underline underline-offset-4"
                            >
                                consulta con recepción
                            </Link>
                            .
                        </p>
                    </details>
                </div>
            </section>
        </div>
    );
};

export default Servicios;
