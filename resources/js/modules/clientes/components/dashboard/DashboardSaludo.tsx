import { Link } from '@inertiajs/react';
import { ArrowUpRight } from 'lucide-react';

export const DashboardSaludo = ({
    nombre,
    reservasActivas,
    pedidosActivos,
}: {
    nombre: string;
    reservasActivas: number;
    pedidosActivos: number;
}) => (
    <header className="flex flex-col justify-between gap-5 rounded-2xl border border-l-4 border-border border-l-primary bg-card p-4 text-card-foreground sm:flex-row sm:items-end sm:p-6">
        <div className="min-w-0">
            <h1 className="font-serif text-3xl leading-tight font-semibold [overflow-wrap:anywhere] sm:text-5xl">
                Hola, {nombre}
            </h1>
            <div className="mt-4 flex flex-wrap gap-2">
                <Link
                    href="/portal/reservas"
                    className="inline-flex min-h-11 items-center rounded-xl border border-border px-3 text-sm font-medium hover:bg-accent"
                >
                    {reservasActivas}{' '}
                    {reservasActivas === 1
                        ? 'reserva activa'
                        : 'reservas activas'}
                </Link>
                {pedidosActivos > 0 && (
                    <Link
                        href="/portal/pedidos"
                        className="inline-flex min-h-11 items-center rounded-xl border border-border px-3 text-sm font-medium hover:bg-accent"
                    >
                        {pedidosActivos}{' '}
                        {pedidosActivos === 1
                            ? 'pedido en curso'
                            : 'pedidos en curso'}
                    </Link>
                )}
            </div>
        </div>
        <Link
            href="/habitaciones"
            className="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 self-start rounded-full bg-primary px-5 text-sm font-semibold text-primary-foreground hover:bg-primary/90 focus-visible:ring-2 focus-visible:ring-ring sm:self-auto"
        >
            Reservar habitación
            <ArrowUpRight className="size-4" aria-hidden="true" />
        </Link>
    </header>
);

export default DashboardSaludo;
