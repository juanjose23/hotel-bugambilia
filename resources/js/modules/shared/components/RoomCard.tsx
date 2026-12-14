import { Link } from '@inertiajs/react';
import { Heart, Users, Hotel, ArrowRight, CalendarCheck } from 'lucide-react';
import { useEffect, useState } from 'react';
import { Button } from '@/modules/shared/components/ui/button';
import {
    Carousel,
    CarouselContent,
    CarouselItem,
    CarouselNext,
    CarouselPrevious,
} from '@/modules/shared/components/ui/carousel';
import type { CarouselApi } from '@/modules/shared/components/ui/carousel';
import type { RoomItem } from '@/modules/shared/types';

export type { RoomItem } from '@/modules/shared/types';

interface PropsRoomCard {
    room: RoomItem;
    noches?: number;
    checkIn?: string;
    checkOut?: string;
    huespedes?: number | string;
    filtrosBusqueda?: string;
}

export const RoomCard = ({
    room,
    noches = 0,
    checkIn = '',
    checkOut = '',
    huespedes = '',
    filtrosBusqueda = '',
}: PropsRoomCard) => {
    const [esFavorito, setEsFavorito] = useState(false);
    const [api, setApi] = useState<CarouselApi>();
    const [actual, setActual] = useState(0);

    const imagenes =
        room.imagenes && room.imagenes.length > 0
            ? room.imagenes
            : room.imagen
              ? [room.imagen]
              : [];

    const precioNoche = Number(room.precio ?? room.precio_desde ?? 0);
    const moneda = room.moneda || '$';
    const totalEstancia = noches > 0 ? precioNoche * noches : null;
    const hayFechas = Boolean(checkIn && checkOut);
    const disponibilidadTexto =
        room.disponibles !== undefined && room.total !== undefined
            ? `${room.disponibles} de ${room.total} disponibles`
            : 'Disponible para tus fechas';

    useEffect(() => {
        if (!api) {
            return;
        }

        const actualizar = () => setActual(api.selectedScrollSnap());
        api.on('select', actualizar);
        api.on('reInit', actualizar);

        return () => {
            api.off('select', actualizar);
            api.off('reInit', actualizar);
        };
    }, [api]);

    const queryParams = new URLSearchParams(filtrosBusqueda);

    if (checkIn) {
        queryParams.set('check_in', checkIn);
    }

    if (checkOut) {
        queryParams.set('check_out', checkOut);
    }

    if (huespedes && huespedes !== 'todos') {
        queryParams.set('huespedes', String(huespedes));
    }

    const urlReserva =
        '/habitaciones/' +
        room.slug +
        '/reservar' +
        (queryParams.size ? '?' + queryParams : '');
    const urlDetalle = `/habitaciones/${room.slug}${queryParams.toString() ? `?${queryParams.toString()}` : ''}`;

    return (
        <div className="group relative flex flex-col overflow-hidden border border-border bg-card transition-colors hover:border-primary/40">
            <div className="relative aspect-4/3 w-full overflow-hidden bg-muted">
                {imagenes.length > 0 ? (
                    <Carousel setApi={setApi} className="h-full w-full">
                        <CarouselContent className="ml-0 h-full">
                            {imagenes.map((imgUrl, index) => (
                                <CarouselItem
                                    key={index}
                                    className="h-full pl-0"
                                >
                                    <Link
                                        href={urlDetalle}
                                        className="block h-full w-full"
                                    >
                                        <img
                                            src={imgUrl}
                                            alt={`${room.nombre} - foto ${index + 1}`}
                                            className="motion-safe:slow-zoom h-full w-full object-cover object-center"
                                            loading={
                                                index === 0 ? 'eager' : 'lazy'
                                            }
                                        />
                                    </Link>
                                </CarouselItem>
                            ))}
                        </CarouselContent>

                        {imagenes.length > 1 && (
                            <>
                                <CarouselPrevious className="left-3 size-8" />
                                <CarouselNext className="right-3 size-8" />

                                <div className="pointer-events-none absolute right-0 bottom-3 left-0 flex justify-center gap-1">
                                    {imagenes.map((_, dotIdx) => (
                                        <span
                                            key={dotIdx}
                                            className={`size-1.5 rounded-full transition-all duration-200 ${
                                                actual === dotIdx
                                                    ? 'w-3 bg-white shadow-xs'
                                                    : 'bg-white/60'
                                            }`}
                                        />
                                    ))}
                                </div>
                            </>
                        )}
                    </Carousel>
                ) : (
                    <Link
                        href={urlDetalle}
                        className="flex h-full w-full items-center justify-center bg-muted/60"
                    >
                        <Hotel className="size-8 text-muted-foreground/40" />
                    </Link>
                )}

                {room.categoria && (
                    <span className="absolute top-3 left-3 z-10 rounded-sm bg-[#f6f4ef] px-2 py-0.5 text-[10px] font-bold text-[#252921]! text-foreground shadow-sm backdrop-blur">
                        {room.categoria}
                    </span>
                )}

                <Button
                    type="button"
                    variant="ghost"
                    size="icon"
                    onClick={(e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        setEsFavorito(!esFavorito);
                    }}
                    aria-label="Guardar en favoritos"
                    className="absolute top-3 right-3 z-10 size-10 rounded-full bg-white/90 p-0 transition-colors hover:bg-white"
                >
                    <Heart
                        className={`size-4 transition-colors ${
                            esFavorito
                                ? 'fill-rose-500 text-rose-500'
                                : 'fill-black/20 text-white'
                        }`}
                    />
                </Button>
            </div>

            <div className="p-4">
                <div className="flex items-start justify-between gap-2">
                    <Link
                        href={urlDetalle}
                        className="font-serif text-2xl leading-tight text-foreground underline-offset-4 hover:underline"
                    >
                        {room.nombre}
                    </Link>
                </div>

                <div className="mt-1 flex items-center gap-2 text-xs text-muted-foreground">
                    {room.categoria && (
                        <span className="truncate font-medium">
                            {room.categoria}
                        </span>
                    )}
                    {room.categoria && room.capacidad ? <span>•</span> : null}
                    {room.capacidad ? (
                        <span className="flex items-center gap-1">
                            <Users className="size-3.5 text-muted-foreground/60" />
                            <span>Hasta {room.capacidad} huéspedes</span>
                        </span>
                    ) : null}
                </div>

                {room.camas && (
                    <p className="mt-2 text-sm text-muted-foreground">
                        {room.camas}
                    </p>
                )}
                {!!room.servicios?.length && (
                    <ul
                        aria-label="Amenidades"
                        className="mt-2 flex flex-wrap gap-2 text-xs text-muted-foreground"
                    >
                        {room.servicios.slice(0, 4).map((servicio) => (
                            <li
                                key={servicio.id}
                                className="rounded border border-border px-2 py-1"
                            >
                                {servicio.nombre}
                            </li>
                        ))}
                    </ul>
                )}
                {hayFechas && room.disponible_fechas !== false && (
                    <div className="mt-3 inline-flex items-center gap-1.5 rounded-sm bg-accent px-2.5 py-0.5 text-[10px] font-bold text-accent-foreground">
                        <CalendarCheck className="size-3" />
                        <span>{disponibilidadTexto}</span>
                    </div>
                )}
            </div>

            <div className="mt-auto border-t border-border/50 p-4">
                <div className="flex flex-wrap items-baseline justify-between gap-x-2">
                    <div className="flex items-baseline gap-1">
                        <span className="font-serif text-xl font-bold text-foreground">
                            {moneda} {precioNoche.toLocaleString()}
                        </span>
                        <span className="text-xs text-muted-foreground">
                            / noche
                        </span>
                    </div>

                    <Link
                        href={urlDetalle}
                        className="inline-flex min-h-11 shrink-0 items-center gap-1.5 px-2 text-sm font-semibold text-primary underline-offset-4 hover:underline"
                    >
                        <span>Ver detalles</span>
                        <ArrowRight className="size-3.5" />
                    </Link>
                </div>

                <Link
                    href={urlReserva}
                    className="mt-2 flex min-h-11 items-center justify-center rounded-sm bg-primary px-3 text-sm font-semibold text-primary-foreground hover:bg-primary/90"
                >
                    Reservar
                </Link>

                {totalEstancia !== null && (
                    <div className="mt-1.5 text-xs text-muted-foreground">
                        {moneda} {totalEstancia.toLocaleString()} total ·{' '}
                        {noches} {noches === 1 ? 'noche' : 'noches'}
                    </div>
                )}
            </div>
        </div>
    );
};

export default RoomCard;
