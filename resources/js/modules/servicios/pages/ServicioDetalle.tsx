import { Head } from '@inertiajs/react';
import { useState } from 'react';
import { ServicioConsultaSheet } from '@/modules/servicios/components/forms/ServicioConsultaSheet';
import { ServicioDetalleHero } from '@/modules/servicios/components/ServicioDetalleHero';
import { ServicioReservaForm } from '@/modules/servicios/components/forms/ServicioReservaForm';
import { ServicioPoliticas } from '@/modules/servicios/components/ServicioPoliticas';
import type { ServicioDetalleProps } from '@/modules/servicios/interfaces';
import { usePropiedadesPagina } from '@/modules/shared/hooks/usePropiedadesPagina';

export const ServicioDetalle = ({
    service,
    fechaMinima,
}: ServicioDetalleProps) => {
    const [consultaAbierta, setConsultaAbierta] = useState(false);
    const { hotel } = usePropiedadesPagina();

    const telefonoWhatsApp = (hotel?.whatsapp || '').replace(/\D/g, '');

    return (
        <div className="min-h-screen bg-background font-sans">
            <Head>
                <title>{`${service.nombre} — Hotel Bugambilias`}</title>
                <meta
                    name="description"
                    content={`${service.nombre} en Hotel Bugambilias Estelí. ${service.descripcion || ''}`}
                />
            </Head>

            {/* Cabecera y Detalles de Servicio */}
            <ServicioDetalleHero
                service={service}
                alAbrirConsulta={() => setConsultaAbierta(true)}
                telefonoWhatsApp={telefonoWhatsApp}
            />

            {/* Políticas y Condiciones */}
            <div className="site-container px-4 pb-14 sm:px-6 lg:max-w-5xl">
                <div className="space-y-8">
                    {service.reserva_en_linea && (
                        <ServicioReservaForm
                            servicio={service}
                            fechaMinima={fechaMinima}
                        />
                    )}
                    <ServicioPoliticas politicas={service.politicas} />
                </div>
            </div>

            {/* Sheet Lateral de Consulta */}
            <ServicioConsultaSheet
                abierto={consultaAbierta}
                alCerrar={() => setConsultaAbierta(false)}
                servicio={service}
            />
        </div>
    );
};

export default ServicioDetalle;
