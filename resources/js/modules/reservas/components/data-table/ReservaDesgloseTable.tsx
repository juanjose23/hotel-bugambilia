import { DataTable } from '@/modules/shared/components/data-table/DataTable';
import { Badge } from '@/modules/shared/components/ui/badge';
import type { DataTableColumn } from '@/modules/shared/interfaces';
import { formatearMoneda } from '@/modules/shared/mappers';
import type { ReservaDesgloseRow } from '../../interfaces';

interface ReservaDesgloseTableProps {
    rows: ReservaDesgloseRow[];
    moneda: string;
}

export function ReservaDesgloseTable({
    rows,
    moneda,
}: ReservaDesgloseTableProps) {
    const columns: DataTableColumn<ReservaDesgloseRow>[] = [
        {
            key: 'concepto',
            header: 'Concepto',
            render: (row) => (
                <div>
                    <p className="font-semibold text-foreground">
                        {row.concepto}
                    </p>
                    <p className="text-xs text-muted-foreground">
                        {row.detalle}
                    </p>
                </div>
            ),
        },
        {
            key: 'cantidad',
            header: 'Cantidad',
            align: 'center',
            render: (row) => (
                <Badge variant="outline" className="tabular-nums">
                    {row.cantidad}
                </Badge>
            ),
        },
        {
            key: 'importe',
            header: 'Importe',
            align: 'right',
            render: (row) => (
                <span
                    className={
                        row.esDescuento
                            ? 'font-semibold text-emerald-600 tabular-nums dark:text-emerald-400'
                            : 'font-semibold text-foreground tabular-nums'
                    }
                >
                    {row.esDescuento ? '-' : ''}
                    {formatearMoneda(row.importe, moneda)}
                </span>
            ),
        },
    ];

    return (
        <DataTable
            title="Desglose de cargos y beneficios"
            columns={columns}
            rows={rows}
            rowKey={(row) => row.id}
        />
    );
}
