import { MessageCircle, Phone } from 'lucide-react';
import { PublicCatalogHero } from '@/modules/shared/components/PublicCatalogHero';
import { usePropiedadesPagina } from '@/modules/shared/hooks/usePropiedadesPagina';

const enlaceContacto =
    'inline-flex min-h-11 items-center gap-2 rounded-full border border-white/40 px-4 text-sm font-medium text-white hover:bg-white/10 focus-visible:ring-2 focus-visible:ring-white';

export const ContactoHero = () => {
    const { hotel } = usePropiedadesPagina();
    const telefono = hotel?.telefono;
    const whatsapp = (hotel?.whatsapp || telefono)?.replace(/\D/g, '');

    return (
        <PublicCatalogHero
            titulo="Contacta con recepción"
            descripcion="Consulta disponibilidad, solicita información sobre eventos o recibe ayuda con tu reserva."
            imagen="/images/hero-secondary.webp"
        >
            <div className="mt-6 flex flex-wrap gap-2">
                {whatsapp && (
                    <a
                        href={`https://wa.me/${whatsapp}`}
                        target="_blank"
                        rel="noopener noreferrer"
                        className={enlaceContacto}
                    >
                        <MessageCircle className="size-4" aria-hidden="true" />
                        WhatsApp
                    </a>
                )}
                {telefono && (
                    <a
                        href={`tel:${telefono.replace(/[^+\d]/g, '')}`}
                        className={enlaceContacto}
                    >
                        <Phone className="size-4" aria-hidden="true" />
                        {telefono}
                    </a>
                )}
            </div>
        </PublicCatalogHero>
    );
};

export default ContactoHero;
