import { Skeleton } from '@/modules/shared/components/ui/skeleton';

export function PromocionDestacadaDelMesSkeleton() {
    return (
        <section
            role="status"
            aria-live="polite"
            aria-label="Cargando promoción destacada del mes"
            className="border-b border-border/50 py-6 md:py-10"
        >
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div className="relative overflow-hidden rounded-[2rem] border border-border/60 bg-card md:grid md:grid-cols-[0.55fr_0.45fr]">
                    <div className="flex flex-col justify-center px-6 py-10 sm:px-10 lg:px-14">
                        <Skeleton className="h-3 w-24 font-serif" />
                        <Skeleton className="mt-3 h-10 w-3/4 font-serif" />
                        <Skeleton className="mt-4 h-4 w-full max-w-sm" />
                        <Skeleton className="mt-5 h-8 w-32 rounded-full" />
                        <Skeleton className="mt-8 h-10 w-full rounded-full" />
                    </div>
                    <div className="relative h-full min-h-[18rem] md:aspect-auto md:min-h-[22rem]">
                        <Skeleton className="h-full w-full rounded-none" />
                    </div>
                </div>
            </div>
        </section>
    );
}
