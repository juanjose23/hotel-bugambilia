import { Heart, ShieldUser, Target } from 'lucide-react';
import { HomeSectionHeader } from '@/modules/home/components/HomeSectionHeader';

interface HistoriaSectionProps {
    mision: string;
    vision: string;
    historia: string;
}

export function HistoriaSection({
    mision,
    vision,
    historia,
}: HistoriaSectionProps) {
    const pilares = [
        {
            icono: Heart,
            color: 'text-bugambilia-600',
            bg: 'bg-bugambilia-50',
            titulo: 'Nuestra historia',
            texto: historia,
        },
        {
            icono: Target,
            color: 'text-emerald-600',
            bg: 'bg-emerald-50',
            titulo: 'Misión',
            texto: mision,
        },
        {
            icono: ShieldUser,
            color: 'text-rose-600',
            bg: 'bg-rose-50',
            titulo: 'Visión',
            texto: vision,
        },
    ];

    return (
        <section
            aria-label="Historia, misión y visión"
            className="py-12 md:py-16"
        >
            <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <HomeSectionHeader
                    icono={Heart}
                    iconoColor="text-bugambilia-600"
                    titulo="Quiénes somos"
                    descripcion="Nuestra razón de ser, lo que nos mueve y hacia dónde vamos."
                />

                <div className="mt-10 grid gap-8 md:grid-cols-3">
                    {pilares.map((pilar) => {
                        const { icono: Icono, titulo, texto } = pilar;

                        return (
                            <div
                                key={titulo}
                                className="rounded-2xl border border-border bg-card p-6 transition-colors hover:border-bugambilia-600/50 sm:p-8"
                            >
                                <div
                                    className={`mb-4 flex h-10 w-10 items-center justify-center rounded-xl ${pilar.bg} ${pilar.color}`}
                                >
                                    <Icono
                                        className="size-5"
                                        aria-hidden="true"
                                    />
                                </div>
                                <h3 className="font-serif text-xl font-semibold tracking-tight text-foreground sm:text-2xl">
                                    {titulo}
                                </h3>
                                <p className="mt-3 text-sm leading-relaxed text-muted-foreground sm:text-base">
                                    {texto}
                                </p>
                            </div>
                        );
                    })}
                </div>
            </div>
        </section>
    );
}
