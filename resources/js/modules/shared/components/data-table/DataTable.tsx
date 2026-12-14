import { Search } from 'lucide-react';
import { useMemo, useState } from 'react';
import { Badge } from '@/modules/shared/components/ui/badge';
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/modules/shared/components/ui/card';
import { Input } from '@/modules/shared/components/ui/input';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/modules/shared/components/ui/table';
import type { DataTableColumn } from '@/modules/shared/interfaces';
import { cn } from '@/modules/shared/utils/clases';

interface DataTableProps<T> {
    title?: string;
    subtitle?: string;
    columns: DataTableColumn<T>[];
    rows: T[];
    rowKey: (row: T, index: number) => string | number;
    searchable?: boolean;
    searchPlaceholder?: string;
    searchPredicate?: (row: T, query: string) => boolean;
    emptyMessage?: string;
    badgeLabel?: string;
    className?: string;
}

export function DataTable<T>({
    title,
    subtitle,
    columns,
    rows,
    rowKey,
    searchable = false,
    searchPlaceholder = 'Filtrar registros...',
    searchPredicate,
    emptyMessage = 'Sin registros disponibles.',
    badgeLabel,
    className,
}: DataTableProps<T>) {
    const [query, setQuery] = useState('');

    const filteredRows = useMemo(() => {
        if (!searchable || !query.trim() || !searchPredicate) {
            return rows;
        }

        const q = query.trim().toLowerCase();

        return rows.filter((row) => searchPredicate(row, q));
    }, [query, rows, searchPredicate, searchable]);

    return (
        <Card className={cn('overflow-hidden', className)}>
            {(title || searchable || badgeLabel) && (
                <CardHeader className="flex flex-col gap-3 border-b border-border/70 pb-4 sm:flex-row sm:items-center sm:justify-between">
                    <div className="space-y-1">
                        {title && (
                            <CardTitle className="flex items-center gap-2 text-base">
                                <span>{title}</span>
                                <Badge
                                    variant="secondary"
                                    className="tabular-nums"
                                >
                                    {badgeLabel ?? filteredRows.length}
                                </Badge>
                            </CardTitle>
                        )}
                        {subtitle && (
                            <p className="text-xs text-muted-foreground">
                                {subtitle}
                            </p>
                        )}
                    </div>
                    {searchable && (
                        <div className="relative w-full sm:w-64">
                            <Search className="pointer-events-none absolute top-1/2 left-3 size-3.5 -translate-y-1/2 text-muted-foreground" />
                            <Input
                                type="search"
                                value={query}
                                onChange={(e) => setQuery(e.target.value)}
                                placeholder={searchPlaceholder}
                                className="h-9 rounded-lg pl-8.5 text-xs"
                            />
                        </div>
                    )}
                </CardHeader>
            )}
            <CardContent className="p-0">
                <Table>
                    <TableHeader>
                        <TableRow className="bg-muted/40 hover:bg-muted/40">
                            {columns.map((col) => (
                                <TableHead
                                    key={col.key}
                                    className={cn(
                                        col.align === 'right' && 'text-right',
                                        col.align === 'center' && 'text-center',
                                        col.className,
                                    )}
                                >
                                    {col.header}
                                </TableHead>
                            ))}
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        {filteredRows.length === 0 ? (
                            <TableRow>
                                <TableCell
                                    colSpan={columns.length}
                                    className="py-8 text-center text-xs text-muted-foreground"
                                >
                                    {emptyMessage}
                                </TableCell>
                            </TableRow>
                        ) : (
                            filteredRows.map((row, idx) => (
                                <TableRow key={rowKey(row, idx)}>
                                    {columns.map((col) => (
                                        <TableCell
                                            key={col.key}
                                            className={cn(
                                                col.align === 'right' &&
                                                    'text-right tabular-nums',
                                                col.align === 'center' &&
                                                    'text-center',
                                                col.className,
                                            )}
                                        >
                                            {col.render(row)}
                                        </TableCell>
                                    ))}
                                </TableRow>
                            ))
                        )}
                    </TableBody>
                </Table>
            </CardContent>
        </Card>
    );
}
