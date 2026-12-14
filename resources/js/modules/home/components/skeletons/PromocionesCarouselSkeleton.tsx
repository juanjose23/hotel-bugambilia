import { Skeleton } from '@/modules/shared/components/ui/skeleton';

interface PromocionesCarouselSkeletonProps {
    cantidad?: number;
}

export function PromocionesCarouselSkeleton({
    cantidad = 4,
}: PromocionesCarouselSkeletonProps) {
    return (
        <section
            role="status"
            aria-live="polite"
            aria-label="Cargando promociones destacadas"
            className="border-y border-border/50 py-6 md:py-10"
        >
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div className="mb-6 flex items-center justify-between">
                    <div>
                        <Skeleton className="h-3 w-32 font-serif" />
                        <Skeleton className="mt-1 h-3.5 w-32" />
                    </div>
                    <Skeleton className="h-9 w-24 shrink-0 rounded-xl" />
                </div>

                <div className="-mx-4 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-4 sm:mx-0 sm:grid sm:grid-cols-2 sm:gap-6 sm:overflow-visible sm:pb-0 lg:grid-cols-3 xl:grid-cols-4">
                    {Array.from({ length: cantidad }).map((_, index) => (
                        <div
                            key={index}
                            className="w-[min(92vw,300px)] shrink-0 snap-center flex-col overflow-hidden rounded-2xl border border-border bg-card shadow-sm sm:w-auto"
                        >
                            <div className="relative aspect-[16/10] overflow-hidden rounded-t-2xl bg-muted">
                                <Skeleton className="h-full w-full" />
                            </div>
                            <div className="flex flex-1 flex-col p-4">
                                <Skeleton className="h-5 w-3/4 font-serif" />
                                <Skeleton className="mt-2 h-3 w-full" />
                                <Skeleton className="mt-2 h-3 w-2/3" />
                                <div className="mt-auto pt-4">
                                    <div className="flex items-baseline gap-1">
                                        <Skeleton className="h-6 w-24" />
                                        <Skeleton className="h-4 w-12" />
                                    </div>
                                    <div className="mt-3 grid grid-cols-[auto_minmax(0,1fr)] gap-2">
                                        <Skeleton className="h-10 w-20 rounded-xl" />
                                        <Skeleton className="h-10 rounded-xl" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
