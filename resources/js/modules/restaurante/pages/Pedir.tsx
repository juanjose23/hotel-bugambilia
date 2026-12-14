import { Head, Link, useForm } from '@inertiajs/react';
import { ArrowLeft, ShoppingBag } from 'lucide-react';
import { useRef } from 'react';
import type { FormEvent } from 'react';
import { Button } from '@/modules/shared/components/ui/button';
import { Input } from '@/modules/shared/components/ui/input';

interface PlatoPedido {
    id: number;
    nombre: string;
    precio: number;
    moneda: string;
}

export default function Pedir({ menu }: { menu: PlatoPedido[] }) {
    const form = useForm({ cantidades: {} as Record<number, number> });
    const clave = useRef('');
    const seleccionados = menu.filter(
        ({ id }) => (form.data.cantidades[id] ?? 0) > 0,
    );
    const total = seleccionados.reduce(
        (subtotal, plato) =>
            subtotal + plato.precio * (form.data.cantidades[plato.id] ?? 0),
        0,
    );

    function enviar(evento: FormEvent<HTMLFormElement>) {
        evento.preventDefault();

        if (!seleccionados.length || form.processing) {
            return;
        }

        clave.current ||= crypto.randomUUID();
        form.transform(({ cantidades }) => ({
            clave: clave.current,
            items: seleccionados.map(({ id, precio }) => ({
                plato_id: id,
                precio,
                cantidad: cantidades[id],
            })),
        }));
        form.post('/restaurante/pedir', { preserveScroll: true });
    }

    const error = Object.values(form.errors)[0];

    return (
        <div className="site-container max-w-4xl py-6 sm:py-10">
            <Head title="Pedir al restaurante" />
            <Link
                href="/restaurante"
                className="inline-flex min-h-11 items-center gap-2 text-sm text-primary"
            >
                <ArrowLeft className="size-4" aria-hidden="true" /> Volver al
                restaurante
            </Link>
            <header className="my-5">
                <h1 className="font-serif text-3xl font-semibold sm:text-4xl">
                    Pedir al restaurante
                </h1>
                <p className="mt-2 text-sm text-muted-foreground">
                    Selecciona tus platillos, sigue su preparación en Mis
                    pedidos y retíralos en el restaurante. El pago se realiza al
                    retirar.
                </p>
            </header>
            {menu.length ? (
                <form
                    onSubmit={enviar}
                    className="grid min-w-0 items-start gap-5 md:grid-cols-[minmax(0,1fr)_17rem]"
                >
                    <fieldset className="min-w-0 divide-y rounded-2xl border bg-card">
                        <legend className="sr-only">
                            Platillos disponibles
                        </legend>
                        {menu.map((plato) => (
                            <label
                                key={plato.id}
                                className="flex items-center gap-3 p-4"
                            >
                                <span className="min-w-0 flex-1 text-sm font-semibold">
                                    {plato.nombre}
                                    <span className="mt-1 block font-normal text-muted-foreground">
                                        {plato.moneda} {plato.precio.toFixed(2)}
                                    </span>
                                </span>
                                <Input
                                    type="number"
                                    min={0}
                                    max={10}
                                    step={1}
                                    aria-label={`Cantidad de ${plato.nombre}`}
                                    className="h-11 w-20 shrink-0"
                                    disabled={form.processing}
                                    value={form.data.cantidades[plato.id] ?? 0}
                                    onChange={(event) => {
                                        clave.current = '';
                                        form.clearErrors();
                                        form.setData('cantidades', {
                                            ...form.data.cantidades,
                                            [plato.id]: Number(
                                                event.target.value,
                                            ),
                                        });
                                    }}
                                />
                            </label>
                        ))}
                    </fieldset>
                    <section className="space-y-3 rounded-2xl border bg-card p-4">
                        <h2 className="flex items-center gap-2 font-semibold">
                            <ShoppingBag
                                className="size-4"
                                aria-hidden="true"
                            />{' '}
                            Tu pedido
                        </h2>
                        <p
                            aria-live="polite"
                            className="text-sm text-muted-foreground"
                        >
                            {seleccionados.length}{' '}
                            {seleccionados.length === 1
                                ? 'platillo seleccionado'
                                : 'platillos seleccionados'}
                        </p>
                        <p className="text-sm font-medium">
                            Subtotal {menu[0]?.moneda} {total.toFixed(2)}
                        </p>
                        {error && (
                            <p
                                role="alert"
                                className="text-sm text-destructive"
                            >
                                {error}
                            </p>
                        )}
                        <Button
                            type="submit"
                            disabled={!seleccionados.length || form.processing}
                            className="min-h-11 w-full"
                        >
                            {form.processing ? 'Enviando…' : 'Confirmar pedido'}
                        </Button>
                    </section>
                </form>
            ) : (
                <p className="rounded-2xl border border-dashed p-6 text-sm text-muted-foreground">
                    El restaurante todavía no tiene platillos disponibles para
                    pedir en línea.
                </p>
            )}
        </div>
    );
}
