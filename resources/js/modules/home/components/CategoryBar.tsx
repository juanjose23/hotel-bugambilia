import { SlidersHorizontal } from 'lucide-react';
import { Button } from '@/modules/shared/components/ui/button';
import type { CategoriaFiltro } from '@/modules/shared/types';
import { construirCategoriasNavegacion } from '../utils';

interface PropsCategoryBar {
    categoriaActiva: string;
    alSeleccionarCategoria: (categoria: string) => void;
    categorias?: Array<string | CategoriaFiltro>;
    alAbrirFiltros?: () => void;
    totalFiltrosActivos?: number;
}

export const CategoryBar = ({
    categoriaActiva,
    alSeleccionarCategoria,
    categorias = [],
    alAbrirFiltros,
    totalFiltrosActivos = 0,
}: PropsCategoryBar) => {
    const listaCategorias = construirCategoriasNavegacion(categorias);

    return (
        <div className="mb-7 border-y border-border py-3">
            <div className="flex items-center justify-between gap-3">
                <div className="flex min-w-0 scrollbar-none items-center gap-2 overflow-x-auto py-1 sm:gap-3">
                    {listaCategorias.map((categoria) => {
                        const Icono = categoria.icono;
                        const estaActiva =
                            categoriaActiva.toLowerCase() ===
                                categoria.id.toLowerCase() ||
                            (categoria.id === 'todas' &&
                                (!categoriaActiva ||
                                    categoriaActiva === 'todas'));

                        return (
                            <Button
                                key={categoria.id}
                                type="button"
                                variant="ghost"
                                aria-pressed={estaActiva}
                                onClick={() =>
                                    alSeleccionarCategoria(categoria.id)
                                }
                                className={`group flex items-center gap-2 rounded-full px-3 py-1.5 transition-all sm:px-4 sm:py-2 ${
                                    estaActiva
                                        ? 'bg-bugambilia-600 text-white shadow-sm'
                                        : 'border border-border text-muted-foreground hover:border-bugambilia-200 hover:bg-muted hover:text-foreground'
                                }`}
                            >
                                <Icono
                                    className={`size-4 transition-transform duration-200 group-hover:scale-110 sm:size-5 ${
                                        estaActiva
                                            ? 'text-white'
                                            : 'text-muted-foreground'
                                    }`}
                                />
                                <span className="text-xs leading-none font-semibold sm:text-sm">
                                    {categoria.label}
                                </span>
                            </Button>
                        );
                    })}
                </div>

                {alAbrirFiltros && (
                    <Button
                        type="button"
                        variant="outline"
                        onClick={alAbrirFiltros}
                        className="flex shrink-0 items-center gap-2 rounded-full px-3 py-1.5 text-xs font-bold text-foreground shadow-sm transition-all hover:bg-bugambilia-50 active:scale-95 sm:px-4 sm:py-2"
                    >
                        <SlidersHorizontal className="size-3.5 text-muted-foreground" />
                        <span>Filtros</span>
                        {totalFiltrosActivos > 0 && (
                            <span className="flex size-4 items-center justify-center rounded-full bg-bugambilia-600 text-[10px] font-bold text-white">
                                {totalFiltrosActivos}
                            </span>
                        )}
                    </Button>
                )}
            </div>
        </div>
    );
};
