import { Hotel } from 'lucide-react';
import type { ReactNode } from 'react';
import { CatalogEmptyState } from '@/modules/shared/components/CatalogEmptyState';
import { RoomCard } from '@/modules/shared/components/RoomCard';
import type { RoomItem } from '@/modules/shared/types';
import { HomeSectionHeader } from './HomeSectionHeader';

interface PropsHabitacionesSection {
    habitaciones: RoomItem[];
    children: ReactNode;
    alResetearFiltros: () => void;
}

export function HabitacionesSection({
    habitaciones,
    children,
    alResetearFiltros,
}: PropsHabitacionesSection) {
    return (
        <section
            id="seccion-habitaciones"
            aria-label="Catálogo de habitaciones y suites"
            className="scroll-mt-20 py-12 md:py-20"
        >
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <HomeSectionHeader
                    titulo="Habitaciones y suites"
                    descripcion={
                        habitaciones.length > 0
                            ? `${habitaciones.length} opciones para tu estancia en Estelí`
                            : undefined
                    }
                    enlace="/habitaciones"
                    enlaceLabel="Ver todas"
                />

                {children}

                {habitaciones.length === 0 ? (
                    <CatalogEmptyState
                        icon={<Hotel className="size-6" />}
                        title="No se encontraron habitaciones"
                        description="Prueba ajustando los filtros de precio, capacidad o amenidades."
                        actionLabel="Restablecer filtros"
                        onAction={alResetearFiltros}
                    />
                ) : (
                    <>
                        <div className="grid grid-cols-1 gap-6 sm:grid-cols-2 sm:gap-8 lg:grid-cols-3">
                            {habitaciones.map((room) => (
                                <div key={room.id} className="min-w-0">
                                    <RoomCard room={room} />
                                </div>
                            ))}
                        </div>
                    </>
                )}
            </div>
        </section>
    );
}
