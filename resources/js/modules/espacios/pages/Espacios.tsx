import { Head } from '@inertiajs/react';
import { Building2 } from 'lucide-react';
import { EspacioCapacidadesTable } from '@/modules/espacios/components/data-table/EspacioCapacidadesTable';
import { EspacioCard } from '@/modules/espacios/components/EspacioCard';
import { EspacioFiltros } from '@/modules/espacios/components/EspacioFiltros';
import { EspacioHero } from '@/modules/espacios/components/EspacioHero';
import { useFiltrosEspacios } from '@/modules/espacios/hooks/useFiltrosEspacios';
import { mapearCapacidadesEspacios } from '@/modules/espacios/mappers';
import type { EspaciosPageProps } from '@/modules/espacios/types';
import { CatalogEmptyState } from '@/modules/shared/components/CatalogEmptyState';
import { EspacioGridSkeleton } from '@/modules/shared/components/skeletons';

export const Espacios = ({
    espacios = [],
    tipos = [],
    tipoSeleccionado = 'TODOS',
}: EspaciosPageProps) => {
    const {
        filtros,
        espaciosFiltrados,
        isPending,
        manejarCambioTipo,
        manejarCambioBusqueda,
        manejarCambioCapacidad,
        manejarReset,
    } = useFiltrosEspacios({
        espacios,
        tipoSeleccionado,
    });

    return (
        <div className="min-h-screen bg-background font-sans">
            <Head>
                <title>Espacios & Salones de Eventos — Hotel Bugambilias</title>
                <meta
                    name="description"
                    content="Conoce los espacios e instalaciones de Hotel Bugambilias en Estelí: salones para conferencias, eventos sociales, fitness center y áreas de relajación."
                />
            </Head>

            {/* Hero Principal */}
            <EspacioHero />

            {/* Filtros */}
            <EspacioFiltros
                tipos={tipos}
                tipoActivo={filtros.tipo}
                alSeleccionarTipo={manejarCambioTipo}
                busqueda={filtros.buscar}
                alCambiarBusqueda={manejarCambioBusqueda}
                capacidadMinima={filtros.capacidadMinima}
                alCambiarCapacidad={manejarCambioCapacidad}
                alLimpiar={manejarReset}
                totalResultados={espaciosFiltrados.length}
            />

            {/* Catálogo de Espacios */}
            <div className="site-container px-4 py-12 sm:px-6">
                {isPending ? (
                    <EspacioGridSkeleton cantidad={3} />
                ) : espaciosFiltrados.length === 0 ? (
                    <CatalogEmptyState
                        icon={<Building2 className="size-6" />}
                        title="No se encontraron espacios con estos filtros"
                        description="Prueba ajustando la capacidad mínima o seleccionando otro tipo de instalación."
                        actionLabel="Ver todos los espacios"
                        onAction={manejarReset}
                    />
                ) : (
                    <div className="space-y-10">
                        <div className="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                            {espaciosFiltrados.map((espacio) => (
                                <EspacioCard
                                    key={espacio.id}
                                    espacio={espacio}
                                />
                            ))}
                        </div>
                        <EspacioCapacidadesTable
                            rows={mapearCapacidadesEspacios(espaciosFiltrados)}
                        />
                    </div>
                )}
            </div>
        </div>
    );
};

export default Espacios;
