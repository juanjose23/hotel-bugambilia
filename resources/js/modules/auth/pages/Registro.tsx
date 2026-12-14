import { Head } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { AuthLayout } from '@/modules/auth/components/AuthLayout';
import { RegistroForm } from '@/modules/auth/components/forms/RegistroForm';

export const Registro = () => {
    return (
        <AuthLayout
            titulo="Crear cuenta"
            subtitulo="Crea tu cuenta para reservar en línea y consultar tus estancias."
            imagenFondo="/images/hero-secondary.webp"
        >
            <Head>
                <title>Crear Cuenta — Hotel Bugambilias Estelí</title>
                <meta
                    name="description"
                    content="Regístrate como huésped en Hotel Bugambilias Estelí para reservar más rápido y recibir beneficios exclusivos."
                />
            </Head>

            <RegistroForm />
        </AuthLayout>
    );
};

// Layout independiente sin Header/Footer general
Registro.layout = (page: ReactNode) => page;

export default Registro;
