import {
    PromocionesCarouselSkeleton,
    PromocionDestacadaDelMesSkeleton,
} from '../../../../home/components/skeletons';
import { Skeleton } from '../../ui/skeleton';
import { RoomGridSkeleton } from '../RoomCardSkeleton';
import { ServicioCardSkeleton } from '../ServicioCardSkeleton';

function ServiceSkeletonRow() {
    return (
        <div className="-mx-4 flex gap-4 overflow-hidden px-4 sm:mx-0 sm:grid sm:grid-cols-2 sm:px-0 lg:grid-cols-4">
            {Array.from({ length: 4 }, (_, index) => (
                <ServicioCardSkeleton key={index} />
            ))}
        </div>
    );
}

export function HomePageSkeleton() {
    return (
        <div
            role="status"
            aria-live="polite"
            aria-label="Cargando la página de inicio"
            data-page-skeleton="home"
        >
            <span className="sr-only">
                Cargando la página de inicio, espera un momento.
            </span>
            <div aria-hidden="true" className="space-y-8">
                <section className="mx-auto max-w-7xl px-4 pt-4 sm:px-6 sm:pt-8 lg:px-8">
                    <div className="grid overflow-hidden rounded-3xl border border-border/60 bg-card md:min-h-[26rem] md:grid-cols-[0.9fr_1.1fr]">
                        <div className="flex flex-col justify-center gap-4 px-6 py-10 sm:px-10 lg:px-14">
                            <Skeleton className="h-4 w-32" />
                            <Skeleton className="h-12 w-4/5 max-w-72 sm:h-16" />
                            <Skeleton className="h-4 w-full max-w-sm" />
                            <Skeleton className="h-4 w-2/3 max-w-xs" />
                        </div>
                        <Skeleton className="aspect-[16/9] h-full w-full rounded-none md:aspect-auto" />
                    </div>

                    <div className="mx-auto mt-4 max-w-5xl rounded-2xl border border-border bg-card p-3 shadow-sm sm:p-4 md:-mt-8">
                        <div className="grid grid-cols-2 gap-3 lg:grid-cols-[repeat(4,minmax(0,1fr))_auto] lg:items-end">
                            {Array.from({ length: 4 }, (_, index) => (
                                <div key={index} className="space-y-2">
                                    <Skeleton className="h-3 w-16" />
                                    <Skeleton className="h-10 w-full rounded-xl" />
                                </div>
                            ))}
                            <Skeleton className="col-span-2 h-10 w-full rounded-xl lg:col-span-1 lg:w-36" />
                        </div>
                    </div>
                </section>

                <div className="border-b border-border/60 bg-background/95 py-4">
                    <div className="mx-auto flex max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
                        <div className="flex min-w-0 gap-6 overflow-hidden sm:gap-8">
                            {Array.from({ length: 6 }, (_, index) => (
                                <div
                                    key={index}
                                    className="flex shrink-0 flex-col items-center gap-2"
                                >
                                    <Skeleton className="size-5 rounded-md" />
                                    <Skeleton className="h-3 w-16" />
                                </div>
                            ))}
                        </div>
                        <Skeleton className="h-9 w-24 shrink-0 rounded-2xl" />
                    </div>
                </div>

                <PromocionDestacadaDelMesSkeleton />
                <PromocionesCarouselSkeleton />

                <section className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="mb-5 space-y-2">
                        <Skeleton className="h-9 w-64" />
                        <Skeleton className="h-3.5 w-32" />
                    </div>
                    <RoomGridSkeleton cantidad={4} />
                </section>

                <section className="border-t border-border bg-card/40 py-12 md:py-16">
                    <div className="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
                        <div className="space-y-2">
                            <Skeleton className="h-3 w-32" />
                            <Skeleton className="h-7 w-72" />
                            <Skeleton className="h-3.5 w-full max-w-md" />
                        </div>
                        <ServiceSkeletonRow />

                        <div className="space-y-2 border-t border-border/70 pt-12">
                            <Skeleton className="h-3 w-32" />
                            <Skeleton className="h-6 w-64" />
                            <Skeleton className="h-3.5 w-full max-w-md" />
                        </div>
                        <ServiceSkeletonRow />
                    </div>
                </section>
            </div>
        </div>
    );
}

export default HomePageSkeleton;
