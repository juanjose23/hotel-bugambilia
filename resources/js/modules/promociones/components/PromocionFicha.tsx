import { Check, Gift, Plus } from 'lucide-react';
import type { PromocionItem, PromocionRecursoItem } from '../interfaces';
import {
    etiquetaTipoRecursoPromocion,
    formatearPrecioPromocion,
    obtenerGaleriaPromocion,
} from '../utils';

interface ListaRecursosProps {
    titulo: string;
    recursos: PromocionRecursoItem[];
    moneda: string;
    incluidos: boolean;
}

function ListaRecursos({
    titulo,
    recursos,
    moneda,
    incluidos,
}: ListaRecursosProps) {
    if (recursos.length === 0) {
        return null;
    }

    const Icono = incluidos ? Check : Plus;

    return (
        <section
            aria-labelledby={`recursos-${incluidos ? 'incluidos' : 'opcionales'}`}
        >
            <h2
                id={`recursos-${incluidos ? 'incluidos' : 'opcionales'}`}
                className="font-serif text-2xl font-semibold text-foreground"
            >
                {titulo}
            </h2>
            <ul className="mt-4 space-y-3">
                {recursos.map((recurso) => {
                    const precioEspecial = Number(recurso.precio_especial ?? 0);

                    return (
                        <li
                            key={recurso.id}
                            className="flex items-start gap-3 rounded-2xl bg-muted/45 p-4"
                        >
                            <Icono
                                className="mt-0.5 size-4 shrink-0 text-primary"
                                aria-hidden="true"
                            />
                            <div className="min-w-0">
                                <p className="text-sm font-semibold text-foreground">
                                    {recurso.nombre ??
                                        etiquetaTipoRecursoPromocion(
                                            recurso.tipo,
                                        )}
                                </p>
                                <p className="mt-1 text-xs leading-relaxed text-muted-foreground">
                                    {etiquetaTipoRecursoPromocion(recurso.tipo)}
                                    {precioEspecial > 0
                                        ? ` · Precio especial: ${formatearPrecioPromocion(precioEspecial, moneda)}`
                                        : incluidos
                                          ? ' · Incluido en el paquete'
                                          : ''}
                                </p>
                            </div>
                        </li>
                    );
                })}
            </ul>
        </section>
    );
}

export function PromocionFicha({ promocion }: { promocion: PromocionItem }) {
    const galeria = obtenerGaleriaPromocion(promocion);
    const incluidos = (promocion.items ?? []).filter((item) => item.incluido);
    const opcionales = (promocion.items ?? []).filter((item) => !item.incluido);
    const beneficios = promocion.beneficios ?? [];

    return (
        <div className="space-y-7">
            <section aria-label={`Galería de ${promocion.nombre}`}>
                <div className="grid grid-cols-2 gap-3">
                    {galeria.map((imagen, index) => (
                        <img
                            key={`${imagen}-${index}`}
                            src={imagen}
                            alt={`${promocion.nombre}, imagen ${index + 1}`}
                            loading="lazy"
                            decoding="async"
                            className={
                                index === 0
                                    ? 'col-span-2 aspect-[16/10] w-full rounded-[1.75rem] object-cover'
                                    : 'aspect-square w-full rounded-2xl object-cover'
                            }
                        />
                    ))}
                </div>
            </section>

            <ListaRecursos
                titulo="Todo lo que incluye"
                recursos={incluidos}
                moneda={promocion.moneda}
                incluidos
            />

            {beneficios.length > 0 && (
                <section aria-labelledby="beneficios-promocion">
                    <h2
                        id="beneficios-promocion"
                        className="font-serif text-2xl font-semibold text-foreground"
                    >
                        Beneficios de la promoción
                    </h2>
                    <ul className="mt-4 space-y-3">
                        {beneficios.map((beneficio) => (
                            <li
                                key={beneficio.id}
                                className="flex items-start gap-3 rounded-2xl border border-border p-4"
                            >
                                <Gift
                                    className="mt-0.5 size-4 shrink-0 text-primary"
                                    aria-hidden="true"
                                />
                                <div>
                                    <h3 className="text-sm font-semibold text-foreground">
                                        {beneficio.titulo}
                                    </h3>
                                    {beneficio.descripcion && (
                                        <p className="mt-1 text-sm leading-relaxed text-muted-foreground">
                                            {beneficio.descripcion}
                                        </p>
                                    )}
                                </div>
                            </li>
                        ))}
                    </ul>
                </section>
            )}

            <ListaRecursos
                titulo="Disponibles como adicionales"
                recursos={opcionales}
                moneda={promocion.moneda}
                incluidos={false}
            />

            {promocion.condiciones && (
                <section
                    aria-labelledby="condiciones-promocion"
                    className="rounded-2xl bg-muted/45 p-5"
                >
                    <h2
                        id="condiciones-promocion"
                        className="font-serif text-2xl font-semibold text-foreground"
                    >
                        Condiciones
                    </h2>
                    <p className="mt-3 text-sm leading-relaxed text-muted-foreground">
                        {promocion.condiciones}
                    </p>
                </section>
            )}
        </div>
    );
}

export default PromocionFicha;
