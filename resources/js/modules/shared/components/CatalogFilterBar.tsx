import { RotateCcw, Search, SlidersHorizontal, X } from 'lucide-react';
import type { ReactNode, SubmitEvent } from 'react';
import { Badge } from '@/modules/shared/components/ui/badge';
import { Button } from '@/modules/shared/components/ui/button';
import { Input } from '@/modules/shared/components/ui/input';
import type { CatalogFilterOption } from '@/modules/shared/interfaces';

interface CatalogFilterBarProps {
    options: CatalogFilterOption[];
    activeOption: string;
    onSelectOption: (value: string) => void;
    searchValue: string;
    onSearchChange: (value: string) => void;
    onSearchSubmit?: (e: SubmitEvent<HTMLFormElement>) => void;
    onReset: () => void;
    searchPlaceholder: string;
    resultCount: number;
    singularLabel: string;
    pluralLabel: string;
    hasActiveFilters: boolean;
    extraControls?: ReactNode;
}

export function CatalogFilterBar({
    options,
    activeOption,
    onSelectOption,
    searchValue,
    onSearchChange,
    onSearchSubmit,
    onReset,
    searchPlaceholder,
    resultCount,
    singularLabel,
    pluralLabel,
    hasActiveFilters,
    extraControls,
}: CatalogFilterBarProps) {
    const manejarSubmit = (e: SubmitEvent<HTMLFormElement>) => {
        e.preventDefault();
        onSearchSubmit?.(e);
    };

    return (
        <div className="sticky top-16 z-20 border-b border-border bg-card/90 py-3.5 backdrop-blur-xl transition-colors">
            <div className="site-container flex flex-col gap-3 px-4 sm:px-6">
                <div className="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div className="-mx-4 flex scrollbar-none items-center gap-1.5 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0 sm:pb-0">
                        {options.map((opt) => {
                            const activa =
                                activeOption.toLowerCase() ===
                                opt.value.toLowerCase();

                            return (
                                <Button
                                    key={opt.value}
                                    type="button"
                                    variant={activa ? 'default' : 'secondary'}
                                    size="sm"
                                    onClick={() => onSelectOption(opt.value)}
                                    className="h-8 shrink-0 rounded-full px-4 text-xs font-semibold"
                                >
                                    {opt.label}
                                </Button>
                            );
                        })}
                    </div>

                    <div className="flex flex-wrap items-center gap-2.5">
                        <form
                            onSubmit={manejarSubmit}
                            className="relative flex w-full items-center sm:w-64"
                        >
                            <Search className="pointer-events-none absolute left-3 size-3.5 text-muted-foreground" />
                            <Input
                                type="text"
                                value={searchValue}
                                onChange={(e) => onSearchChange(e.target.value)}
                                placeholder={searchPlaceholder}
                                className="h-9 rounded-full bg-background pr-8 pl-8.5 text-xs"
                            />
                            {searchValue && (
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon-xs"
                                    onClick={() => onSearchChange('')}
                                    aria-label="Limpiar búsqueda"
                                    className="absolute right-1.5 rounded-full text-muted-foreground"
                                >
                                    <X className="size-3.5" />
                                </Button>
                            )}
                        </form>

                        {hasActiveFilters && (
                            <Button
                                type="button"
                                variant="ghost"
                                size="sm"
                                onClick={onReset}
                                className="h-9 rounded-full px-3 text-xs font-semibold text-muted-foreground"
                            >
                                <RotateCcw className="size-3.5" />
                                <span className="hidden sm:inline">
                                    Limpiar
                                </span>
                            </Button>
                        )}

                        <Badge
                            variant="outline"
                            className="hidden h-8 gap-1.5 px-3 text-xs font-medium text-muted-foreground tabular-nums sm:inline-flex"
                        >
                            <SlidersHorizontal className="size-3 text-primary" />
                            <span>
                                {resultCount}{' '}
                                {resultCount === 1
                                    ? singularLabel
                                    : pluralLabel}
                            </span>
                        </Badge>
                    </div>
                </div>
                {extraControls}
            </div>
        </div>
    );
}
