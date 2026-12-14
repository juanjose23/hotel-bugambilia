import { ArrowDown } from 'lucide-react';
import { PublicCatalogHero } from '@/modules/shared/components/PublicCatalogHero';

export function HeroContacto() {
    return (
        <PublicCatalogHero
            titulo="Contacto y ubicación"
            descripcion="Habla con recepción para consultar tu reserva, organizar tu llegada o conocer los servicios del hotel."
            imagen="/images/hero-main.webp"
        >
            <a
                href="#formulario-contacto"
                className="mt-4 inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-primary underline underline-offset-4"
            >
                Enviar un mensaje{' '}
                <ArrowDown className="size-4" aria-hidden="true" />
            </a>
        </PublicCatalogHero>
    );
}
