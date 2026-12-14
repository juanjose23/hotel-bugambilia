import { Skeleton } from '@/modules/shared/components/ui/skeleton';

export function ContactoPageSkeleton() {
    return (
        <div
            role="status"
            aria-live="polite"
            aria-label="Cargando página Contacto"
            data-page-skeleton="contacto"
        >
            <span className="sr-only">
                Cargando la página Contacto, espera un momento.
            </span>
            <div aria-hidden="true" className="space-y-8">
                <section className="mx-auto max-w-7xl px-4 pt-4 sm:px-6 sm:pt-8 lg:px-8">
                    <div className="relative overflow-hidden rounded-[2.5rem] border border-border/60 bg-card md:min-h-[30rem] lg:min-h-[34rem]">
                        <div className="flex flex-col justify-center px-6 py-12 sm:px-10 lg:px-16">
                            <Skeleton className="h-3 w-32 font-serif" />
                            <Skeleton className="mt-3 h-12 w-1/2 font-serif" />
                            <Skeleton className="mt-5 h-4 w-full max-w-md" />
                        </div>
                        <Skeleton className="h-full w-full rounded-none" />
                    </div>
                </section>

                <section className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="mt-10 grid gap-8 md:grid-cols-1 lg:grid-cols-[1fr_420px]">
                        <div className="space-y-6">
                            <div className="rounded-2xl border border-border bg-card p-6 sm:p-8">
                                <Skeleton className="mb-4 h-5 w-24 font-serif" />
                                <Skeleton className="mb-3 h-4 w-3/4" />
                                <Skeleton className="mb-2 h-3 w-full" />
                                <Skeleton className="mb-2 h-3 w-1/2" />
                                <Skeleton className="mb-4 h-3 w-full" />
                                <div className="space-y-3">
                                    {Array.from({ length: 4 }).map((_, i) => (
                                        <div
                                            key={i}
                                            className="flex items-start gap-3"
                                        >
                                            <Skeleton className="mt-0.5 size-5 shrink-0" />
                                            <div className="space-y-2">
                                                <Skeleton className="h-4 w-48" />
                                                <Skeleton className="h-3 w-1/2" />
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>

                        <div className="space-y-6">
                            <div className="rounded-2xl border border-border bg-card p-6 sm:p-8">
                                <div className="mb-6 space-y-2">
                                    <Skeleton className="h-3 w-32 font-serif" />
                                    <Skeleton className="h-3 w-48" />
                                </div>
                                <Skeleton className="mb-4 h-11 w-full rounded-xl" />
                                <Skeleton className="mb-4 h-11 w-full rounded-xl" />
                                <Skeleton className="mb-4 h-11 w-full rounded-xl" />
                                <Skeleton className="mb-4 h-32 w-full rounded-xl" />
                                <Skeleton className="h-12 w-full rounded-full" />
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    );
}
