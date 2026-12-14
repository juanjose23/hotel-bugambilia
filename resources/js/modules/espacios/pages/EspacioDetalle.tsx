import { Head } from '@inertiajs/react';
import { usePage } from '@inertiajs/react';
import { useState } from 'react';
import { EspacioDetalleHero } from '@/modules/espacios/components/EspacioDetalleHero';
import { EspacioServiciosIncluidos } from '@/modules/espacios/components/EspacioServiciosIncluidos';
import { EspacioSimilares } from '@/modules/espacios/components/EspacioSimilares';
import { EspacioCotizacionSheet } from '@/modules/espacios/components/forms/EspacioCotizacionSheet';
import type { EspacioDetalleProps } from '@/modules/espacios/types';

export const EspacioDetalle = ({
    space,
    similarSpaces = [],
    fechaMinima,
    whatsappEventos,
}: EspacioDetalleProps) => {
    const [cotizacionAbierta, setCotizacionAbierta] = useState(false);
    const { hotel } = usePage().props;

    const telefonoWhatsApp = (whatsappEventos || hotel?.whatsapp || '').replace(
        /\D/g,
        '',
    );

    return (
        <div className="min-h-screen bg-background font-sans">
            <Head>
                <title>{`${space.nombre} — Hotel Bugambilias`}</title>
                <meta
                    name="description"
                    content={`${space.nombre} en Hotel Bugambilias Estelí. ${space.descripcion || ''}`}
                />
            </Head>

            {/* Cabecera & Detalle del Espacio */}
            <EspacioDetalleHero
                space={space}
                alAbrirCotizacion={() => setCotizacionAbierta(true)}
                telefonoWhatsApp={telefonoWhatsApp}
            />

            <div className="site-container px-4 pb-16 sm:px-6 lg:max-w-5xl">
                {/* Equipamiento y Amenidades */}
                <EspacioServiciosIncluidos
                    servicios={space.serviciosIncluidos}
                />

                {/* Espacios Similares */}
                <EspacioSimilares similares={similarSpaces} />
            </div>

            {/* Sheet Lateral para Cotización */}
            <EspacioCotizacionSheet
                fechaMinima={fechaMinima}
                whatsappEventos={whatsappEventos}
                abierto={cotizacionAbierta}
                alCerrar={() => setCotizacionAbierta(false)}
                espacio={space}
            />
        </div>
    );
};

export default EspacioDetalle;
