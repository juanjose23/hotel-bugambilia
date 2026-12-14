import type { PromocionItem } from '../interfaces';
import { obtenerPrecioPromocion } from '../utils';

interface PromocionPrecioProps {
    promocion: PromocionItem;
    compact?: boolean;
}

export function PromocionPrecio({
    promocion,
    compact = false,
}: PromocionPrecioProps) {
    const precio = obtenerPrecioPromocion(promocion);
    const tienePrecioFijo = Number(promocion.precio_original ?? 0) > 0;

    return (
        <div>
            {precio.original && (
                <p className="mb-1 text-xs text-muted-foreground">
                    Antes{' '}
                    <span className="line-through">{precio.original}</span>
                </p>
            )}
            <div className="flex flex-wrap items-baseline gap-x-2 gap-y-1">
                <span
                    className={`font-serif font-semibold tracking-tight text-foreground ${
                        tienePrecioFijo
                            ? compact
                                ? 'text-3xl leading-none'
                                : 'text-4xl leading-none'
                            : compact
                              ? 'text-xl leading-tight'
                              : 'text-2xl leading-tight'
                    }`}
                >
                    {precio.principal}
                </span>
                <span className="text-xs leading-relaxed text-muted-foreground">
                    {precio.secundaria}
                </span>
            </div>
        </div>
    );
}

export default PromocionPrecio;
