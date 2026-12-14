import { Image as ImageIcon } from 'lucide-react';
import { HomeSectionHeader } from '@/modules/home/components/HomeSectionHeader';
import type { GaleriaNosotros } from '../types';

interface GaleriaSectionProps {
    galeria: GaleriaNosotros[];
}

export function GaleriaSection({ galeria }: GaleriaSectionProps) {
    if (galeria.length === 0) {
        return null;
    }

    return (
        <section
            aria-label="Galería de instalaciones"
            className="border-t border-border/50 py-12 md:py-16"
        >
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <HomeSectionHeader
                    icono={ImageIcon}
                    iconoColor="text-bugambilia-600"
                    titulo="Nuestras instalaciones"
                    descripcion="Espacios diseñados para tu comodidad y descanso."
                    enlace="/habitaciones"
                    enlaceLabel="Ver habitaciones"
                />

                <div className="-mx-4 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-6 sm:mx-0 sm:grid sm:grid-cols-2 sm:gap-6 sm:overflow-visible sm:pb-0 lg:grid-cols-3 xl:grid-cols-4">
                    {galeria.map((item) => (
                        <div
                            key={item.id}
                            className="group w-[min(92vw,300px)] shrink-0 snap-center flex-col overflow-hidden rounded-2xl border border-border bg-card shadow-sm transition-all hover:shadow-md sm:w-auto"
                        >
                            <div className="relative aspect-[4/3] w-full overflow-hidden rounded-t-2xl bg-muted">
                                <img
                                    src={item.imagen}
                                    alt={item.alt}
                                    className="h-full w-full object-cover object-center group-hover:scale-[1.04] motion-safe:transition-transform motion-safe:duration-700"
                                    loading="lazy"
                                />
                                <span className="absolute bottom-3 left-3 z-10 flex items-center gap-1.5 rounded-full bg-black/60 px-2.5 py-1 text-xs font-medium text-white backdrop-blur-sm">
                                    <ImageIcon
                                        className="size-3.5 text-bugambilia-400"
                                        aria-hidden="true"
                                    />
                                    {item.alt}
                                </span>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
