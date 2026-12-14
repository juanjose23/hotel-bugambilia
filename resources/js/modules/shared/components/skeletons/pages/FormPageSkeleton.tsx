import { Skeleton } from '../../ui/skeleton';
import { FieldsSkeleton } from '../primitives';

interface FormPageSkeletonProps {
    compact?: boolean;
}

export function FormPageSkeleton({ compact = false }: FormPageSkeletonProps) {
    return (
        <section
            role="status"
            aria-live="polite"
            aria-label="Cargando formulario"
            data-page-skeleton="form"
            className={
                compact
                    ? 'w-full py-2'
                    : 'mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8'
            }
        >
            <span className="sr-only">
                Cargando el formulario, espera un momento.
            </span>
            <div aria-hidden="true" className="min-w-0">
                {compact ? (
                    <FieldsSkeleton count={3} />
                ) : (
                    <div className="grid gap-8 lg:grid-cols-3">
                        <div className="space-y-6 rounded-3xl border border-border bg-card p-5 sm:p-8 lg:col-span-2">
                            <Skeleton className="h-6 w-2/3" />
                            <FieldsSkeleton />
                        </div>
                        <div className="space-y-5 rounded-3xl border border-border bg-card p-6">
                            <Skeleton className="aspect-video w-full rounded-xl" />
                            <Skeleton className="h-5 w-3/4" />
                            <Skeleton className="h-4 w-full" />
                            <Skeleton className="h-9 w-1/2" />
                        </div>
                    </div>
                )}
            </div>
        </section>
    );
}

export default FormPageSkeleton;
