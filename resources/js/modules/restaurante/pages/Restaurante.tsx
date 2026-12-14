import { Head, Link, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import { RestauranteReservaMesaModal } from '@/modules/restaurante/components/forms/RestauranteReservaMesaModal';
import { RestauranteAmbientes } from '@/modules/restaurante/components/RestauranteAmbientes';
import { RestauranteCta } from '@/modules/restaurante/components/RestauranteCta';
import { RestauranteHero } from '@/modules/restaurante/components/RestauranteHero';
import { RestauranteHorarios } from '@/modules/restaurante/components/RestauranteHorarios';
import { RestauranteMenu } from '@/modules/restaurante/components/RestauranteMenu';
import type { RestaurantePageProps } from '@/modules/restaurante/types';
import { buttonVariants } from '@/modules/shared/components/ui/button';

export const Restaurante = ({
    restaurante,
    ambientes = [],
    mesas = [],
    menu = [],
}: RestaurantePageProps) => {
    const autenticado = Boolean(usePage().props.auth?.user);
    const [modalReservaAbierto, setModalReservaAbierto] = useState(false);

    return (
        <div className="min-h-screen bg-background font-sans">
            <Head>
                <title>{`${restaurante.nombre} — Sabores y Alta Cocina en Estelí`}</title>
                <meta
                    name="description"
                    content={`Disfruta de la mejor experiencia gastronómica en ${restaurante.nombre}. Desayunos buffet, almuerzos a la carta y cenas en terraza climatizada con reservación de mesas en Estelí.`}
                />
            </Head>

            {/* Hero Principal con imagen real */}
            <RestauranteHero restaurante={restaurante} />

            {/* Horarios de Servicio */}
            <RestauranteHorarios restaurante={restaurante} />

            {/* Ambientes del Restaurante y Plano Visual de Mesas */}
            <RestauranteAmbientes
                ambientes={ambientes}
                mesas={mesas}
                alAbrirReserva={() =>
                    autenticado
                        ? setModalReservaAbierto(true)
                        : router.visit('/restaurante/reservar')
                }
            />

            <div className="site-container flex justify-end pt-6">
                <Link
                    href="/restaurante/pedir"
                    className={buttonVariants({ className: 'min-h-11' })}
                >
                    Pedir para retirar
                </Link>
            </div>
            <RestauranteMenu menu={menu} />

            {/* Bloque de Reserva y Contacto */}
            <RestauranteCta restaurante={restaurante} />

            {/* Modal / Drawer de Reservación de Mesas por Horario */}
            <RestauranteReservaMesaModal
                abierto={modalReservaAbierto}
                alCambiarAbierto={setModalReservaAbierto}
                restaurante={restaurante}
                mesas={mesas}
                ambientes={ambientes}
            />
        </div>
    );
};

export default Restaurante;
