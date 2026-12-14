import { Skeleton } from '../../ui/skeleton';
import { CardsSkeleton } from '../primitives';

export function CatalogPageSkeleton() {
    return (
        <section
            role="status"
            aria-live="polite"
            aria-label="Cargando catálogo"
            data-page-skeleton="catalog"
            className="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8"
        >
            <span className="sr-only">
                Cargando el catálogo, espera un momento.
            </span>
            <div aria-hidden="true" className="min-w-0 space-y-8">
                <div className="space-y-3">
                    <Skeleton className="h-4 w-24" />
                    <Skeleton className="h-10 w-3/4 max-w-96" />
                    <Skeleton className="h-4 w-full max-w-lg" />
                </div>
                <div className="flex flex-wrap gap-3">
                    <Skeleton className="h-11 w-64 max-w-full rounded-full" />
                    <Skeleton className="h-11 w-32 rounded-full" />
                    <Skeleton className="h-11 w-32 rounded-full" />
                </div>
                <CardsSkeleton count={6} />
            </div>
        </section>
    );
}

export default CatalogPageSkeleton;
