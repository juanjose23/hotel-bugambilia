import type { ReactNode } from 'react';

export function PortalPageHeading({
    title,
    description,
    action,
}: {
    title: string;
    description?: string;
    action?: ReactNode;
}) {
    return (
        <header className="portal-page-heading">
            <div className="min-w-0">
                <h1>{title}</h1>
                {description && (
                    <p className="mt-2 max-w-prose text-sm leading-relaxed text-muted-foreground">
                        {description}
                    </p>
                )}
            </div>
            {action && <div className="shrink-0">{action}</div>}
        </header>
    );
}
