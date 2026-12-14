import { RotateCcw, SlidersHorizontal } from 'lucide-react';
import { Button } from '@/modules/shared/components/ui/button';
import { Input } from '@/modules/shared/components/ui/input';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetHeader,
    SheetTitle,
} from '@/modules/shared/components/ui/sheet';
import type {
    FiltrosActivos,
    FiltrosDisponiblesDomain,
} from '@/modules/shared/types';

interface PropsFilterSheet {
    abierto: boolean;
    alCerrar: () => void;
    filtros: FiltrosActivos;
    alCambiarFiltros: (nuevosFiltros: FiltrosActivos) => void;
    alResetearFiltros: () => void;
    filtrosDisponibles: FiltrosDisponiblesDomain;
    totalResultados: number;
}

export const FilterSheet = ({
    abierto,
    alCerrar,
    filtros,
    alCambiarFiltros,
    alResetearFiltros,
    filtrosDisponibles,
    totalResultados,
}: PropsFilterSheet) => {
    const toggleServicio = (id: string | number) => {
        const serviciosIds = filtros.serviciosIds.includes(id)
            ? filtros.serviciosIds.filter((servicioId) => servicioId !== id)
            : [...filtros.serviciosIds, id];

        alCambiarFiltros({ ...filtros, serviciosIds });
    };

    return (
        <Sheet open={abierto} onOpenChange={(valor) => !valor && alCerrar()}>
            <SheetContent
                side="right"
                className="flex flex-col p-0 sm:max-w-md sm:rounded-t-2xl sm:border-t-0 sm:border-r-0 sm:border-l-0"
            >
                <SheetHeader className="border-b border-border p-4 sm:p-5">
                    <div className="flex items-center gap-2">
                        <SlidersHorizontal className="size-4 text-bugambilia-600" />
                        <SheetTitle>Filtros</SheetTitle>
                    </div>
                    <SheetDescription>
                        Ajusta tus preferencias y los resultados se actualizan
                        al instante.
                    </SheetDescription>
                </SheetHeader>

                <div className="flex-1 scrollbar-none space-y-6 overflow-y-auto p-4 sm:p-5">
                    <div>
                        <span className="text-[10px] font-bold tracking-wider text-muted-foreground uppercase sm:text-xs">
                            Precio por noche
                        </span>
                        <div className="mt-2.5 flex items-center gap-3">
                            <Input
                                type="number"
                                min={filtrosDisponibles.precioMin}
                                max={filtros.precioMax}
                                value={filtros.precioMin}
                                onChange={(evento) =>
                                    alCambiarFiltros({
                                        ...filtros,
                                        precioMin: Number(evento.target.value),
                                    })
                                }
                                className="h-9 font-bold"
                                placeholder="Mínimo"
                            />
                            <span className="text-xs text-muted-foreground">
                                —
                            </span>
                            <Input
                                type="number"
                                min={filtros.precioMin}
                                max={filtrosDisponibles.precioMax}
                                value={filtros.precioMax}
                                onChange={(evento) =>
                                    alCambiarFiltros({
                                        ...filtros,
                                        precioMax: Number(evento.target.value),
                                    })
                                }
                                className="h-9 font-bold"
                                placeholder="Máximo"
                            />
                        </div>
                    </div>

                    {filtrosDisponibles.categorias.length > 0 && (
                        <div>
                            <span className="text-[10px] font-bold tracking-wider text-muted-foreground uppercase sm:text-xs">
                                Tipo de habitación
                            </span>
                            <div className="mt-2.5 flex flex-wrap gap-1.5">
                                {[
                                    { id: 'todas', nombre: 'Todas' },
                                    ...filtrosDisponibles.categorias,
                                ].map((categoria) => {
                                    const activo =
                                        filtros.categoria.toLowerCase() ===
                                        categoria.nombre.toLowerCase();

                                    return (
                                        <Button
                                            key={categoria.id}
                                            type="button"
                                            variant={
                                                activo ? 'default' : 'outline'
                                            }
                                            size="sm"
                                            onClick={() =>
                                                alCambiarFiltros({
                                                    ...filtros,
                                                    categoria: categoria.nombre,
                                                })
                                            }
                                            className={`rounded-full text-xs font-bold ${
                                                activo
                                                    ? 'bg-foreground text-background shadow-xs'
                                                    : ''
                                            }`}
                                        >
                                            {categoria.nombre}
                                        </Button>
                                    );
                                })}
                            </div>
                        </div>
                    )}

                    <div>
                        <span className="text-[10px] font-bold tracking-wider text-muted-foreground uppercase sm:text-xs">
                            Huéspedes
                        </span>
                        <div className="mt-2.5 flex gap-1.5">
                            {[0, 1, 2, 3, 4].map((numero) => (
                                <Button
                                    key={numero}
                                    type="button"
                                    variant={
                                        filtros.capacidad === numero
                                            ? 'default'
                                            : 'outline'
                                    }
                                    size="sm"
                                    onClick={() =>
                                        alCambiarFiltros({
                                            ...filtros,
                                            capacidad: numero,
                                        })
                                    }
                                    className="flex-1 rounded-xl text-xs font-bold"
                                >
                                    {numero === 0 ? 'Todos' : `${numero}+`}
                                </Button>
                            ))}
                        </div>
                    </div>

                    {filtrosDisponibles.servicios.length > 0 && (
                        <div>
                            <span className="text-[10px] font-bold tracking-wider text-muted-foreground uppercase sm:text-xs">
                                Servicios incluidos
                            </span>
                            <div className="mt-2.5 flex flex-wrap gap-1.5">
                                {filtrosDisponibles.servicios.map(
                                    (servicio) => {
                                        const activo =
                                            filtros.serviciosIds.includes(
                                                servicio.id,
                                            );

                                        return (
                                            <Button
                                                key={servicio.id}
                                                type="button"
                                                variant={
                                                    activo
                                                        ? 'default'
                                                        : 'outline'
                                                }
                                                size="sm"
                                                onClick={() =>
                                                    toggleServicio(servicio.id)
                                                }
                                                className={`rounded-full text-xs font-bold ${
                                                    activo
                                                        ? 'bg-bugambilia-600 font-black text-white shadow-xs hover:bg-bugambilia-700'
                                                        : ''
                                                }`}
                                            >
                                                {servicio.nombre}
                                            </Button>
                                        );
                                    },
                                )}
                            </div>
                        </div>
                    )}
                </div>

                <div className="flex items-center justify-between border-t border-border bg-muted/50 p-4 sm:p-5">
                    <Button
                        type="button"
                        variant="ghost"
                        size="sm"
                        onClick={alResetearFiltros}
                        className="inline-flex cursor-pointer items-center gap-1.5 text-xs font-bold text-muted-foreground hover:text-foreground"
                    >
                        <RotateCcw className="size-3.5" />
                        <span>Limpiar</span>
                    </Button>

                    <Button
                        type="button"
                        onClick={alCerrar}
                        className="cursor-pointer rounded-full bg-bugambilia-600 px-5 py-2 text-xs font-bold text-white shadow-md hover:bg-bugambilia-700 active:scale-95"
                    >
                        <span>Ver {totalResultados} habitaciones</span>
                    </Button>
                </div>
            </SheetContent>
        </Sheet>
    );
};

export default FilterSheet;
