import { Skeleton } from '../../ui/skeleton';
import { PromocionGridSkeleton } from '../PromocionCardSkeleton';

export function PromocionesPageSkeleton() {
    return (
        <div
            role="status"
            aria-live="polite"
            aria-label="Cargando promociones"
            data-page-skeleton="promociones"
        >
            <span className="sr-only">
                Cargando las promociones, espera un momento.
            </span>
            <div aria-hidden="true">
                <section className="site-container pt-4 sm:pt-6">
                    <div className="overflow-hidden rounded-[1.75rem] border border-border/60 bg-card md:grid md:grid-cols-[0.9fr_1.1fr]">
                        <Skeleton className="aspect-[16/9] w-full rounded-none md:order-2 md:aspect-auto md:min-h-80" />
                        <div className="px-6 py-7 sm:px-9 sm:py-9 md:order-1">
                            <Skeleton className="h-11 w-4/5 max-w-80" />
                            <Skeleton className="mt-4 h-4 w-full max-w-md" />
                            <Skeleton className="mt-2 h-4 w-2/3 max-w-sm" />
                            <Skeleton className="mt-5 h-4 w-40" />
                        </div>
                    </div>
                </section>

                <div className="mt-5 border-y border-border py-4">
                    <div className="site-container">
                        <div className="flex flex-col gap-3 lg:flex-row-reverse lg:justify-between">
                            <div className="flex gap-2">
                                <Skeleton className="h-11 flex-1 rounded-xl lg:w-72" />
                                <Skeleton className="size-11 rounded-xl" />
                            </div>
                            <div className="flex gap-2 overflow-hidden">
                                {Array.from({ length: 4 }, (_, index) => (
                                    <Skeleton
                                        key={index}
                                        className="h-10 w-32 shrink-0 rounded-full"
                                    />
                                ))}
                            </div>
                        </div>
                        <Skeleton className="mt-3 h-3.5 w-20" />
                    </div>
                </div>

                <section className="site-container py-6 sm:py-8">
                    <PromocionGridSkeleton cantidad={3} />
                </section>
            </div>
        </div>
    );
}

export default PromocionesPageSkeleton;
