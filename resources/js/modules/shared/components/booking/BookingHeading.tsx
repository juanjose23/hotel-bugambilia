import { Link } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';

export function BookingHeading({
    title,
    resource,
    backHref,
    backLabel,
}: {
    title: string;
    resource?: string;
    backHref?: string;
    backLabel?: string;
}) {
    return (
        <header className="booking-heading">
            {backHref && backLabel && (
                <Link
                    href={backHref}
                    className="inline-flex min-h-11 items-center gap-2 text-sm text-muted-foreground hover:text-primary"
                >
                    <ArrowLeft className="size-4" aria-hidden="true" />
                    {backLabel}
                </Link>
            )}
            <h1 className="font-serif text-[clamp(2rem,6vw,3.5rem)] leading-[1.06] tracking-tight text-foreground">
                {title}
            </h1>
            {resource && (
                <p className="mt-2 text-base break-words text-muted-foreground">
                    {resource}
                </p>
            )}
        </header>
    );
}
