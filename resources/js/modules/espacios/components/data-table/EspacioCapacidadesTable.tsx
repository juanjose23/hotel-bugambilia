import { Link } from '@inertiajs/react';
import { DataTable } from '@/modules/shared/components/data-table/DataTable';
import { Badge } from '@/modules/shared/components/ui/badge';
import { buttonVariants } from '@/modules/shared/components/ui/button';
import type { DataTableColumn } from '@/modules/shared/interfaces';
import type { EspacioCapacidadRow } from '../../interfaces';

interface EspacioCapacidadesTableProps {
    rows: EspacioCapacidadRow[];
}

export function EspacioCapacidadesTable({
    rows,
}: EspacioCapacidadesTableProps) {
    if (rows.length === 0) {
        return null;
    }

    const columns: DataTableColumn<EspacioCapacidadRow>[] = [
        {
            key: 'nombre',
            header: 'Espacio',
            render: (row) => (
                <div>
                    <p className="font-semibold text-foreground">
                        {row.nombre}
                    </p>
                    <p className="text-xs text-muted-foreground">
                        {row.ubicacion}
                    </p>
                </div>
            ),
        },
        {
            key: 'tipo',
            header: 'Categoría',
            render: (row) => <Badge variant="outline">{row.tipo}</Badge>,
        },
        {
            key: 'capacidad',
            header: 'Aforo máx.',
            align: 'center',
            render: (row) => (
                <span className="text-xs font-medium tabular-nums">
                    {row.capacidad > 0
                        ? `${row.capacidad} personas`
                        : 'Consultar'}
                </span>
            ),
        },
        {
            key: 'tarifa',
            header: 'Tarifa referencial',
            align: 'right',
            render: (row) => (
                <span className="font-semibold text-primary tabular-nums">
                    {row.tarifaTexto}
                </span>
            ),
        },
        {
            key: 'accion',
            header: 'Acción',
            align: 'right',
            render: (row) => (
                <Link
                    href={
                        row.esRestaurante
                            ? '/restaurante'
                            : `/espacios/${row.slug}`
                    }
                    className={buttonVariants({
                        variant: 'ghost',
                        size: 'xs',
                        className: 'font-semibold text-primary',
                    })}
                >
                    Ver detalles
                </Link>
            ),
        },
    ];

    return (
        <DataTable
            title="Comparativa de capacidades y tarifas"
            subtitle="Resumen operativo de salones y áreas disponibles para reserva."
            columns={columns}
            rows={rows}
            rowKey={(row) => row.id}
            searchable={rows.length > 5}
            searchPlaceholder="Buscar salón o capacidad..."
            searchPredicate={(row, q) =>
                row.nombre.toLowerCase().includes(q) ||
                row.tipo.toLowerCase().includes(q) ||
                row.ubicacion.toLowerCase().includes(q)
            }
        />
    );
}
