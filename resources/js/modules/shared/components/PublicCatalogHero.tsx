import type { ReactNode } from 'react';

interface PublicCatalogHeroProps {
    titulo: string;
    descripcion?: string | null;
    imagen: string;
    children?: ReactNode;
}

export function PublicCatalogHero({
    titulo,
    descripcion,
    imagen,
    children,
}: PublicCatalogHeroProps) {
    return (
        <section aria-label={titulo} className="site-container py-4 sm:py-7">
            <div className="grid overflow-hidden rounded-3xl bg-[var(--hotel-accent)] text-white md:grid-cols-[0.95fr_1.05fr]">
                <div className="flex flex-col justify-center px-6 py-8 sm:px-10 lg:px-12 lg:py-12">
                    <h1 className="font-serif text-3xl leading-tight font-semibold tracking-tight text-balance sm:text-5xl">
                        {titulo}
                    </h1>
                    {descripcion && (
                        <p className="mt-3 max-w-md text-sm leading-relaxed text-emerald-50 sm:text-base">
                            {descripcion}
                        </p>
                    )}
                    {children}
                </div>
                <img
                    src={imagen}
                    alt=""
                    fetchPriority="high"
                    className="aspect-[2.2] w-full object-cover md:aspect-auto md:h-full md:min-h-64"
                />
            </div>
        </section>
    );
}
