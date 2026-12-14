import { DataTable } from '@/modules/shared/components/data-table/DataTable';
import { Badge } from '@/modules/shared/components/ui/badge';
import type { DataTableColumn } from '@/modules/shared/interfaces';
import { formatearMoneda } from '@/modules/shared/mappers';
import type { TarifaCategoriaResumen } from '../../interfaces';

interface HomeTarifasTableProps {
    rows: TarifaCategoriaResumen[];
}

export function HomeTarifasTable({ rows }: HomeTarifasTableProps) {
    if (rows.length === 0) {
        return null;
    }

    const columns: DataTableColumn<TarifaCategoriaResumen>[] = [
        {
            key: 'categoria',
            header: 'Categoría',
            render: (row) => (
                <span className="font-semibold text-foreground">
                    {row.categoria}
                </span>
            ),
        },
        {
            key: 'capacidad',
            header: 'Capacidad máx.',
            align: 'center',
            render: (row) => (
                <Badge variant="outline" className="tabular-nums">
                    Hasta {row.capacidadMaxima}{' '}
                    {row.capacidadMaxima === 1 ? 'huésped' : 'huéspedes'}
                </Badge>
            ),
        },
        {
            key: 'disponibles',
            header: 'Unidades',
            align: 'center',
            render: (row) => (
                <span className="text-xs text-muted-foreground tabular-nums">
                    {row.habitacionesDisponibles}
                </span>
            ),
        },
        {
            key: 'tarifa',
            header: 'Tarifa desde',
            align: 'right',
            render: (row) => (
                <span className="font-bold text-primary tabular-nums">
                    {row.tarifaDesde > 0
                        ? `${formatearMoneda(row.tarifaDesde, row.moneda)} / noche`
                        : 'Consultar'}
                </span>
            ),
        },
    ];

    return (
        <DataTable
            title="Comparativa de tarifas por categoría"
            subtitle="Valores base por noche sujetos a disponibilidad en calendario."
            columns={columns}
            rows={rows}
            rowKey={(row) => row.id}
            badgeLabel={`${rows.length} categorías`}
        />
    );
}

export default HomeTarifasTable;
