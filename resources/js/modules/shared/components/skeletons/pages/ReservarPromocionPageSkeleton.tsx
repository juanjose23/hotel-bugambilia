import { Skeleton } from '../../ui/skeleton';

export function ReservarPromocionPageSkeleton() {
    return (
        <div
            role="status"
            aria-live="polite"
            aria-label="Cargando detalles de la promoción"
            data-page-skeleton="reservar-promocion"
        >
            <span className="sr-only">
                Cargando los detalles de la promoción, espera un momento.
            </span>
            <div aria-hidden="true" className="site-container py-5 sm:py-8">
                <LinkSkeleton />
                <HeaderSkeleton />
                <div className="mt-7 grid items-start gap-6 lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)] lg:gap-8">
                    <FormSkeleton />
                    <AsideSkeleton />
                </div>
            </div>
        </div>
    );
}

function LinkSkeleton() {
    return (
        <Skeleton className="inline-flex h-11 w-48 items-center gap-1.5 rounded-lg" />
    );
}

function HeaderSkeleton() {
    return (
        <header className="mt-4 max-w-3xl">
            <Skeleton className="mt-2 h-10 w-24 font-serif" />
            <Skeleton className="mt-2 h-10 w-3/4 font-serif" />
            <Skeleton className="mt-3 h-6 w-full" />
            <Skeleton className="mt-5 h-10 w-1/3" />
            <Skeleton className="mt-4 h-8 w-1/2" />
        </header>
    );
}

function FormSkeleton() {
    return (
        <section
            aria-label="Formulario de reserva"
            className="rounded-[1.75rem] border border-border bg-card p-5 sm:p-6 lg:order-2"
        >
            <Skeleton className="mt-2 h-10 w-3/4 font-serif" />
            <Skeleton className="mt-1 h-4 w-full" />
            <div className="mt-6 grid gap-4 min-[420px]:grid-cols-2">
                <Skeleton className="h-11 w-full rounded-xl" />
                <Skeleton className="h-11 w-full rounded-xl" />
                <Skeleton className="h-11 w-full rounded-xl" />
            </div>
            <Skeleton className="mt-4 h-11 w-full rounded-xl" />
            <div className="mt-6 border-t border-border pt-6">
                <Skeleton className="mt-2 h-10 w-3/4 font-serif" />
                <Skeleton className="mt-2 h-11 w-full rounded-xl" />
                <Skeleton className="mt-2 h-11 w-full rounded-xl" />
                {Array.from({ length: 3 }, (_, i) => (
                    <Skeleton key={i} className="mt-2 h-11 w-full rounded-xl" />
                ))}
            </div>
            <div className="mt-6 border-t border-border pt-6">
                <Skeleton className="mt-2 h-10 w-3/4 font-serif" />
                <Skeleton className="mt-2 h-12 w-full rounded-full" />
            </div>
        </section>
    );
}

function AsideSkeleton() {
    return (
        <aside className="space-y-5 lg:order-1">
            <Skeleton className="aspect-[16/10] w-full rounded-[1.75rem] bg-muted" />
            <div className="rounded-[1.75rem] border border-border bg-card p-5 sm:p-6">
                <Skeleton className="mt-2 h-4 w-1/3" />
                <Skeleton className="mt-2 h-3 w-full" />
                <Skeleton className="mt-2 h-3 w-1/2" />
                <div className="mt-5 border-t border-border pt-5">
                    <Skeleton className="mt-2 h-4 w-1/3 font-serif" />
                    <Skeleton className="mt-2 h-5 w-full" />
                    <Skeleton className="mt-2 h-4 w-3/4" />
                </div>
                <Skeleton className="mt-5 h-16 w-full border-t border-border pt-4" />
            </div>
        </aside>
    );
}
