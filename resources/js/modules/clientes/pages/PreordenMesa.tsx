import { Head, Link, useForm } from '@inertiajs/react';
import { Minus, Plus } from 'lucide-react';
import { useState } from 'react';
import { Button, buttonVariants } from '@/modules/shared/components/ui/button';
import { Input } from '@/modules/shared/components/ui/input';
import { PortalPageHeading } from '../components/layouts/PortalPageHeading';

type Plato = { id: number; nombre: string; precio: number; moneda: string };
type Seleccion = {
    plato_id: number;
    cantidad: number;
    observaciones?: string | null;
};

export default function PreordenMesa({
    reserva,
    menu,
    seleccion,
    incluidos,
}: {
    reserva: { id: number; codigo: string; mesa: string };
    menu: Plato[];
    seleccion: Seleccion[];
    incluidos: { plato_id: number; nombre: string; cantidad: number }[];
}) {
    const [filtro, setFiltro] = useState('');
    const form = useForm({
        items: seleccion.map(({ plato_id, cantidad, observaciones }) => ({
            plato_id,
            cantidad,
            observaciones,
        })),
    });
    const cantidades = new Map(
        form.data.items.map((item) => [item.plato_id, item.cantidad]),
    );
    const platos = new Map(menu.map((plato) => [plato.id, plato]));
    const total = form.data.items.reduce(
        (suma, item) =>
            suma + (platos.get(item.plato_id)?.precio ?? 0) * item.cantidad,
        0,
    );
    const yaNoDisponible = form.data.items.filter(
        (item) => !platos.has(item.plato_id),
    );

    function ajustar(id: number, delta: number) {
        const item = form.data.items.find((valor) => valor.plato_id === id);
        const cantidad = (item?.cantidad ?? 0) + delta;

        if (cantidad > 50) {
            return;
        }

        const otros = form.data.items.filter((valor) => valor.plato_id !== id);
        form.setData(
            'items',
            cantidad > 0
                ? [
                      ...otros,
                      {
                          plato_id: id,
                          cantidad,
                          observaciones: item?.observaciones,
                      },
                  ]
                : otros,
        );
    }

    return (
        <div className="portal-page">
            <Head title="Preorden de mesa" />
            <PortalPageHeading
                title="Preorden de mesa"
                description={reserva.mesa + ' · ' + reserva.codigo}
                action={
                    <Link
                        className={buttonVariants({
                            variant: 'outline',
                            className: 'min-h-11',
                        })}
                        href={'/portal/reservas/' + reserva.id}
                    >
                        Volver a la reserva
                    </Link>
                }
            />
            {incluidos.length > 0 && (
                <section
                    className="portal-panel space-y-2"
                    aria-labelledby="platos-incluidos"
                >
                    <h2 id="platos-incluidos" className="font-serif text-xl">
                        Platos de tu reserva
                    </h2>
                    <ul className="space-y-1 text-sm">
                        {incluidos.map((plato) => (
                            <li key={plato.plato_id}>
                                {plato.cantidad} × {plato.nombre}
                            </li>
                        ))}
                    </ul>
                </section>
            )}
            <form
                onSubmit={(evento) => {
                    evento.preventDefault();
                    form.put('/portal/reservas/' + reserva.id + '/preorden');
                }}
                className="portal-panel space-y-4"
            >
                <p className="text-sm text-muted-foreground">
                    Los platos adicionales se cargan a tu cuenta cuando llegues
                    al restaurante.
                </p>
                <label className="block space-y-1 text-sm font-medium">
                    <span>Buscar plato</span>
                    <Input
                        value={filtro}
                        onChange={(evento) => setFiltro(evento.target.value)}
                    />
                </label>
                {yaNoDisponible.map((item) => (
                    <div
                        key={item.plato_id}
                        className="flex flex-wrap items-center justify-between gap-2 rounded-lg bg-muted p-3 text-sm"
                    >
                        <span>
                            Un plato de tu selección ya no está disponible.
                        </span>
                        <Button
                            type="button"
                            variant="outline"
                            onClick={() =>
                                ajustar(item.plato_id, -item.cantidad)
                            }
                        >
                            Quitar
                        </Button>
                    </div>
                ))}
                <ul className="divide-y divide-border">
                    {menu
                        .filter((plato) =>
                            plato.nombre
                                .toLocaleLowerCase()
                                .includes(filtro.trim().toLocaleLowerCase()),
                        )
                        .map((plato) => (
                            <li
                                key={plato.id}
                                className="flex items-center justify-between gap-2 py-3"
                            >
                                <div className="min-w-0">
                                    <p className="text-sm font-medium break-words">
                                        {plato.nombre}
                                    </p>
                                    <p className="text-sm text-muted-foreground">
                                        {plato.moneda} {plato.precio.toFixed(2)}
                                    </p>
                                </div>
                                <div className="flex shrink-0 items-center gap-1">
                                    <Button
                                        type="button"
                                        variant="outline"
                                        className="size-11"
                                        aria-label={'Quitar ' + plato.nombre}
                                        disabled={!cantidades.get(plato.id)}
                                        onClick={() => ajustar(plato.id, -1)}
                                    >
                                        <Minus />
                                    </Button>
                                    <span className="w-6 text-center tabular-nums">
                                        {cantidades.get(plato.id) ?? 0}
                                    </span>
                                    <Button
                                        type="button"
                                        variant="outline"
                                        className="size-11"
                                        aria-label={'Agregar ' + plato.nombre}
                                        disabled={
                                            (cantidades.get(plato.id) ?? 0) >=
                                            50
                                        }
                                        onClick={() => ajustar(plato.id, 1)}
                                    >
                                        <Plus />
                                    </Button>
                                </div>
                            </li>
                        ))}
                </ul>
                {Object.values(form.errors).length > 0 && (
                    <p role="alert" className="text-sm text-destructive">
                        {Object.values(form.errors)[0]}
                    </p>
                )}
                <div className="flex flex-wrap items-center justify-between gap-3 border-t pt-4">
                    <p className="font-semibold">
                        Total adicional {menu[0]?.moneda} {total.toFixed(2)}
                    </p>
                    <Button
                        type="submit"
                        className="min-h-11"
                        disabled={form.processing || yaNoDisponible.length > 0}
                    >
                        {form.processing ? 'Guardando…' : 'Guardar preorden'}
                    </Button>
                </div>
            </form>
        </div>
    );
}
