import { Head, Link } from '@inertiajs/react';
import { usePage } from '@inertiajs/react';
import { useState } from 'react';
import { ServicioConsultaSheet } from '@/modules/servicios/components/forms/ServicioConsultaSheet';
import { ServicioReservaForm } from '@/modules/servicios/components/forms/ServicioReservaForm';
import { ServicioDetalleHero } from '@/modules/servicios/components/ServicioDetalleHero';
import { ServicioPoliticas } from '@/modules/servicios/components/ServicioPoliticas';
import type { ServicioDetalleProps } from '@/modules/servicios/interfaces';
import { conservarSeleccionReserva } from '@/modules/shared/utils/seleccionReserva';

export const ServicioDetalle = ({
    service,
    fechaMinima,
}: ServicioDetalleProps) => {
    const [consultaAbierta, setConsultaAbierta] = useState(false);
    const {
        props: { hotel, auth },
        url,
    } = usePage();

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
                    {service.reserva_en_linea && auth?.user && (
                        <ServicioReservaForm
                            servicio={service}
                            fechaMinima={fechaMinima}
                        />
                    )}
                    {service.reserva_en_linea && !auth?.user && (
                        <div
                            id="reservar-servicio"
                            className="scroll-mt-24 border border-border bg-card p-5"
                        >
                            <h2 className="font-serif text-2xl">
                                Reserva en línea
                            </h2>
                            <p className="my-3 text-sm text-muted-foreground">
                                Inicia sesión para confirmar. También puedes
                                solicitar información desde la ficha sin una
                                cuenta.
                            </p>
                            <Link
                                className="inline-flex min-h-11 items-center font-semibold text-primary underline underline-offset-4"
                                href={conservarSeleccionReserva(
                                    '/servicios/' +
                                        (service.slug || service.id) +
                                        '/reservar',
                                    url,
                                )}
                            >
                                Ver opciones de reserva
                            </Link>
                        </div>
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
