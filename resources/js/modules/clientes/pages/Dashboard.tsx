import { Head, Link } from '@inertiajs/react';
import { ArrowRight } from 'lucide-react';
import { DashboardAccesosRapidos } from '@/modules/clientes/components/dashboard/DashboardAccesosRapidos';
import { DashboardSaludo } from '@/modules/clientes/components/dashboard/DashboardSaludo';
import { EstanciaActivaBanner } from '@/modules/clientes/components/dashboard/EstanciaActivaBanner';
import { HistorialResumen } from '@/modules/clientes/components/dashboard/HistorialResumen';
import { PedidosRestauranteBanner } from '@/modules/clientes/components/dashboard/PedidosRestauranteBanner';
import type {
    ClienteProfile,
    PortalReservaResumen,
    PortalPedidoResumen,
    EstadisticasHuesped,
} from '@/modules/clientes/types';

interface DashboardProps {
    cliente: ClienteProfile;
    estancia_activa?: PortalReservaResumen | null;
    reservas_activas: PortalReservaResumen[];
    historial_reservas: PortalReservaResumen[];
    pedidos_activos?: PortalPedidoResumen[];
    historial_pedidos?: PortalPedidoResumen[];
    estadisticas: EstadisticasHuesped;
}

export const Dashboard = ({
    cliente,
    estancia_activa,
    reservas_activas = [],
    historial_reservas = [],
    pedidos_activos = [],
    historial_pedidos = [],
    estadisticas,
}: DashboardProps) => {
    const tieneReservas = estadisticas.total_reservas > 0;
    const proximas = reservas_activas
        .filter((reserva) => reserva.id !== estancia_activa?.id)
        .slice(0, 3);

    return (
        <>
            <Head title="Portal de Huéspedes — Hotel Bugambilias">
                <meta
                    name="description"
                    content="Panel de administración y gestión de estancias y pedidos para huéspedes de Hotel Bugambilias Estelí."
                />
            </Head>

            <div className="mx-auto w-full max-w-6xl space-y-6 px-4 py-5 sm:px-8 sm:py-8 lg:px-10">
                <DashboardSaludo
                    nombre={cliente.nombre}
                    reservasActivas={reservas_activas.length}
                    pedidosActivos={pedidos_activos.length}
                />

                {estancia_activa && (
                    <EstanciaActivaBanner reserva={estancia_activa} />
                )}

                {proximas.length > 0 && (
                    <section
                        aria-labelledby="reservas-en-curso"
                        className="overflow-hidden rounded-2xl border border-border bg-card"
                    >
                        <div className="flex flex-wrap items-center justify-between gap-2 border-b border-border px-5 py-4">
                            <h2
                                id="reservas-en-curso"
                                className="font-serif text-2xl font-semibold"
                            >
                                Reservas en curso
                            </h2>
                            <Link
                                href="/portal/reservas"
                                className="text-sm font-medium text-primary underline-offset-4 hover:underline"
                            >
                                Ver todas
                            </Link>
                        </div>
                        <ul className="divide-y divide-border">
                            {proximas.map((reserva) => (
                                <li key={reserva.id}>
                                    <Link
                                        href={`/portal/reservas/${reserva.id}`}
                                        className="flex min-h-16 items-center gap-3 px-5 py-4 hover:bg-muted/60 focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset"
                                    >
                                        <div className="min-w-0 flex-1">
                                            <p className="text-sm font-semibold break-words">
                                                {reserva.recurso.nombre}
                                            </p>
                                            <p className="mt-1 text-xs break-words text-muted-foreground">
                                                {reserva.codigo_reserva}
                                                {reserva.fecha_check_in
                                                    ? ` · ${reserva.fecha_check_in}`
                                                    : ''}
                                            </p>
                                        </div>
                                        <span className="rounded-full bg-muted px-2.5 py-1 text-xs">
                                            {reserva.estado_label}
                                        </span>
                                        <ArrowRight
                                            className="size-4 shrink-0"
                                            aria-hidden="true"
                                        />
                                    </Link>
                                </li>
                            ))}
                        </ul>
                    </section>
                )}

                {(!tieneReservas || pedidos_activos.length > 0) && (
                    <PedidosRestauranteBanner
                        pedidosActivos={pedidos_activos}
                        historialPedidos={historial_pedidos}
                    />
                )}

                <DashboardAccesosRapidos
                    tieneReservas={tieneReservas}
                    estadisticas={estadisticas}
                    estanciaActiva={estancia_activa}
                />

                {tieneReservas && historial_reservas.length > 0 && (
                    <div className="space-y-4">
                        <div className="flex items-center justify-between">
                            <h2 className="font-serif text-2xl font-semibold text-foreground">
                                Historial de estancias
                            </h2>
                            <Link
                                href="/portal/reservas"
                                className="cursor-pointer text-xs font-bold text-primary hover:underline"
                            >
                                Ver todas
                            </Link>
                        </div>
                        <HistorialResumen reservas={historial_reservas} />
                    </div>
                )}
            </div>
        </>
    );
};

export default Dashboard;
