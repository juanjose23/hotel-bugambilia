import { Check } from 'lucide-react';
import type { PromocionItem } from '../interfaces';
import { obtenerIncluidosPromocion } from '../utils';

interface PromocionIncluidosProps {
    promocion: PromocionItem;
    limite?: number;
    compact?: boolean;
}

export function PromocionIncluidos({
    promocion,
    limite,
    compact = false,
}: PromocionIncluidosProps) {
    const incluidos = obtenerIncluidosPromocion(promocion);

    if (incluidos.length === 0) {
        return null;
    }

    const visibles = limite ? incluidos.slice(0, limite) : incluidos;
    const restantes = incluidos.length - visibles.length;

    return (
        <section aria-label="Qué incluye la promoción">
            <h3 className="text-sm font-semibold text-foreground">Incluye</h3>
            <ul className={compact ? 'mt-2 space-y-2' : 'mt-3 space-y-3'}>
                {visibles.map((incluido) => (
                    <li
                        key={incluido.id}
                        className="flex items-start gap-2.5 text-sm leading-relaxed"
                    >
                        <Check
                            className="mt-0.5 size-4 shrink-0 text-emerald-600 dark:text-emerald-400"
                            aria-hidden="true"
                        />
                        <div className="min-w-0">
                            <span className="text-foreground">
                                {incluido.nombre}
                            </span>
                            {!compact && incluido.descripcion && (
                                <p className="mt-1 text-xs leading-relaxed text-muted-foreground">
                                    {incluido.descripcion}
                                </p>
                            )}
                        </div>
                    </li>
                ))}
            </ul>
            {restantes > 0 && (
                <p className="mt-2 pl-6 text-xs text-muted-foreground">
                    {restantes === 1
                        ? 'Y 1 elemento más en el detalle'
                        : `Y ${restantes} elementos más en el detalle`}
                </p>
            )}
        </section>
    );
}

export default PromocionIncluidos;
