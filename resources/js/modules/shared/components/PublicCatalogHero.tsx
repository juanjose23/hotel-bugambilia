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
        <header className="border-b border-border">
            <div className="site-container grid grid-cols-1 items-center gap-6 py-6 sm:py-8 md:grid-cols-[minmax(0,.85fr)_minmax(0,1.15fr)] lg:gap-14 lg:py-11">
                <div className="border-l-2 border-[#a18459] py-1 pl-4 sm:pl-6">
                    <h1 className="font-serif text-4xl leading-tight font-medium tracking-tight text-balance sm:text-5xl lg:text-6xl">
                        {titulo}
                    </h1>
                    {descripcion && (
                        <p className="mt-3 max-w-md leading-relaxed text-muted-foreground">
                            {descripcion}
                        </p>
                    )}
                    {children}
                </div>
                <img
                    src={imagen}
                    alt=""
                    fetchPriority="high"
                    className="aspect-[16/9] w-full object-cover md:aspect-[2/1]"
                />
            </div>
        </header>
    );
}
