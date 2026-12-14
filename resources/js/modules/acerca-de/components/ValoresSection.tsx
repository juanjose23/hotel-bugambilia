import { Activity, Leaf, ShieldCheck, Users } from 'lucide-react';
import { HomeSectionHeader } from '@/modules/home/components/HomeSectionHeader';
import type { ValorHotel } from '../types';

const ICONOS_VALOR: Record<string, { icono: typeof Activity; color: string }> =
    {
        calidez: { icono: Users, color: 'text-bugambilia-600' },
        excelencia: { icono: ShieldCheck, color: 'text-emerald-600' },
        sostenibilidad: { icono: Leaf, color: 'text-rose-600' },
        confianza: { icono: Activity, color: 'text-primary' },
    };

interface ValoresSectionProps {
    valores: ValorHotel[];
}

export function ValoresSection({ valores }: ValoresSectionProps) {
    if (valores.length === 0) {
        return null;
    }

    return (
        <section
            aria-label="Nuestros valores"
            className="border-t border-border/50 bg-muted/30 py-12 md:py-16"
        >
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <HomeSectionHeader
                    icono={ShieldCheck}
                    iconoColor="text-bugambilia-600"
                    titulo="Nuestros valores"
                    descripcion="Los principios que guían cada decisión y cada atención en Hotel Bugambilias."
                />

                <div className="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    {valores.map((valor) => {
                        const entrada = (
                            ICONOS_VALOR as Record<
                                string,
                                { icono: typeof Activity; color: string }
                            >
                        )[valor.id] ?? {
                            icono: Activity,
                            color: 'text-primary',
                        };
                        const Icono = entrada.icono;

                        return (
                            <div
                                key={valor.id}
                                className="group relative flex flex-col rounded-2xl border border-border bg-card p-6 transition-all duration-300 hover:border-bugambilia-600/50 hover:shadow-md"
                            >
                                <div className="{String(entrada.color).replace('text-', 'bg-') + '/10'} {String(entrada.color)} mb-4 flex h-10 w-10 items-center justify-center rounded-xl bg-muted/50">
                                    <Icono
                                        className="size-5"
                                        aria-hidden="true"
                                    />
                                </div>
                                <h3 className="font-serif text-lg font-semibold tracking-tight text-foreground transition-colors group-hover:text-bugambilia-600">
                                    {valor.titulo}
                                </h3>
                                <p className="mt-3 text-sm leading-relaxed text-muted-foreground">
                                    {valor.descripcion}
                                </p>
                            </div>
                        );
                    })}
                </div>
            </div>
        </section>
    );
}
