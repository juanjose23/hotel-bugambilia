import { Skeleton } from '../../ui/skeleton';
import { HeadingSkeleton } from '../primitives';

export function InfoPageSkeleton() {
    return (
        <section
            role="status"
            aria-live="polite"
            aria-label="Cargando página"
            data-page-skeleton="info"
            className="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8"
        >
            <span className="sr-only">
                Cargando el contenido, espera un momento.
            </span>
            <div aria-hidden="true" className="min-w-0 space-y-8">
                <HeadingSkeleton />
                <Skeleton className="h-64 w-full rounded-3xl" />
                <div className="space-y-4">
                    <Skeleton className="h-6 w-1/2" />
                    <Skeleton className="h-4 w-full" />
                    <Skeleton className="h-4 w-full" />
                    <Skeleton className="h-4 w-4/5" />
                </div>
            </div>
        </section>
    );
}

export default InfoPageSkeleton;
