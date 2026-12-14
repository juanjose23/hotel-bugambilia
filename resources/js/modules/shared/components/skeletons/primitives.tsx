import { Skeleton } from '../ui/skeleton';

export function HeadingSkeleton() {
    return (
        <div className="space-y-3">
            <Skeleton className="h-4 w-24" />
            <Skeleton className="h-9 w-3/4 max-w-96" />
            <Skeleton className="h-4 w-full max-w-lg" />
        </div>
    );
}

export function FieldsSkeleton({ count = 4 }: { count?: number }) {
    return (
        <div className="space-y-5">
            {Array.from({ length: count }, (_, index) => (
                <div key={index} className="space-y-2">
                    <Skeleton className="h-3 w-28" />
                    <Skeleton className="h-11 w-full rounded-xl" />
                </div>
            ))}
            <Skeleton className="h-11 w-full rounded-full" />
        </div>
    );
}

export function CardsSkeleton({ count = 6 }: { count?: number }) {
    return (
        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {Array.from({ length: count }, (_, index) => (
                <div
                    key={index}
                    className="overflow-hidden rounded-3xl border border-border bg-card"
                >
                    <Skeleton className="aspect-4/3 w-full rounded-none" />
                    <div className="space-y-4 p-5">
                        <Skeleton className="h-5 w-3/4" />
                        <Skeleton className="h-3 w-full" />
                        <Skeleton className="h-3 w-2/3" />
                        <div className="flex items-center justify-between gap-4">
                            <Skeleton className="h-7 w-24" />
                            <Skeleton className="h-10 w-28 rounded-full" />
                        </div>
                    </div>
                </div>
            ))}
        </div>
    );
}
