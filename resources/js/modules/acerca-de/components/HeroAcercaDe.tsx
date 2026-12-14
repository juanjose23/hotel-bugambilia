import { Link } from '@inertiajs/react';

interface HeroAcercaDeProps {
    nombre: string;
    historia: string;
}

export function HeroAcercaDe({ nombre, historia }: HeroAcercaDeProps) {
    return (
        <section
            aria-labelledby="titulo-nosotros"
            className="border-b border-border"
        >
            <div className="site-container grid items-center gap-6 py-8 md:grid-cols-2 md:gap-12 md:py-12">
                <div className="border-l-2 border-[#a18459] pl-4 sm:pl-6">
                    <p className="mb-2 text-sm font-semibold text-primary">
                        Estelí, Nicaragua
                    </p>
                    <h1
                        id="titulo-nosotros"
                        className="font-serif text-4xl leading-tight tracking-tight sm:text-6xl"
                    >
                        {nombre}
                    </h1>
                    <p className="mt-3 font-serif text-xl text-primary">
                        El lujo del Norte
                    </p>
                    {historia && (
                        <p className="mt-4 line-clamp-4 max-w-prose leading-relaxed text-muted-foreground">
                            {historia}
                        </p>
                    )}
                    <div className="mt-5 flex flex-wrap gap-x-5 gap-y-2 text-sm font-semibold text-primary">
                        <Link
                            href="/habitaciones"
                            className="inline-flex min-h-11 items-center underline underline-offset-4"
                        >
                            Explorar habitaciones
                        </Link>
                        <Link
                            href="/contacto"
                            className="inline-flex min-h-11 items-center underline underline-offset-4"
                        >
                            Ubicación y contacto
                        </Link>
                    </div>
                </div>
                <img
                    src="/images/hero-secondary.webp"
                    alt="Instalaciones de Hotel Bugambilias"
                    className="aspect-[4/3] w-full object-cover md:aspect-video"
                />
            </div>
        </section>
    );
}
