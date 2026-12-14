import type { useBeneficioAnticipo } from '../../hooks/useBeneficioAnticipo';

export function SelectorBeneficioAnticipo({
    anticipo,
    total,
    moneda = 'C$',
}: {
    anticipo: ReturnType<typeof useBeneficioAnticipo>;
    total: number;
    moneda?: string;
}) {
    if (anticipo.cargando) {
        return <p role="status">Consultando beneficios de anticipo…</p>;
    }

    if (anticipo.error) {
        return (
            <button
                type="button"
                className="underline"
                onClick={anticipo.actualizar}
            >
                Volver a consultar beneficios
            </button>
        );
    }

    const monto = Math.round(total * (anticipo.porcentaje ?? 0)) / 100;

    return (
        <fieldset className="space-y-3 rounded-xl border bg-card p-4">
            <legend className="px-2 font-semibold">
                Beneficio de anticipo
            </legend>
            {anticipo.opciones.length > 0 ? (
                <div className="space-y-2">
                    {anticipo.opciones.map((opcion) => (
                        <label
                            key={opcion.id}
                            className="flex cursor-pointer gap-3 rounded-lg border p-3"
                        >
                            <input
                                type="radio"
                                name="beneficio_anticipo_opcion"
                                checked={anticipo.beneficio?.id === opcion.id}
                                onChange={() =>
                                    anticipo.setSeleccion(opcion.id)
                                }
                            />
                            <span>
                                <strong>
                                    {opcion.nombre} · {opcion.porcentaje} %
                                </strong>
                                {opcion.descripcion && (
                                    <span className="block text-sm text-muted-foreground">
                                        {opcion.descripcion}
                                    </span>
                                )}
                            </span>
                        </label>
                    ))}
                </div>
            ) : (
                <p className="text-sm">
                    Anticipo general · {anticipo.porcentaje} %
                </p>
            )}
            {anticipo.listo && (
                <p className="text-sm">
                    Estimación de hoy {moneda} {monto.toFixed(2)} · Saldo{' '}
                    {moneda} {(total - monto).toFixed(2)}
                </p>
            )}
            <button
                type="button"
                onClick={anticipo.actualizar}
                className="text-sm underline"
            >
                Actualizar beneficios
            </button>
        </fieldset>
    );
}
