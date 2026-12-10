import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, UtensilsCrossed } from 'lucide-react';
import { useState } from 'react';
import { CatalogoServicioItem } from '@/modules/clientes/components/servicios/CatalogoServicioItem';
import type {
    CatalogoServicioItemData,
    PortalReservaDetalleCompleto,
} from '@/modules/clientes/types';
import { Button, buttonVariants } from '@/modules/shared/components/ui/button';

interface SolicitarServiciosProps {
    reserva: PortalReservaDetalleCompleto;
    servicios: CatalogoServicioItemData[];
}

export const SolicitarServicios = ({
    reserva,
    servicios,
}: SolicitarServiciosProps) => {
    const [categoriaSeleccionada, setCategoriaSeleccionada] =
        useState<string>('todos');

    const categorias = [
        'todos',
        ...Array.from(new Set(servicios.map((s) => s.categoria))),
    ];

    const serviciosFiltrados =
        categoriaSeleccionada === 'todos'
            ? servicios
            : servicios.filter((s) => s.categoria === categoriaSeleccionada);

    return (
        <>
            <Head
                title={`Servicios a la Habitación — Reserva #${reserva.codigo_reserva}`}
            >
                <meta
                    name="description"
                    content="Solicita platillos, bebidas, spa y servicios de habitación directamente para tu estancia."
                />
            </Head>

            <div className="mx-auto max-w-5xl space-y-5 px-4 py-5 sm:p-8 lg:p-10">
                {/* Header y Retorno */}
                <div className="flex flex-wrap items-center justify-between gap-4 border-b border-border/60 pb-6">
                    <div className="flex items-center gap-3">
                        <Link
                            href={`/portal/reservas/${reserva.id}`}
                            aria-label="Volver a la reserva"
                            className={buttonVariants({
                                variant: 'ghost',
                                size: 'icon',
                                className: 'rounded-xl',
                            })}
                        >
                            <ArrowLeft className="size-5" />
                        </Link>
                        <div>
                            <div className="flex items-center gap-2">
                                <span className="font-mono text-xs font-bold text-primary">
                                    Reserva #{reserva.codigo_reserva}
                                </span>
                                <span>·</span>
                                <span className="text-xs text-muted-foreground">
                                    {reserva.recurso?.nombre || 'Hospedaje'}
                                </span>
                            </div>
                            <h1 className="mt-0.5 font-serif text-2xl font-semibold text-foreground sm:text-3xl">
                                Servicios de tu estancia
                            </h1>
                        </div>
                    </div>
                    <Link
                        href="/servicios"
                        className={buttonVariants({
                            variant: 'outline',
                            className: 'min-h-11',
                        })}
                    >
                        Explorar servicios públicos
                    </Link>
                </div>

                <p className="rounded-2xl border bg-card p-4 text-sm text-muted-foreground">
                    El hotel confirmará el horario en el detalle de tu reserva.
                    El cargo se aplica al completar el servicio. Los precios
                    mostrados son subtotales.
                </p>
                {/* Filtros por Categoría */}
                <div className="flex scrollbar-none items-center gap-2 overflow-x-auto pb-2">
                    {categorias.map((cat) => (
                        <Button
                            key={cat}
                            type="button"
                            variant={
                                categoriaSeleccionada === cat
                                    ? 'default'
                                    : 'secondary'
                            }
                            size="sm"
                            aria-pressed={categoriaSeleccionada === cat}
                            onClick={() => setCategoriaSeleccionada(cat)}
                            className={`min-h-11 rounded-xl px-4 py-2 text-xs font-bold whitespace-nowrap capitalize transition-all ${
                                categoriaSeleccionada === cat
                                    ? 'bg-primary text-primary-foreground shadow-sm hover:bg-primary/90'
                                    : 'bg-secondary/60 text-muted-foreground hover:bg-secondary hover:text-foreground'
                            }`}
                        >
                            {cat === 'todos' ? 'Todos los Servicios' : cat}
                        </Button>
                    ))}
                </div>

                {/* Grilla de Servicios */}
                {serviciosFiltrados.length > 0 ? (
                    <div className="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        {serviciosFiltrados.map((servicio) => (
                            <CatalogoServicioItem
                                key={servicio.id}
                                servicio={servicio}
                                reservaId={reserva.id}
                            />
                        ))}
                    </div>
                ) : (
                    <div className="rounded-3xl border border-dashed border-border/80 bg-secondary/20 p-12 text-center">
                        <UtensilsCrossed className="mx-auto size-12 text-muted-foreground/60" />
                        <h4 className="mt-3 text-base font-bold text-foreground">
                            No hay servicios en esta categoría
                        </h4>
                    </div>
                )}
            </div>
        </>
    );
};

export default SolicitarServicios;
