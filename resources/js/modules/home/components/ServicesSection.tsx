import { Link } from '@inertiajs/react';
import { CheckCircle2 } from 'lucide-react';

import type { EspacioHomeItem, ServicioHomeItem } from '../interfaces';
import {
    construirEnlaceEspacio,
    construirEnlaceServicio,
    resolverIconoPorTexto,
} from '../utils';
import { HomeSectionHeader } from './HomeSectionHeader';

interface PropsServicesSection {
    espacios?: EspacioHomeItem[];
    servicios?: ServicioHomeItem[];
}

export const ServicesSection = ({
    espacios = [],
    servicios = [],
}: PropsServicesSection) => {
    const tieneEspacios = espacios.length > 0;
    const tieneServicios = servicios.length > 0;

    if (!tieneEspacios && !tieneServicios) {
        return null;
    }

    return (
        <section
            aria-label="Espacios y servicios del hotel"
            className="border-y border-border bg-muted/40 py-12 md:py-20"
        >
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                {tieneEspacios && (
                    <div className="mb-8 sm:mb-12 lg:mb-16">
                        <HomeSectionHeader
                            titulo="Espacios del hotel"
                            descripcion="Jardines, salones y áreas para tu estancia o evento social."
                            enlace="/espacios"
                            enlaceLabel="Ver todos los espacios"
                        />

                        <div className="grid grid-cols-1 gap-4 sm:gap-6 lg:grid-cols-2 xl:grid-cols-3">
                            {espacios.map((espacio) => {
                                const Icono = resolverIconoPorTexto(
                                    espacio.tipo || espacio.nombre,
                                );
                                const enlace = construirEnlaceEspacio(espacio);

                                return (
                                    <Link
                                        key={espacio.id}
                                        href={enlace}
                                        className="group flex flex-col overflow-hidden rounded-lg border border-border bg-card transition-all duration-300 hover:border-bugambilia-300/50"
                                    >
                                        <div className="relative aspect-[4/3] w-full overflow-hidden rounded-t-lg bg-muted">
                                            {espacio.imagen ? (
                                                <img
                                                    src={espacio.imagen}
                                                    alt={espacio.nombre}
                                                    className="h-full w-full object-cover"
                                                    loading="lazy"
                                                />
                                            ) : (
                                                <div className="flex h-full w-full items-center justify-center bg-muted/50 text-muted-foreground/40">
                                                    <Icono className="size-10" />
                                                </div>
                                            )}
                                            {espacio.categoria && (
                                                <span className="absolute top-3 left-3 rounded-full border border-white/20 bg-background/90 px-2 py-0.5 text-[10px] font-bold text-foreground shadow-xs backdrop-blur-md">
                                                    {espacio.categoria}
                                                </span>
                                            )}
                                        </div>

                                        <div className="flex flex-1 flex-col justify-between p-4">
                                            <div>
                                                <div className="flex items-center gap-2">
                                                    <div className="flex size-6 shrink-0 items-center justify-center rounded-lg bg-bugambilia-50 text-bugambilia-600">
                                                        <Icono
                                                            className="size-4"
                                                            aria-hidden="true"
                                                        />
                                                    </div>
                                                    <h3 className="font-serif text-xl font-medium text-foreground">
                                                        {espacio.nombre}
                                                    </h3>
                                                </div>
                                                <p className="mt-2 line-clamp-2 text-sm leading-relaxed text-muted-foreground">
                                                    {espacio.descripcion}
                                                </p>
                                            </div>

                                            <div className="mt-3 flex items-center justify-between border-t border-border/60 pt-3 text-[11px] font-bold text-muted-foreground">
                                                <span>
                                                    {espacio.capacidad_personas
                                                        ? `Hasta ${espacio.capacidad_personas} personas`
                                                        : 'Disponible'}
                                                </span>
                                            </div>
                                        </div>
                                    </Link>
                                );
                            })}
                        </div>
                    </div>
                )}

                {tieneServicios && (
                    <div className="mt-8 sm:mt-12 lg:mt-16">
                        <div className="mt-8 sm:mt-10">
                            <HomeSectionHeader
                                titulo="Servicios y amenidades"
                                descripcion="Experiencias exclusivas para tu estancia en Estelí."
                                enlace="/servicios"
                                enlaceLabel="Ver catálogo de servicios"
                            />

                            <div className="grid grid-cols-1 gap-4 sm:gap-6 lg:grid-cols-2 xl:grid-cols-3">
                                {servicios.map((servicio) => {
                                    const Icono = resolverIconoPorTexto(
                                        servicio.categoria || servicio.nombre,
                                    );
                                    const enlace =
                                        construirEnlaceServicio(servicio);

                                    return (
                                        <Link
                                            key={servicio.id}
                                            href={enlace}
                                            className="group flex flex-col overflow-hidden rounded-lg border border-border bg-card transition-all duration-300 hover:border-bugambilia-300/50"
                                        >
                                            <div className="relative aspect-[4/3] w-full overflow-hidden rounded-t-lg bg-muted">
                                                {servicio.imagen ? (
                                                    <img
                                                        src={servicio.imagen}
                                                        alt={servicio.nombre}
                                                        className="h-full w-full object-cover"
                                                        loading="lazy"
                                                    />
                                                ) : (
                                                    <div className="flex h-full w-full items-center justify-center bg-muted/50 text-muted-foreground/40">
                                                        <Icono className="size-10" />
                                                    </div>
                                                )}
                                                {servicio.categoria && (
                                                    <span className="absolute top-3 left-3 rounded-full border border-white/20 bg-background/90 px-2 py-0.5 text-[10px] font-bold text-foreground shadow-xs backdrop-blur-md">
                                                        {servicio.categoria}
                                                    </span>
                                                )}
                                            </div>

                                            <div className="flex flex-1 flex-col justify-between p-4">
                                                <div>
                                                    <div className="flex items-center gap-2">
                                                        <div className="flex size-6 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                                            <Icono
                                                                className="size-4"
                                                                aria-hidden="true"
                                                            />
                                                        </div>
                                                        <h4 className="font-serif text-xl font-medium text-foreground">
                                                            {servicio.nombre}
                                                        </h4>
                                                    </div>
                                                    <p className="mt-2 line-clamp-2 text-sm leading-relaxed text-muted-foreground">
                                                        {servicio.descripcion}
                                                    </p>
                                                </div>

                                                <div className="mt-auto border-t border-border/60 pt-4">
                                                    <div className="flex items-baseline gap-1">
                                                        <span className="font-serif text-lg font-bold text-bugambilia-600">
                                                            {servicio.moneda ||
                                                                'C$'}{' '}
                                                            {servicio.precio ??
                                                                '—'}
                                                        </span>
                                                        <span className="text-[10px] text-muted-foreground sm:text-xs">
                                                            {servicio.precio !==
                                                                null &&
                                                            servicio.precio !==
                                                                undefined
                                                                ? 'por noche'
                                                                : 'consultar precio'}
                                                        </span>
                                                    </div>
                                                    <div className="mt-2 flex items-center gap-1 text-[10px] text-muted-foreground group-hover:text-foreground sm:text-[11px]">
                                                        <CheckCircle2 className="size-3 text-emerald-500" />
                                                        <span>Disponible</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </Link>
                                    );
                                })}
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </section>
    );
};
