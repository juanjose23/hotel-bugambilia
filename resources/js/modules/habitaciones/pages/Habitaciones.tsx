import { Head, Link, router, usePage } from '@inertiajs/react';
import { BedDouble } from 'lucide-react';
import { HomeBusquedaForm } from '@/modules/home/components/forms/HomeBusquedaForm';
import { CatalogEmptyState } from '@/modules/shared/components/CatalogEmptyState';
import { RoomCard } from '@/modules/shared/components/RoomCard';
import { buttonVariants } from '@/modules/shared/components/ui/button';
import type {
    FiltrosDisponiblesDomain,
    RoomItem,
} from '@/modules/shared/types';

interface HabitacionesProps {
    rooms?: RoomItem[];
    categorias?: string[];
    filtrosDisponibles?: FiltrosDisponiblesDomain;
    pagination?: {
        total: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
}

export default function Habitaciones({
    rooms = [],
    categorias = [],
    pagination,
    filtrosDisponibles,
}: HabitacionesProps) {
    const { url } = usePage();
    const params = new URLSearchParams(url.split('?')[1]);
    const checkIn = params.get('check_in') ?? '';
    const checkOut = params.get('check_out') ?? '';
    const adultos =
        params.get('adultos') ??
        params.get('huespedes') ??
        params.get('personas') ??
        '2';
    const ninos = params.get('ninos') ?? '0';
    const categoria = params.get('categoria') ?? 'todas';
    const orden = params.get('orden');
    const noches =
        checkIn && checkOut
            ? Math.max(
                  0,
                  (Date.parse(checkOut) - Date.parse(checkIn)) / 86_400_000,
              ) || 0
            : 0;
    const capacidades =
        filtrosDisponibles?.capacidades ??
        rooms.flatMap((room) => (room.capacidad ? [room.capacidad] : []));

    return (
        <>
            <Head title="Habitaciones y suites" />
            <div className="border-b border-border">
                <div className="site-container py-7 sm:py-12">
                    <h1 className="border-l-2 border-[#a18459] pl-4 font-serif text-4xl font-medium tracking-tight sm:pl-6 sm:text-6xl">
                        Habitaciones y suites
                    </h1>
                </div>
            </div>
            <HomeBusquedaForm
                key={url}
                categorias={categorias.map((nombre) => ({
                    id: nombre,
                    nombre,
                }))}
                capacidades={capacidades}
                servicios={filtrosDisponibles?.servicios ?? []}
                valoresIniciales={{
                    check_in: checkIn,
                    check_out: checkOut,
                    adultos,
                    ninos,
                    categoria,
                    precio_min: params.get('precio_min') ?? '',
                    precio_max: params.get('precio_max') ?? '',
                    amenidad: params.get('amenidad') ?? 'todas',
                    orden:
                        orden === 'precio-asc' || orden === 'precio-desc'
                            ? orden
                            : 'recomendado',
                }}
            />
            <div className="site-container py-8">
                {rooms.length === 0 ? (
                    <CatalogEmptyState
                        icon={<BedDouble className="size-6" />}
                        title="No encontramos habitaciones para esta búsqueda"
                        description="Prueba cambiando las fechas, la categoría o el número de huéspedes."
                        actionLabel="Restablecer búsqueda"
                        onAction={() => router.get('/habitaciones')}
                    />
                ) : (
                    <>
                        <p className="mb-5 text-sm text-muted-foreground">
                            Resultados disponibles:{' '}
                            {pagination?.total ?? rooms.length}
                        </p>
                        <div className="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                            {rooms.map((room) => (
                                <RoomCard
                                    key={room.id}
                                    room={room}
                                    checkIn={checkIn}
                                    checkOut={checkOut}
                                    noches={noches}
                                    filtrosBusqueda={params.toString()}
                                />
                            ))}
                        </div>
                    </>
                )}
                {(pagination?.prev_page_url || pagination?.next_page_url) && (
                    <nav
                        aria-label="Páginas de habitaciones"
                        className="mt-8 flex justify-between gap-4"
                    >
                        {pagination.prev_page_url && (
                            <Link
                                href={pagination.prev_page_url}
                                className={buttonVariants({
                                    variant: 'outline',
                                })}
                            >
                                Anterior
                            </Link>
                        )}
                        {pagination.next_page_url && (
                            <Link
                                href={pagination.next_page_url}
                                className={buttonVariants({
                                    variant: 'outline',
                                    className: 'ml-auto',
                                })}
                            >
                                Siguiente
                            </Link>
                        )}
                    </nav>
                )}
            </div>
        </>
    );
}
