import { Skeleton } from '../../ui/skeleton';
import { CardsSkeleton } from '../primitives';

interface PortalPageSkeletonProps {
    variant?: 'dashboard' | 'history';
}

export function PortalPageSkeleton({
    variant = 'dashboard',
}: PortalPageSkeletonProps) {
    return (
        <section
            role="status"
            aria-live="polite"
            aria-label="Cargando portal"
            data-page-skeleton={`portal-${variant}`}
            className="min-w-0 space-y-8"
        >
            <span className="sr-only">
                Cargando el portal, espera un momento.
            </span>
            <div aria-hidden="true" className="min-w-0 space-y-8">
                {variant === 'dashboard' ? (
                    <>
                        <div className="grid grid-cols-2 gap-4 lg:grid-cols-4">
                            {Array.from({ length: 4 }, (_, index) => (
                                <div
                                    key={index}
                                    className="space-y-4 rounded-2xl border border-border p-5"
                                >
                                    <Skeleton className="size-9 rounded-xl" />
                                    <Skeleton className="h-8 w-16" />
                                    <Skeleton className="h-3 w-3/4" />
                                </div>
                            ))}
                        </div>
                        <CardsSkeleton count={3} />
                    </>
                ) : (
                    <div className="space-y-5">
                        {Array.from({ length: 3 }, (_, index) => (
                            <div
                                key={index}
                                className="flex flex-col gap-5 rounded-3xl border border-border p-5 sm:flex-row"
                            >
                                <Skeleton className="h-36 w-full shrink-0 rounded-xl sm:w-44" />
                                <div className="flex-1 space-y-4">
                                    <Skeleton className="h-5 w-2/3" />
                                    <Skeleton className="h-4 w-full" />
                                    <Skeleton className="h-4 w-3/4" />
                                    <Skeleton className="h-10 w-32 rounded-full" />
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </div>
        </section>
    );
}

export default PortalPageSkeleton;
