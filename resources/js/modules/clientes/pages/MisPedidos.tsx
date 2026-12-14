import { Head, Link, usePage, usePoll } from '@inertiajs/react';
import { UtensilsCrossed, ChefHat, ShoppingBag } from 'lucide-react';
import { PortalPageHeading } from '@/modules/clientes/components/layouts/PortalPageHeading';
import { PedidoActivoCard } from '@/modules/clientes/components/pedidos/PedidoActivoCard';
import { PedidoHistorialCard } from '@/modules/clientes/components/pedidos/PedidoHistorialCard';
import type {
    ClienteProfile,
    PortalPedidoResumen,
} from '@/modules/clientes/types';
import { buttonVariants } from '@/modules/shared/components/ui/button';

interface MisPedidosProps {
    cliente: ClienteProfile;
    pedidos_activos: PortalPedidoResumen[];
    historial_pedidos: PortalPedidoResumen[];
}

export const MisPedidos = ({
    pedidos_activos = [],
    historial_pedidos = [],
}: MisPedidosProps) => {
    const { restaurante_activo } = usePage().props;
    usePoll(15000, {
        only: ['pedidos_activos', 'historial_pedidos'],
    });
    const todosLosPedidos = [...pedidos_activos, ...historial_pedidos];

    return (
        <>
            <Head title="Mis Pedidos de Restaurante — Hotel Bugambilias">
                <meta
                    name="description"
                    content="Historial y seguimiento de pedidos y comandas de restaurante en Hotel Bugambilias."
                />
            </Head>

            <div className="portal-page">
                <PortalPageHeading
                    title="Mis pedidos"
                    description="Consulta el estado de tus pedidos y las comandas anteriores."
                    action={
                        restaurante_activo && (
                            <Link
                                href="/restaurante/pedir"
                                className={buttonVariants({
                                    className: 'min-h-11',
                                })}
                            >
                                <ShoppingBag
                                    className="size-4"
                                    aria-hidden="true"
                                />
                                Nuevo pedido
                            </Link>
                        )
                    }
                />

                {todosLosPedidos.length === 0 ? (
                    <div className="rounded-3xl border border-dashed border-border/80 bg-secondary/20 p-12 text-center">
                        <UtensilsCrossed className="mx-auto size-14 text-muted-foreground/60" />
                        <h3 className="mt-4 text-lg font-bold text-foreground">
                            Aún no has realizado pedidos en el restaurante
                        </h3>
                        <p className="mx-auto mt-1 max-w-md text-xs text-muted-foreground">
                            Explora nuestro menú con platillos gourmet, cortes
                            selectos y comida típica en Estelí.
                        </p>
                        {restaurante_activo && (
                            <Link
                                href="/restaurante"
                                className={buttonVariants({
                                    variant: 'outline',
                                    className: 'mt-6 min-h-11',
                                })}
                            >
                                Ver el restaurante
                            </Link>
                        )}
                    </div>
                ) : (
                    <div className="space-y-6">
                        {pedidos_activos.length > 0 && (
                            <div className="space-y-4">
                                <h3 className="flex items-center gap-2 text-base font-black text-foreground">
                                    <ChefHat className="size-5 text-primary" />
                                    <span>
                                        Comandas en Preparación (
                                        {pedidos_activos.length})
                                    </span>
                                </h3>

                                <div className="grid grid-cols-1 gap-4">
                                    {pedidos_activos.map((pedido) => (
                                        <PedidoActivoCard
                                            key={pedido.id}
                                            pedido={pedido}
                                        />
                                    ))}
                                </div>
                            </div>
                        )}

                        {historial_pedidos.length > 0 && (
                            <div className="space-y-4 pt-4">
                                <h3 className="text-base font-black text-foreground">
                                    Historial de Órdenes Anteriores (
                                    {historial_pedidos.length})
                                </h3>

                                <div className="grid grid-cols-1 gap-3">
                                    {historial_pedidos.map((pedido) => (
                                        <PedidoHistorialCard
                                            key={pedido.id}
                                            pedido={pedido}
                                        />
                                    ))}
                                </div>
                            </div>
                        )}
                    </div>
                )}
            </div>
        </>
    );
};

export default MisPedidos;
