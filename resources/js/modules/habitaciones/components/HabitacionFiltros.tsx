import {
    ArrowUpDown,
    Calendar,
    CalendarCheck,
    CalendarDays,
    RotateCcw,
    Search,
    SlidersHorizontal,
    Users,
} from 'lucide-react';
import { Badge } from '@/modules/shared/components/ui/badge';
import { Button } from '@/modules/shared/components/ui/button';
import { Card, CardContent } from '@/modules/shared/components/ui/card';
import { Field, FieldLabel } from '@/modules/shared/components/ui/field';
import { Input } from '@/modules/shared/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/modules/shared/components/ui/select';

interface HabitacionFiltrosProps {
    categorias: string[];
    categoriaActiva: string;
    alSeleccionarCategoria: (cat: string) => void;
    busqueda: string;
    alCambiarBusqueda: (val: string) => void;
    alBuscar: () => void;
    huespedes: string;
    alCambiarHuespedes: (val: string) => void;
    checkIn?: string;
    alCambiarCheckIn?: (val: string) => void;
    checkOut?: string;
    alCambiarCheckOut?: (val: string) => void;
    noches?: number;
    orden: 'precio_asc' | 'precio_desc' | 'popular';
    alCambiarOrden: (val: 'precio_asc' | 'precio_desc' | 'popular') => void;
    alLimpiar: () => void;
    totalResultados: number;
}

export const HabitacionFiltros = ({
    categorias,
    categoriaActiva,
    alSeleccionarCategoria,
    busqueda,
    alCambiarBusqueda,
    alBuscar,
    huespedes,
    alCambiarHuespedes,
    checkIn = '',
    alCambiarCheckIn,
    checkOut = '',
    alCambiarCheckOut,
    noches = 0,
    orden,
    alCambiarOrden,
    alLimpiar,
    totalResultados,
}: HabitacionFiltrosProps) => {
    const formatearFechaDisplay = (str?: string) => {
        if (!str) {
            return '';
        }

        try {
            const [, m, d] = str.split('-');
            const meses = [
                'ene',
                'feb',
                'mar',
                'abr',
                'may',
                'jun',
                'jul',
                'ago',
                'sep',
                'oct',
                'nov',
                'dic',
            ];
            const numMes = parseInt(m, 10) - 1;

            return `${parseInt(d, 10)} ${meses[numMes] || ''}`;
        } catch {
            return str;
        }
    };

    const textoResumenFechas =
        checkIn && checkOut && noches > 0
            ? `${formatearFechaDisplay(checkIn)} — ${formatearFechaDisplay(checkOut)} · ${noches} ${
                  noches === 1 ? 'noche' : 'noches'
              } · ${huespedes === 'todos' ? '2 huéspedes' : `${huespedes} personas`}`
            : null;

    const hayFiltros =
        categoriaActiva !== 'todas' ||
        busqueda !== '' ||
        huespedes !== 'todos' ||
        checkIn !== '' ||
        checkOut !== '' ||
        orden !== 'popular';

    return (
        <div className="sticky top-16 z-20 border-b border-border bg-card/90 py-4 backdrop-blur-xl transition-colors">
            <div className="site-container space-y-4 px-4 sm:px-6">
                <Card className="bg-background/85 shadow-xs">
                    <CardContent className="p-3.5 sm:p-4">
                        <div className="mb-3 flex flex-wrap items-center justify-between gap-2">
                            <div className="flex items-center gap-2">
                                <Calendar className="size-4 text-primary" />
                                <span className="text-xs font-semibold text-foreground">
                                    ¿Cuándo te hospedas?
                                </span>
                            </div>
                            {textoResumenFechas && (
                                <Badge
                                    variant="secondary"
                                    className="tabular-nums"
                                >
                                    {textoResumenFechas}
                                </Badge>
                            )}
                        </div>

                        <div className="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
                            <Field className="gap-1 lg:col-span-3">
                                <FieldLabel
                                    htmlFor="filtro-hab-checkin"
                                    className="flex items-center gap-1.5 text-xs font-medium text-muted-foreground"
                                >
                                    <CalendarDays className="size-3.5 text-primary" />
                                    <span>Entrada</span>
                                </FieldLabel>
                                <Input
                                    id="filtro-hab-checkin"
                                    type="date"
                                    value={checkIn}
                                    onChange={(e) =>
                                        alCambiarCheckIn?.(e.target.value)
                                    }
                                    className="h-9 rounded-xl text-xs font-medium"
                                />
                            </Field>

                            <Field className="gap-1 lg:col-span-3">
                                <FieldLabel
                                    htmlFor="filtro-hab-checkout"
                                    className="flex items-center gap-1.5 text-xs font-medium text-muted-foreground"
                                >
                                    <CalendarCheck className="size-3.5 text-primary" />
                                    <span>Salida</span>
                                </FieldLabel>
                                <Input
                                    id="filtro-hab-checkout"
                                    type="date"
                                    min={checkIn || undefined}
                                    value={checkOut}
                                    onChange={(e) =>
                                        alCambiarCheckOut?.(e.target.value)
                                    }
                                    className="h-9 rounded-xl text-xs font-medium"
                                />
                            </Field>

                            <Field className="gap-1 lg:col-span-3">
                                <FieldLabel
                                    htmlFor="filtro-hab-huespedes"
                                    className="flex items-center gap-1.5 text-xs font-medium text-muted-foreground"
                                >
                                    <Users className="size-3.5 text-primary" />
                                    <span>Huéspedes</span>
                                </FieldLabel>
                                <Select
                                    value={huespedes}
                                    onValueChange={alCambiarHuespedes}
                                >
                                    <SelectTrigger
                                        id="filtro-hab-huespedes"
                                        className="h-9 rounded-xl text-xs font-medium"
                                    >
                                        <SelectValue placeholder="Capacidad" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="todos">
                                            Cualquier capacidad
                                        </SelectItem>
                                        <SelectItem value="1">
                                            1 huésped
                                        </SelectItem>
                                        <SelectItem value="2">
                                            2 huéspedes
                                        </SelectItem>
                                        <SelectItem value="3">
                                            3 huéspedes
                                        </SelectItem>
                                        <SelectItem value="4">
                                            4+ huéspedes
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </Field>

                            <div className="sm:col-span-2 lg:col-span-3">
                                <Button
                                    type="button"
                                    onClick={alBuscar}
                                    className="h-9 w-full rounded-xl text-xs font-semibold"
                                >
                                    <Search className="size-3.5" />
                                    <span>Ver habitaciones</span>
                                </Button>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                <div className="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div className="-mx-4 flex scrollbar-none items-center gap-1.5 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0 sm:pb-0">
                        <Button
                            type="button"
                            variant={
                                categoriaActiva === 'todas'
                                    ? 'default'
                                    : 'secondary'
                            }
                            size="sm"
                            onClick={() => alSeleccionarCategoria('todas')}
                            className="h-8 shrink-0 rounded-full px-4 text-xs font-semibold"
                        >
                            Todas las suites
                        </Button>
                        {categorias.map((cat) => {
                            const activo =
                                categoriaActiva.toLowerCase() ===
                                cat.toLowerCase();

                            return (
                                <Button
                                    key={cat}
                                    type="button"
                                    variant={activo ? 'default' : 'secondary'}
                                    size="sm"
                                    onClick={() => alSeleccionarCategoria(cat)}
                                    className="h-8 shrink-0 rounded-full px-4 text-xs font-semibold"
                                >
                                    {cat}
                                </Button>
                            );
                        })}
                    </div>

                    <div className="flex flex-col gap-2.5 sm:flex-row sm:items-center sm:gap-3">
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                alBuscar();
                            }}
                            className="relative w-full sm:w-56"
                        >
                            <Search className="pointer-events-none absolute top-1/2 left-3.5 size-3.5 -translate-y-1/2 text-muted-foreground" />
                            <Input
                                value={busqueda}
                                onChange={(e) =>
                                    alCambiarBusqueda(e.target.value)
                                }
                                placeholder="Buscar habitación..."
                                className="h-9 w-full rounded-full bg-background pr-3 pl-9 text-xs"
                            />
                        </form>

                        <div className="flex w-full items-center gap-2 sm:w-auto">
                            <div className="w-40">
                                <Select
                                    value={orden}
                                    onValueChange={(v) =>
                                        alCambiarOrden(
                                            v as
                                                | 'precio_asc'
                                                | 'precio_desc'
                                                | 'popular',
                                        )
                                    }
                                >
                                    <SelectTrigger className="h-9 w-full rounded-full bg-background text-xs font-semibold">
                                        <div className="flex items-center gap-1.5 truncate">
                                            <ArrowUpDown className="size-3.5 text-muted-foreground" />
                                            <SelectValue placeholder="Ordenar" />
                                        </div>
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="popular">
                                            Más destacadas
                                        </SelectItem>
                                        <SelectItem value="precio_asc">
                                            Precio: menor a mayor
                                        </SelectItem>
                                        <SelectItem value="precio_desc">
                                            Precio: mayor a menor
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>

                            {hayFiltros && (
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon"
                                    onClick={alLimpiar}
                                    className="size-9 shrink-0 rounded-full text-muted-foreground"
                                    title="Limpiar filtros"
                                >
                                    <RotateCcw className="size-3.5" />
                                </Button>
                            )}
                        </div>
                    </div>
                </div>

                <div className="flex flex-wrap items-center justify-between gap-2 text-xs text-muted-foreground">
                    <span>
                        Mostrando{' '}
                        <strong className="font-semibold text-foreground tabular-nums">
                            {totalResultados}
                        </strong>{' '}
                        {checkIn && checkOut
                            ? totalResultados === 1
                                ? 'opción disponible para tus fechas'
                                : 'opciones disponibles para tus fechas'
                            : totalResultados === 1
                              ? 'habitación disponible'
                              : 'habitaciones disponibles'}
                    </span>
                    <span className="inline-flex items-center gap-1">
                        <SlidersHorizontal className="size-3" />
                        <span>Impuestos incluidos · Cancelación flexible</span>
                    </span>
                </div>
            </div>
        </div>
    );
};

export default HabitacionFiltros;
