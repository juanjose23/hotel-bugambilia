import { Link } from '@inertiajs/react';
import type { LucideIcon } from 'lucide-react';

interface HomeSectionHeaderProps {
    icono?: LucideIcon;
    iconoColor?: string;
    titulo: string;
    descripcion?: string;
    enlace?: string;
    enlaceLabel?: string;
}

export function HomeSectionHeader({
    icono: Icono,
    iconoColor = 'text-bugambilia-600',
    titulo,
    descripcion,
    enlace,
    enlaceLabel,
}: HomeSectionHeaderProps) {
    return (
        <div className="mb-7 flex flex-wrap items-end justify-between gap-x-8 gap-y-3 sm:mb-9">
            <div>
                {Icono && (
                    <Icono
                        className={iconoColor + ' mb-2 size-5'}
                        aria-hidden="true"
                    />
                )}
                <h2 className="font-serif text-4xl leading-none font-medium tracking-tight sm:text-5xl">
                    {titulo}
                </h2>
                {descripcion && (
                    <p className="mt-3 max-w-xl text-sm leading-relaxed text-muted-foreground">
                        {descripcion}
                    </p>
                )}
            </div>
            {enlace && enlaceLabel && (
                <Link
                    href={enlace}
                    className="inline-flex min-h-11 items-center text-sm font-semibold text-primary underline underline-offset-4"
                >
                    {enlaceLabel}
                </Link>
            )}
        </div>
    );
}
