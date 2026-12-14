import { zodResolver } from '@hookform/resolvers/zod';
import { router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import { useForm } from 'react-hook-form';
import { contactoSchema } from '../schemas/contactoSchema';
import type { ContactoFormValues } from '../schemas/contactoSchema';

export function useContactoForm(asuntoInicial = '', mensajeInicial = '') {
    const { flash } = usePage().props;
    const [mensajeVisto, setMensajeVisto] = useState<string | null>(null);
    const mensajeExito =
        typeof flash?.exito === 'string' && flash.exito !== mensajeVisto
            ? flash.exito
            : null;

    const form = useForm<ContactoFormValues>({
        resolver: zodResolver(contactoSchema),
        defaultValues: {
            nombre: '',
            email: '',
            telefono: '',
            asunto: asuntoInicial,
            mensaje: mensajeInicial,
        },
    });
    const { setError, clearErrors, reset } = form;

    const mostrarError = () => {
        setError('root.envio', {
            message:
                'No se pudo enviar el mensaje. Revisa tu conexión e inténtalo de nuevo.',
        });

        return false;
    };

    const submit = form.handleSubmit((datos) => {
        clearErrors('root');

        return new Promise<void>((resolve) => {
            router.post('/contacto', datos, {
                preserveScroll: true,
                replace: true,
                onSuccess: () => {
                    reset();
                    setMensajeVisto(null);
                },
                onError: (errores) => {
                    let errorDeCampo = false;

                    for (const nombre of [
                        'nombre',
                        'email',
                        'telefono',
                        'asunto',
                        'mensaje',
                    ] as const) {
                        const mensaje = errores[nombre];

                        if (typeof mensaje === 'string') {
                            setError(nombre, { message: mensaje });
                            errorDeCampo = true;
                        }
                    }

                    if (!errorDeCampo) {
                        setError('root.envio', {
                            message:
                                Object.values(errores)[0] ||
                                'No se pudo enviar el mensaje.',
                        });
                    }
                },
                onHttpException: mostrarError,
                onNetworkError: mostrarError,
                onFinish: () => resolve(),
            });
        });
    });

    return {
        form,
        isSubmitting: form.formState.isSubmitting,
        submit,
        exito: Boolean(mensajeExito),
        mensajeExito,
        resetExito: () => setMensajeVisto(mensajeExito),
    };
}
