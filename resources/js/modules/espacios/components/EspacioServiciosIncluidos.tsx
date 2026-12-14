import { Check } from 'lucide-react';
import type { ServicioIncluidoEspacio } from '../types';

export function EspacioServiciosIncluidos({
    servicios = [],
}: {
    servicios?: ServicioIncluidoEspacio[];
}) {
    if (!servicios.length) {
        return null;
    }

    return (
        <section
            aria-labelledby="espacio-equipamiento"
            className="mt-9 border-t border-border pt-6"
        >
            <h2 id="espacio-equipamiento" className="mb-5 font-serif text-3xl">
                Equipamiento y servicios
            </h2>
            <ul className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                {servicios.map((servicio) => (
                    <li
                        key={servicio.id ?? servicio.nombre}
                        className="flex items-start gap-3 border-t border-border p-3"
                    >
                        <Check
                            className="size-4 shrink-0 text-primary"
                            aria-hidden="true"
                        />
                        <div>
                            <h3 className="text-sm font-semibold">
                                {servicio.nombre}
                            </h3>
                            {servicio.descripcion && (
                                <p className="mt-1 text-sm text-muted-foreground">
                                    {servicio.descripcion}
                                </p>
                            )}
                        </div>
                    </li>
                ))}
            </ul>
        </section>
    );
}

export default EspacioServiciosIncluidos;
