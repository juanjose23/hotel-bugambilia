import { Head } from '@inertiajs/react';
import { FormularioContacto } from '../components/FormularioContacto';
import { HeroContacto } from '../components/HeroContacto';
import { InfoContacto } from '../components/InfoContacto';
import type { ContactoPageProps } from '../types';

export function Contacto(
    props: ContactoPageProps & {
        asuntoInicial?: string;
        mensajeInicial?: string;
    },
) {
    const { hotelInfo = {} } = props;

    return (
        <>
            <Head title="Contacto - Hotel Bugambilias">
                <meta
                    name="description"
                    content="Contacta con Hotel Bugambilias en Estelí. Escríbenos por WhatsApp, correo o teléfono para reservas y consultas."
                />
            </Head>

            <HeroContacto />

            <InfoContacto hotelInfo={hotelInfo} />

            <FormularioContacto
                asuntoInicial={props.asuntoInicial}
                mensajeInicial={props.mensajeInicial}
            />
        </>
    );
}

export default Contacto;
