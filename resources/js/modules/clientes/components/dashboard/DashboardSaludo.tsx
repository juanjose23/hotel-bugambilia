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
    <header className="flex flex-col justify-between gap-5 rounded-3xl bg-primary p-6 text-primary-foreground sm:flex-row sm:items-end sm:p-9">
        <div className="min-w-0">
            <p className="text-sm font-medium text-primary-foreground/85">
                Mi cuenta · Hotel Bugambilias
            </p>
            <h1 className="mt-2 font-serif text-3xl leading-tight font-semibold [overflow-wrap:anywhere] sm:text-5xl">
                Hola, {nombre}
            </h1>
            <div className="mt-4 flex flex-wrap gap-2">
                <Link
                    href="/portal/reservas"
                    className="inline-flex min-h-11 items-center rounded-xl border border-primary-foreground/30 px-3 text-sm font-medium hover:bg-primary-foreground/10"
                >
                    {reservasActivas}{' '}
                    {reservasActivas === 1
                        ? 'reserva activa'
                        : 'reservas activas'}
                </Link>
                {pedidosActivos > 0 && (
                    <Link
                        href="/portal/pedidos"
                        className="inline-flex min-h-11 items-center rounded-xl border border-primary-foreground/30 px-3 text-sm font-medium hover:bg-primary-foreground/10"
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
            className="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 self-start rounded-full bg-primary-foreground px-5 text-sm font-semibold text-primary hover:bg-primary-foreground/90 focus-visible:ring-2 focus-visible:ring-primary-foreground sm:self-auto"
        >
            Reservar habitación
            <ArrowUpRight className="size-4" aria-hidden="true" />
        </Link>
    </header>
);

export default DashboardSaludo;
