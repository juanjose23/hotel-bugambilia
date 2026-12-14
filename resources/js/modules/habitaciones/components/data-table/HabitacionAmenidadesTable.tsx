import { CheckCircle2, Info } from 'lucide-react';
import { DataTable } from '@/modules/shared/components/data-table/DataTable';
import { Badge } from '@/modules/shared/components/ui/badge';
import type { DataTableColumn } from '@/modules/shared/interfaces';
import type { HabitacionEspecificacionRow } from '../../interfaces';

interface HabitacionAmenidadesTableProps {
    rows: HabitacionEspecificacionRow[];
}

export function HabitacionAmenidadesTable({
    rows,
}: HabitacionAmenidadesTableProps) {
    if (rows.length === 0) {
        return null;
    }

    const columns: DataTableColumn<HabitacionEspecificacionRow>[] = [
        {
            key: 'concepto',
            header: 'Elemento',
            render: (row) => (
                <span className="font-semibold text-foreground">
                    {row.concepto}
                </span>
            ),
        },
        {
            key: 'categoria',
            header: 'Categoría',
            render: (row) => (
                <Badge variant="outline" className="text-[11px]">
                    {row.categoria}
                </Badge>
            ),
        },
        {
            key: 'detalle',
            header: 'Descripción',
            render: (row) => (
                <span className="text-xs text-muted-foreground">
                    {row.detalle}
                </span>
            ),
        },
        {
            key: 'incluido',
            header: 'Estado',
            align: 'right',
            render: (row) =>
                row.incluido ? (
                    <Badge variant="success" className="gap-1">
                        <CheckCircle2 className="size-3" />
                        <span>Incluido</span>
                    </Badge>
                ) : (
                    <Badge variant="secondary" className="gap-1">
                        <Info className="size-3" />
                        <span>Opcional</span>
                    </Badge>
                ),
        },
    ];

    return (
        <DataTable
            title="Especificaciones y amenidades de la habitación"
            subtitle="Detalle técnico, equipamiento y servicios disponibles."
            columns={columns}
            rows={rows}
            rowKey={(row) => row.id}
            searchable={rows.length > 6}
            searchPlaceholder="Buscar amenidad o equipo..."
            searchPredicate={(row, q) =>
                row.concepto.toLowerCase().includes(q) ||
                row.categoria.toLowerCase().includes(q) ||
                row.detalle.toLowerCase().includes(q)
            }
        />
    );
}
