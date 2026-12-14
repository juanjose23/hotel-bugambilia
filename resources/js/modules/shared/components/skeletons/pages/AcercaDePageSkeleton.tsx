import { Skeleton } from '@/modules/shared/components/ui/skeleton';

export function AcercaDePageSkeleton() {
    return (
        <div
            role="status"
            aria-live="polite"
            aria-label="Cargando página Nosotros"
            data-page-skeleton="acerca-de"
        >
            <span className="sr-only">
                Cargando la página Nosotros, espera un momento.
            </span>
            <div aria-hidden="true" className="space-y-8">
                <section className="mx-auto max-w-7xl px-4 pt-4 sm:px-6 sm:pt-8 lg:px-8">
                    <div className="relative overflow-hidden rounded-[2.5rem] border border-border/60 bg-card md:min-h-[34rem] lg:min-h-[40rem]">
                        <div className="flex flex-col justify-center px-6 py-12 sm:px-10 lg:px-16">
                            <Skeleton className="h-3 w-32 font-serif" />
                            <Skeleton className="mt-3 h-12 w-3/4 font-serif" />
                            <Skeleton className="mt-5 h-4 w-full max-w-sm" />
                            <Skeleton className="mt-10 flex gap-4">
                                <Skeleton className="h-8 w-32 rounded-full" />
                                <Skeleton className="h-8 w-24 rounded-full" />
                                <Skeleton className="h-8 w-28 rounded-full" />
                            </Skeleton>
                        </div>
                        <Skeleton className="h-full w-full rounded-none" />
                    </div>
                </section>

                <section className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="mt-10 space-y-2">
                        <Skeleton className="h-3 w-40 font-serif" />
                        <Skeleton className="mt-1 h-3.5 w-24" />
                    </div>
                    <div className="mt-8 grid gap-8 md:grid-cols-3">
                        {Array.from({ length: 3 }).map((_, index) => (
                            <div
                                key={index}
                                className="rounded-2xl border border-border bg-card p-6"
                            >
                                <Skeleton className="mb-4 h-10 w-10 rounded-xl" />
                                <Skeleton className="mb-3 h-6 w-32" />
                                <Skeleton className="h-4 w-full" />
                                <Skeleton className="mt-2 h-3 w-3/4" />
                            </div>
                        ))}
                    </div>
                </section>

                <section className="border-t border-border/50 bg-muted/30 py-12 md:py-16">
                    <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div className="mt-10 space-y-2">
                            <Skeleton className="h-3 w-48 font-serif" />
                            <Skeleton className="mt-1 h-3.5 w-24" />
                        </div>
                        <div className="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                            {Array.from({ length: 4 }).map((_, index) => (
                                <div
                                    key={index}
                                    className="rounded-2xl border border-border bg-card p-6"
                                >
                                    <Skeleton className="mb-4 h-10 w-10 rounded-xl" />
                                    <Skeleton className="mb-3 h-5 w-24 font-serif" />
                                    <Skeleton className="h-3 w-full" />
                                    <Skeleton className="mt-2 h-3 w-3/4" />
                                    <Skeleton className="mt-2 h-3 w-1/2" />
                                </div>
                            ))}
                        </div>
                    </div>
                </section>

                <section className="border-t border-border/50 py-12 md:py-16">
                    <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div className="mt-10 space-y-2">
                            <Skeleton className="h-3 w-48 font-serif" />
                            <Skeleton className="mt-1 h-3.5 w-24" />
                        </div>
                        <div className="-mx-4 flex gap-5 overflow-x-auto px-4 pb-6 sm:mx-0 sm:grid sm:grid-cols-2 sm:gap-6 sm:overflow-visible sm:pb-0 lg:grid-cols-3 xl:grid-cols-4">
                            {Array.from({ length: 6 }).map((_, index) => (
                                <div
                                    key={index}
                                    className="w-[min(92vw,300px)] shrink-0 flex-col overflow-hidden rounded-2xl border border-border bg-card"
                                >
                                    <Skeleton className="aspect-[3/4] w-full rounded-t-2xl" />
                                    <div className="flex flex-1 flex-col p-5">
                                        <Skeleton className="mb-1 h-5 w-3/4 font-serif" />
                                        <Skeleton className="mb-3 h-3 w-1/3" />
                                        <Skeleton className="h-3 w-full" />
                                        <Skeleton className="mt-auto h-8 w-24 rounded-full pt-4" />
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </section>
            </div>
        </div>
    );
}
