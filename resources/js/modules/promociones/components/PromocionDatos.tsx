import { BedDouble, CalendarDays, Clock3, Tag, Users } from 'lucide-react';
import type { LucideIcon } from 'lucide-react';
import type { PromocionItem } from '../interfaces';
import { formatearVigenciaPromocion } from '../utils';

interface PromocionDatosProps {
    promocion: PromocionItem;
    incluirCodigo?: boolean;
}

interface DatoPromocion {
    id: string;
    texto: string;
    icono: LucideIcon;
}

export function PromocionDatos({
    promocion,
    incluirCodigo = false,
}: PromocionDatosProps) {
    const vigencia = formatearVigenciaPromocion(promocion);
    const datos: DatoPromocion[] = [];

    if (promocion.noches_incluidas) {
        datos.push({
            id: 'noches',
            texto: `${promocion.noches_incluidas} ${promocion.noches_incluidas === 1 ? 'noche' : 'noches'}`,
            icono: BedDouble,
        });
    }

    if (promocion.personas_incluidas) {
        datos.push({
            id: 'personas',
            texto: `Hasta ${promocion.personas_incluidas} personas`,
            icono: Users,
        });
    }

    if (vigencia) {
        datos.push({ id: 'vigencia', texto: vigencia, icono: CalendarDays });
    }

    if (promocion.anticipacion_horas) {
        datos.push({
            id: 'anticipacion',
            texto: `Reserva con ${promocion.anticipacion_horas} h de anticipación`,
            icono: Clock3,
        });
    }

    if (incluirCodigo) {
        datos.push({
            id: 'codigo',
            texto: `Código ${promocion.codigo}`,
            icono: Tag,
        });
    }

    if (datos.length === 0) {
        return null;
    }

    return (
        <ul className="flex flex-wrap gap-x-4 gap-y-2 text-xs leading-relaxed text-muted-foreground">
            {datos.map(({ id, texto, icono: Icono }) => (
                <li key={id} className="flex items-start gap-1.5">
                    <Icono
                        className="mt-0.5 size-3.5 shrink-0 text-primary"
                        aria-hidden="true"
                    />
                    <span>{texto}</span>
                </li>
            ))}
        </ul>
    );
}

export default PromocionDatos;
