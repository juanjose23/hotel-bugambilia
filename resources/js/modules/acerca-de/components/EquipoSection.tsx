import { Link } from '@inertiajs/react';
import { Mail, Phone, Users } from 'lucide-react';
import { HomeSectionHeader } from '@/modules/home/components/HomeSectionHeader';
import type { MiembroEquipo } from '../types';

interface EquipoSectionProps {
    equipo: MiembroEquipo[];
}

export function EquipoSection({ equipo }: EquipoSectionProps) {
    if (equipo.length === 0) {
        return null;
    }

    return (
        <section aria-label="Nuestro equipo" className="py-12 md:py-16">
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <HomeSectionHeader
                    icono={Users}
                    iconoColor="text-bugambilia-600"
                    titulo="Nuestro equipo"
                    descripcion="Personas apasionadas por hacer de tu estancia una experiencia inolvidable."
                    enlace="/contacto"
                    enlaceLabel="Conócenos"
                />

                <div className="-mx-4 flex snap-x snap-mandatory gap-6 overflow-x-auto px-4 pb-6 sm:mx-0 sm:grid sm:grid-cols-2 sm:gap-6 sm:overflow-visible sm:pb-0 lg:grid-cols-3 xl:grid-cols-4">
                    {equipo.map((miembro) => (
                        <div
                            key={miembro.id}
                            className="w-[min(92vw,260px)] shrink-0 snap-center flex-col overflow-hidden rounded-2xl border border-border bg-card shadow-sm transition-all hover:shadow-md sm:w-auto"
                        >
                            <div className="relative aspect-[3/4] w-full overflow-hidden rounded-t-2xl bg-muted">
                                <img
                                    src={miembro.imagen}
                                    alt={miembro.nombre}
                                    className="h-full w-full object-cover object-center group-hover:scale-[1.05] motion-safe:transition-transform motion-safe:duration-700"
                                    loading="lazy"
                                />
                                <span className="absolute bottom-3 left-3 z-10 flex items-center gap-1.5 rounded-full bg-black/60 px-2.5 py-1 text-xs font-medium text-white backdrop-blur-sm">
                                    <Phone
                                        className="size-3.5 text-bugambilia-400"
                                        aria-hidden="true"
                                    />
                                    <span>Disponible</span>
                                </span>
                            </div>

                            <div className="flex flex-1 flex-col p-5">
                                <h3 className="font-serif text-lg font-semibold tracking-tight text-foreground">
                                    {miembro.nombre}
                                </h3>
                                <p className="mt-1 text-sm font-medium text-bugambilia-600">
                                    {miembro.cargo}
                                </p>
                                {miembro.descripcion && (
                                    <p className="mt-3 line-clamp-3 text-sm leading-relaxed text-muted-foreground">
                                        {miembro.descripcion}
                                    </p>
                                )}
                                <div className="mt-auto flex flex-col gap-2 pt-4">
                                    <Link
                                        href={`mailto:${'contacto@hotelbugambilias.com'}`}
                                        className="inline-flex items-center gap-1.5 text-xs font-semibold text-bugambilia-600 hover:underline"
                                    >
                                        <Mail
                                            className="size-3.5"
                                            aria-hidden="true"
                                        />
                                        Escribíles
                                    </Link>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
