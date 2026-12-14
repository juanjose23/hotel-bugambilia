import { Loader2, RotateCcw, Search, X } from 'lucide-react';
import type { UseFormReturn } from 'react-hook-form';
import { Button } from '@/modules/shared/components/ui/button';
import { Input } from '@/modules/shared/components/ui/input';
import { CATEGORIA_TODAS_PROMOCIONES } from '../constants';
import type { PromocionFiltrosValues } from '../schemas/promocionFiltrosSchema';

interface PromocionFiltrosProps {
    form: UseFormReturn<PromocionFiltrosValues>;
    categorias: string[];
    categoriaActiva: string;
    busqueda: string;
    totalResultados: number;
    isSubmitting: boolean;
    alBuscar: () => void;
    alSeleccionarCategoria: (categoria: string) => void;
    alLimpiarBusqueda: () => void;
    alLimpiar: () => void;
}

export function PromocionFiltros({
    form,
    categorias,
    categoriaActiva,
    busqueda,
    totalResultados,
    isSubmitting,
    alBuscar,
    alSeleccionarCategoria,
    alLimpiarBusqueda,
    alLimpiar,
}: PromocionFiltrosProps) {
    const opciones = [CATEGORIA_TODAS_PROMOCIONES, ...categorias];
    const tieneFiltros =
        categoriaActiva !== CATEGORIA_TODAS_PROMOCIONES || busqueda !== '';

    return (
        <section
            aria-label="Filtrar promociones"
            className="mt-5 border-y border-border bg-background md:sticky md:top-16 md:z-20 md:bg-background/95 md:backdrop-blur-xl"
        >
            <div className="site-container py-4">
                <div className="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <form
                        action="/promociones"
                        method="get"
                        role="search"
                        onSubmit={(event) => {
                            event.preventDefault();
                            alBuscar();
                        }}
                        className="flex w-full gap-2 lg:order-2 lg:w-auto"
                    >
                        <div className="relative min-w-0 flex-1 lg:w-72">
                            <Search
                                className="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-muted-foreground"
                                aria-hidden="true"
                            />
                            <Input
                                type="search"
                                placeholder="Buscar una oferta"
                                aria-label="Buscar una oferta"
                                aria-invalid={Boolean(
                                    form.formState.errors.buscar,
                                )}
                                className="h-11 rounded-xl bg-card pr-10 pl-10 text-sm"
                                {...form.register('buscar')}
                            />
                            {busqueda && (
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon-lg"
                                    onClick={alLimpiarBusqueda}
                                    aria-label="Limpiar búsqueda"
                                    className="absolute top-1/2 right-0 size-11 -translate-y-1/2 rounded-xl"
                                >
                                    <X className="size-4" />
                                </Button>
                            )}
                        </div>
                        <Button
                            type="submit"
                            size="icon-lg"
                            disabled={isSubmitting}
                            aria-label="Aplicar búsqueda"
                            className="size-11 shrink-0 rounded-xl"
                        >
                            {isSubmitting ? (
                                <Loader2 className="size-4 animate-spin" />
                            ) : (
                                <Search className="size-4" />
                            )}
                        </Button>
                    </form>

                    <div className="-mx-4 flex scrollbar-none items-center gap-2 overflow-x-auto px-4 pb-1 sm:-mx-6 sm:px-6 lg:order-1 lg:mx-0 lg:px-0 lg:pb-0">
                        {opciones.map((categoria) => {
                            const activa =
                                categoriaActiva.toLowerCase() ===
                                categoria.toLowerCase();

                            return (
                                <Button
                                    key={categoria}
                                    type="button"
                                    variant={activa ? 'default' : 'secondary'}
                                    disabled={isSubmitting}
                                    aria-pressed={activa}
                                    onClick={() =>
                                        alSeleccionarCategoria(categoria)
                                    }
                                    className="min-h-11 shrink-0 rounded-full px-4 text-xs font-semibold whitespace-nowrap"
                                >
                                    {categoria === CATEGORIA_TODAS_PROMOCIONES
                                        ? 'Todas'
                                        : categoria}
                                </Button>
                            );
                        })}
                    </div>
                </div>

                {form.formState.errors.buscar && (
                    <p role="alert" className="mt-2 text-xs text-destructive">
                        {form.formState.errors.buscar.message}
                    </p>
                )}

                <div className="mt-3 flex min-h-6 items-center justify-between gap-3 text-xs text-muted-foreground">
                    <p aria-live="polite" className="tabular-nums">
                        {totalResultados}{' '}
                        {totalResultados === 1 ? 'oferta' : 'ofertas'}
                    </p>
                    {tieneFiltros && (
                        <Button
                            type="button"
                            variant="ghost"
                            size="sm"
                            onClick={alLimpiar}
                            disabled={isSubmitting}
                            className="min-h-11 rounded-full px-2.5 text-xs sm:min-h-8"
                        >
                            <RotateCcw className="size-3.5" />
                            <span>Limpiar filtros</span>
                        </Button>
                    )}
                </div>
            </div>
        </section>
    );
}

export default PromocionFiltros;
