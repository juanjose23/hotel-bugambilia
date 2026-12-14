import { ArrowDown, Flower2 } from 'lucide-react';

export function Hero({ nombre }: { nombre: string }) {
    return (
        <section aria-labelledby="titulo-hotel" className="home-masthead">
            <div className="home-masthead-inner site-container">
                <div className="home-masthead-copy">
                    <p className="text-sm font-semibold text-primary">
                        Estelí, Nicaragua
                    </p>
                    <h1 id="titulo-hotel" className="font-serif text-primary">
                        {nombre}
                    </h1>
                    <p className="mt-5 max-w-86 text-base leading-relaxed text-muted-foreground">
                        Una tarde en la piscina, una buena mesa en Restaurante
                        Absoluto y una habitación donde descansar.
                    </p>
                    <a
                        href="#seccion-habitaciones"
                        className="home-reserve-link"
                    >
                        Explorar habitaciones{' '}
                        <ArrowDown className="size-4" aria-hidden="true" />
                    </a>
                </div>
                <figure className="home-masthead-frame">
                    <img
                        src="/images/pool-front-view.webp"
                        alt="Piscina y patio de Hotel Bugambilias"
                        fetchPriority="high"
                        decoding="async"
                        className="home-masthead-photo"
                    />
                    <span className="home-bracts" aria-hidden="true">
                        <Flower2 />
                    </span>
                </figure>
            </div>
        </section>
    );
}
