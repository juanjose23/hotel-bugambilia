import { Skeleton } from '@/modules/shared/components/ui/skeleton';

export function PromocionCardSkeleton() {
    return (
        <div className="flex h-full flex-col overflow-hidden rounded-[1.75rem] border border-border bg-card shadow-xs">
            <Skeleton className="aspect-[16/10] w-full rounded-none" />
            <div className="flex flex-1 flex-col p-5 sm:p-6">
                <Skeleton className="h-7 w-4/5" />
                <Skeleton className="mt-3 h-4 w-full" />
                <Skeleton className="mt-2 h-4 w-3/4" />
                <div className="mt-4 flex gap-4">
                    <Skeleton className="h-3.5 w-20" />
                    <Skeleton className="h-3.5 w-28" />
                </div>
                <div className="mt-5 space-y-3 border-t border-border/70 pt-4">
                    <Skeleton className="h-4 w-16" />
                    <Skeleton className="h-4 w-full" />
                    <Skeleton className="h-4 w-2/3" />
                </div>
                <div className="mt-auto pt-6">
                    <Skeleton className="h-3 w-24" />
                    <Skeleton className="mt-2 h-8 w-36" />
                    <div className="mt-4 grid grid-cols-[auto_minmax(0,1fr)] gap-2">
                        <Skeleton className="h-11 w-24 rounded-xl" />
                        <Skeleton className="h-11 rounded-xl" />
                    </div>
                </div>
            </div>
        </div>
    );
}

export function PromocionGridSkeleton({ cantidad = 3 }: { cantidad?: number }) {
    return (
        <div className="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            {Array.from({ length: cantidad }, (_, index) => (
                <PromocionCardSkeleton key={index} />
            ))}
        </div>
    );
}

export default PromocionCardSkeleton;
