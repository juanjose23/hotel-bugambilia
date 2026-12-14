import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowLeft, BedDouble, Check, Ruler, Users } from 'lucide-react';
import { RoomCard } from '@/modules/shared/components/RoomCard';
import {
    Accordion,
    AccordionContent,
    AccordionItem,
    AccordionTrigger,
} from '@/modules/shared/components/ui/accordion';
import { buttonVariants } from '@/modules/shared/components/ui/button';
import {
    Carousel,
    CarouselContent,
    CarouselItem,
    CarouselNext,
    CarouselPrevious,
} from '@/modules/shared/components/ui/carousel';
import type { RoomItem } from '@/modules/shared/types';

interface DetalleAlojamiento extends RoomItem {
    ubicacion?: string;
    medidas?: string | null;
    vistas?: string[];
    serviciosIncluidos?: {
        nombre: string;
        descripcion?: string;
        incluido: boolean;
    }[];
    equipamiento?: { nombre: string; categoria: string; cantidad: number }[];
    politicas?: { id: number; titulo: string; descripcion: string }[];
}

export default function HabitacionDetalle({
    room,
    similarRooms = [],
}: {
    room: DetalleAlojamiento;
    similarRooms?: RoomItem[];
}) {
    const query = usePage().url.split('?')[1];
    const parametros = new URLSearchParams(query);
    const checkIn = parametros.get('check_in') ?? '';
    const checkOut = parametros.get('check_out') ?? '';

    const sufijo = query ? '?' + query : '';
    const fotos = [...new Set(room.imagenes?.filter(Boolean) ?? [])];

    if (!fotos.length) {
        fotos.push(room.imagen || '/images/main-room.webp');
    }

    const servicios =
        room.serviciosIncluidos ??
        room.servicios?.map((servicio) => ({
            ...servicio,
            incluido: true,
            descripcion: '',
        })) ??
        [];
    const precio = room.precio_desde ?? room.precio;

    return (
        <div className="site-container pt-5 pb-24 sm:pt-9 md:pb-9">
            <Head title={room.nombre} />
            <Link
                href={'/habitaciones' + sufijo}
                className="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-primary underline-offset-4 hover:underline"
            >
                <ArrowLeft className="size-4" aria-hidden="true" />
                Volver a habitaciones
            </Link>
            <header className="mt-3 mb-4 sm:mb-7">
                {(room.categoria || room.ubicacion) && (
                    <p className="mb-2 text-sm text-muted-foreground">
                        {[room.categoria, room.ubicacion]
                            .filter(Boolean)
                            .join(' · ')}
                    </p>
                )}
                <h1 className="font-serif text-4xl leading-tight font-medium tracking-tight sm:text-6xl">
                    {room.nombre}
                </h1>
            </header>

            <div className="grid min-w-0 items-start gap-7 lg:grid-cols-[minmax(0,1.75fr)_minmax(0,1fr)] lg:gap-12">
                <div className="min-w-0 space-y-7">
                    <Carousel
                        aria-label={'Fotos de ' + room.nombre}
                        className="min-w-0 overflow-hidden bg-muted"
                    >
                        <CarouselContent className="ml-0">
                            {fotos.map((foto, indice) => (
                                <CarouselItem key={foto} className="pl-0">
                                    <img
                                        src={foto}
                                        alt={
                                            room.nombre +
                                            ', foto ' +
                                            (indice + 1)
                                        }
                                        className="aspect-[4/3] w-full object-cover sm:aspect-[16/10]"
                                        loading={
                                            indice === 0 ? 'eager' : 'lazy'
                                        }
                                        decoding="async"
                                    />
                                </CarouselItem>
                            ))}
                        </CarouselContent>
                        {fotos.length > 1 && (
                            <div className="absolute inset-x-3 bottom-3 flex justify-end gap-2">
                                <CarouselPrevious
                                    aria-label="Foto anterior"
                                    className="static size-11 translate-y-0 bg-background! text-foreground!"
                                />
                                <CarouselNext
                                    aria-label="Foto siguiente"
                                    className="static size-11 translate-y-0 bg-background! text-foreground!"
                                />
                            </div>
                        )}
                    </Carousel>

                    <section
                        aria-labelledby="titulo-alojamiento"
                        className="space-y-5"
                    >
                        <h2
                            id="titulo-alojamiento"
                            className="font-serif text-3xl"
                        >
                            El alojamiento
                        </h2>
                        {room.descripcion && (
                            <p className="leading-relaxed text-muted-foreground">
                                {room.descripcion}
                            </p>
                        )}
                        <ul className="flex flex-wrap gap-x-5 gap-y-3 border-y border-border py-4 text-sm">
                            {!!room.capacidad && (
                                <li className="flex items-center gap-2">
                                    <Users
                                        className="size-4 text-primary"
                                        aria-hidden="true"
                                    />{' '}
                                    Hasta {room.capacidad} huéspedes
                                </li>
                            )}
                            {room.camas && (
                                <li className="flex items-center gap-2">
                                    <BedDouble
                                        className="size-4 text-primary"
                                        aria-hidden="true"
                                    />{' '}
                                    {room.camas}
                                </li>
                            )}
                            {room.medidas && (
                                <li className="flex items-center gap-2">
                                    <Ruler
                                        className="size-4 text-primary"
                                        aria-hidden="true"
                                    />{' '}
                                    {room.medidas}
                                </li>
                            )}
                            {!!room.vistas?.length && (
                                <li>{room.vistas.join(', ')}</li>
                            )}
                        </ul>

                        <Accordion multiple className="border-t border-border">
                            {servicios.length > 0 && (
                                <AccordionItem value="servicios">
                                    <AccordionTrigger>
                                        Servicios
                                    </AccordionTrigger>
                                    <AccordionContent>
                                        <ul className="space-y-3">
                                            {servicios.map(
                                                (servicio, indice) => (
                                                    <li
                                                        key={
                                                            servicio.nombre +
                                                            indice
                                                        }
                                                        className="flex gap-2"
                                                    >
                                                        <Check
                                                            className="mt-0.5 size-4 shrink-0 text-primary"
                                                            aria-hidden="true"
                                                        />
                                                        <div>
                                                            <span className="font-medium">
                                                                {
                                                                    servicio.nombre
                                                                }
                                                            </span>
                                                            {' · '}
                                                            {servicio.incluido
                                                                ? 'Incluido'
                                                                : 'Opcional'}
                                                            {servicio.descripcion && (
                                                                <p className="mt-1 text-muted-foreground">
                                                                    {
                                                                        servicio.descripcion
                                                                    }
                                                                </p>
                                                            )}
                                                        </div>
                                                    </li>
                                                ),
                                            )}
                                        </ul>
                                    </AccordionContent>
                                </AccordionItem>
                            )}
                            {!!room.equipamiento?.length && (
                                <AccordionItem value="equipamiento">
                                    <AccordionTrigger>
                                        Equipamiento
                                    </AccordionTrigger>
                                    <AccordionContent>
                                        <ul className="grid gap-2 sm:grid-cols-2">
                                            {room.equipamiento.map((item) => (
                                                <li key={item.nombre}>
                                                    {item.nombre}
                                                    {item.cantidad > 1
                                                        ? ' × ' + item.cantidad
                                                        : ''}
                                                </li>
                                            ))}
                                        </ul>
                                    </AccordionContent>
                                </AccordionItem>
                            )}
                            {!!room.politicas?.length && (
                                <AccordionItem value="politicas">
                                    <AccordionTrigger>
                                        Políticas de la estancia
                                    </AccordionTrigger>
                                    <AccordionContent>
                                        <ul className="space-y-3">
                                            {room.politicas.map((politica) => (
                                                <li key={politica.id}>
                                                    <h3 className="font-medium">
                                                        {politica.titulo}
                                                    </h3>
                                                    {politica.descripcion && (
                                                        <p className="mt-1 text-muted-foreground">
                                                            {
                                                                politica.descripcion
                                                            }
                                                        </p>
                                                    )}
                                                </li>
                                            ))}
                                        </ul>
                                    </AccordionContent>
                                </AccordionItem>
                            )}
                        </Accordion>
                    </section>
                </div>
                <aside
                    aria-label="Tarifa y reserva"
                    className="md:sticky md:top-24"
                >
                    <div className="fixed inset-x-0 bottom-[calc(4rem+env(safe-area-inset-bottom))] z-30 flex flex-wrap items-center justify-between gap-x-3 gap-y-2 border-y border-border bg-card p-3 shadow-md md:static md:flex-col md:items-start md:gap-5 md:border md:p-6 md:shadow-none">
                        <h2 className="hidden font-serif text-2xl md:block">
                            Tu estancia
                        </h2>
                        {precio > 0 && (
                            <p>
                                <strong className="font-serif text-2xl text-primary">
                                    {room.moneda}{' '}
                                    {new Intl.NumberFormat('es-NI').format(
                                        precio,
                                    )}
                                </strong>{' '}
                                <span className="text-sm text-muted-foreground">
                                    por noche
                                </span>
                            </p>
                        )}
                        <Link
                            href={
                                '/habitaciones/' +
                                room.slug +
                                '/reservar' +
                                sufijo
                            }
                            className={buttonVariants({
                                size: 'lg',
                                className:
                                    'h-11 grow rounded-sm md:w-full md:grow-0',
                            })}
                        >
                            Reservar habitación
                        </Link>
                    </div>
                </aside>
            </div>
            {similarRooms.length > 0 && (
                <section
                    aria-labelledby="titulo-habitaciones-similares"
                    className="mt-12 border-t border-border pt-6"
                >
                    <h2
                        id="titulo-habitaciones-similares"
                        className="mb-5 font-serif text-3xl"
                    >
                        Habitaciones similares
                    </h2>
                    <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        {similarRooms.slice(0, 3).map((similar) => (
                            <RoomCard
                                key={similar.id}
                                room={similar}
                                checkIn={checkIn}
                                checkOut={checkOut}
                                filtrosBusqueda={parametros.toString()}
                            />
                        ))}
                    </div>
                </section>
            )}
        </div>
    );
}
