import { Head, Link } from '@inertiajs/react';
import { Gift } from 'lucide-react';
import { CatalogEmptyState } from '@/modules/shared/components/CatalogEmptyState';
import { GuiaPasoAPaso } from '@/modules/shared/components/GuiaPasoAPaso';
import { PromocionGridSkeleton } from '@/modules/shared/components/skeletons';
import { PromocionCard } from '../components/PromocionCard';
import { PromocionFiltros } from '../components/PromocionFiltros';
import { PromocionHero } from '../components/PromocionHero';
import {
    CANTIDAD_PROMOCIONES_SKELETON,
    CATEGORIA_TODAS_PROMOCIONES,
} from '../constants';
import { usePromocionesCatalogo } from '../hooks/usePromocionesCatalogo';
import type { PromocionesPageProps } from '../interfaces';
import {
    formatearVigenciaPromocion,
    obtenerImagenPromocion,
    obtenerUrlDetallePromocion,
} from '../utils';

export function Promociones(props: PromocionesPageProps) {
    const { promociones = [], categorias = [] } = props;
    const {
        form,
        categoria,
        buscar,
        promocionesFiltradas,
        isSubmitting,
        enviarFiltros,
        seleccionarCategoria,
        limpiarBusqueda,
        resetearFiltros,
    } = usePromocionesCatalogo(props);

    return (
        <>
            <Head title="Promociones y paquetes en Estelí">
                <meta
                    name="description"
                    content="Consulta las promociones vigentes de Hotel Bugambilias: paquetes de alojamiento, gastronomía y experiencias en Estelí."
                />
            </Head>

            <PromocionHero totalPromociones={promociones.length} />

            {promociones.length > 0 &&
                categoria === CATEGORIA_TODAS_PROMOCIONES &&
                !buscar && (
                    <section
                        aria-label="Promoción destacada"
                        className="site-container py-6 sm:py-9"
                    >
                        <div className="overflow-hidden rounded-2xl bg-accent md:grid md:grid-cols-2">
                            <img
                                src={obtenerImagenPromocion(promociones[0])}
                                alt=""
                                className="aspect-video h-full w-full object-cover md:aspect-auto"
                            />
                            <div className="grid content-center gap-3 p-6 sm:p-9">
                                <p className="text-sm font-semibold text-primary">
                                    Promoción destacada
                                </p>
                                <h2 className="font-serif text-3xl sm:text-4xl">
                                    {promociones[0].nombre}
                                </h2>
                                <p className="line-clamp-3 text-sm text-muted-foreground">
                                    {promociones[0].descripcion}
                                </p>
                                <p className="text-sm font-semibold">
                                    {formatearVigenciaPromocion(promociones[0])}
                                </p>
                                <Link
                                    href={obtenerUrlDetallePromocion(
                                        promociones[0],
                                    )}
                                    className="mt-2 inline-flex min-h-11 w-fit items-center rounded-lg bg-primary px-4 text-sm font-semibold text-primary-foreground"
                                >
                                    Ver promoción
                                </Link>
                            </div>
                        </div>
                    </section>
                )}

            <PromocionFiltros
                form={form}
                categorias={categorias}
                categoriaActiva={categoria}
                busqueda={buscar}
                totalResultados={promocionesFiltradas.length}
                isSubmitting={isSubmitting}
                alBuscar={() => void enviarFiltros()}
                alSeleccionarCategoria={seleccionarCategoria}
                alLimpiarBusqueda={limpiarBusqueda}
                alLimpiar={resetearFiltros}
            />

            <section
                aria-label="Promociones disponibles"
                aria-busy={isSubmitting}
                className="site-container py-6 sm:py-8"
            >
                {isSubmitting ? (
                    <PromocionGridSkeleton
                        cantidad={CANTIDAD_PROMOCIONES_SKELETON}
                    />
                ) : promocionesFiltradas.length === 0 ? (
                    <CatalogEmptyState
                        icon={<Gift className="size-6" />}
                        title="No hay ofertas con estos filtros"
                        description="Prueba otra categoría o elimina la búsqueda para ver todas las promociones disponibles."
                        actionLabel="Ver todas las ofertas"
                        onAction={resetearFiltros}
                    />
                ) : (
                    <div className="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                        {promocionesFiltradas.map((promocion) => (
                            <PromocionCard
                                key={promocion.id}
                                promocion={promocion}
                            />
                        ))}
                    </div>
                )}
            </section>

            <div className="site-container flex justify-center pb-8">
                <GuiaPasoAPaso
                    pasos={[
                        {
                            titulo: 'Elige una promoción',
                            descripcion:
                                'Revisa el precio, la vigencia y todo lo que incluye el paquete.',
                        },
                        {
                            titulo: 'Consulta las condiciones',
                            descripcion:
                                'Abre Detalles para ver la galería, los recursos incluidos, la vigencia y las condiciones completas de la promoción.',
                        },
                        {
                            titulo: 'Reserva tus fechas',
                            descripcion:
                                'Pulsa Reservar oferta para ir al formulario. Si ya iniciaste sesión, la reserva usará los datos de tu cuenta.',
                        },
                    ]}
                />
            </div>
        </>
    );
}

export default Promociones;
