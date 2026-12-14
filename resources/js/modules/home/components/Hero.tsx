import { MapPin } from 'lucide-react';
import type { CategoriaFiltro } from '@/modules/shared/types';
import { HomeBusquedaForm } from './forms/HomeBusquedaForm';

interface HeroProps {
    nombre: string;
    categorias: CategoriaFiltro[];
    capacidades: number[];
}

export const Hero = ({ nombre, categorias, capacidades }: HeroProps) => {
    return (
        <section
            aria-labelledby="titulo-hotel"
            className="mx-auto max-w-7xl px-4 pt-4 sm:px-6 sm:pt-8 lg:px-8"
        >
            <div className="grid overflow-hidden rounded-3xl bg-[var(--hotel-accent)] text-white md:min-h-[26rem] md:grid-cols-[0.9fr_1.1fr]">
                <div className="flex flex-col justify-center px-6 py-10 sm:px-10 lg:px-14">
                    <p className="flex items-center gap-2 text-sm text-emerald-100">
                        <MapPin className="size-4" aria-hidden="true" />
                        <span>Estelí, Nicaragua</span>
                    </p>
                    <h1
                        id="titulo-hotel"
                        className="mt-4 max-w-[12ch] font-serif text-4xl leading-[1.03] font-semibold tracking-tight sm:text-5xl lg:text-6xl"
                    >
                        {nombre}
                    </h1>
                    <p className="mt-4 max-w-sm text-sm leading-relaxed text-emerald-50 sm:text-base">
                        Explora las habitaciones, la piscina y el Restaurante
                        Absoluto. Consulta disponibilidad para tus fechas.
                    </p>
                </div>
                <img
                    src="/images/hero-main.webp"
                    alt="Fachada de Hotel Bugambilias"
                    className="aspect-[16/9] h-full w-full object-cover md:aspect-auto"
                    fetchPriority="high"
                />
            </div>

            <HomeBusquedaForm
                categorias={categorias}
                capacidades={capacidades}
            />
        </section>
    );
};
