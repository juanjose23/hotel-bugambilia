import { Skeleton } from '../../ui/skeleton';
import { FieldsSkeleton } from '../primitives';

export function DetailPageSkeleton() {
    return (
        <section
            role="status"
            aria-live="polite"
            aria-label="Cargando detalle"
            data-page-skeleton="detail"
            className="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8"
        >
            <span className="sr-only">
                Cargando el detalle, espera un momento.
            </span>
            <div aria-hidden="true" className="min-w-0 space-y-8">
                <div className="grid gap-4 md:grid-cols-3">
                    <Skeleton className="h-64 rounded-3xl md:col-span-2 md:h-96" />
                    <div className="hidden space-y-4 md:block">
                        <Skeleton className="h-44 rounded-2xl" />
                        <Skeleton className="h-44 rounded-2xl" />
                    </div>
                </div>
                <div className="grid gap-8 lg:grid-cols-3">
                    <div className="space-y-4 lg:col-span-2">
                        <Skeleton className="h-7 w-2/3" />
                        <Skeleton className="h-4 w-full" />
                        <Skeleton className="h-4 w-full" />
                        <Skeleton className="h-4 w-3/4" />
                    </div>
                    <div className="rounded-3xl border border-border p-6">
                        <FieldsSkeleton count={2} />
                    </div>
                </div>
            </div>
        </section>
    );
}

export default DetailPageSkeleton;
