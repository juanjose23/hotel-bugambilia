import type { ReactNode } from 'react';

export interface CatalogFilterOption {
    value: string;
    label: string;
}

export interface DataTableColumn<T> {
    key: string;
    header: string;
    align?: 'left' | 'right' | 'center';
    className?: string;
    render: (row: T) => ReactNode;
}
