import { RotateCcw } from 'lucide-react';
import type { ReactNode } from 'react';
import { Button } from '@/modules/shared/components/ui/button';
import { Card, CardContent } from '@/modules/shared/components/ui/card';

interface CatalogEmptyStateProps {
    icon: ReactNode;
    title: string;
    description: string;
    actionLabel: string;
    onAction: () => void;
}

export function CatalogEmptyState({
    icon,
    title,
    description,
    actionLabel,
    onAction,
}: CatalogEmptyStateProps) {
    return (
        <Card className="border-dashed bg-card/50 py-14 text-center shadow-none">
            <CardContent className="flex flex-col items-center justify-center">
                <div className="mb-4 flex size-12 items-center justify-center rounded-2xl bg-muted text-muted-foreground">
                    {icon}
                </div>
                <h3 className="text-base font-semibold text-foreground">
                    {title}
                </h3>
                <p className="mt-1.5 max-w-sm text-xs leading-relaxed text-muted-foreground">
                    {description}
                </p>
                <Button
                    type="button"
                    onClick={onAction}
                    className="mt-5 rounded-full px-5 text-xs font-semibold"
                >
                    <RotateCcw className="size-3.5" />
                    <span>{actionLabel}</span>
                </Button>
            </CardContent>
        </Card>
    );
}
