import { zodResolver } from '@hookform/resolvers/zod';
import { router, usePage } from '@inertiajs/react';
import { useForm, useWatch } from 'react-hook-form';
import type { RegistroFormValues } from '../schemas/registroSchema';
import { registroSchema } from '../schemas/registroSchema';

export function useRegistroForm() {
    const { flash } = usePage().props;
    const form = useForm<RegistroFormValues>({
        resolver: zodResolver(registroSchema),
        defaultValues: {
            tipo_persona: 'natural',
            primer_nombre: '',
            primer_apellido: '',
            razon_social: '',
            email: '',
            phone: '',
            password: '',
            password_confirmation: '',
        },
    });
    const {
        register,
        handleSubmit,
        setError,
        setValue,
        clearErrors,
        control,
        formState: { errors, isSubmitting },
    } = form;
    const tipoPersona = useWatch({ control, name: 'tipo_persona' });

    const onSubmit = (data: RegistroFormValues) => {
        const { primer_nombre, primer_apellido, razon_social, ...cuenta } =
            data;
        const perfil =
            data.tipo_persona === 'juridica'
                ? { razon_social }
                : { primer_nombre, primer_apellido };

        clearErrors('root');

        return new Promise<void>((resolve) => {
            router.post(
                '/auth/registro',
                { ...cuenta, ...perfil },
                {
                    onError: (errores) => {
                        for (const campo of [
                            'primer_nombre',
                            'primer_apellido',
                            'razon_social',
                            'email',
                            'phone',
                            'password',
                            'password_confirmation',
                        ] as const) {
                            const mensaje = errores[campo];

                            if (mensaje) {
                                setError(campo, { message: mensaje });
                            }
                        }

                        const errorGeneral =
                            errores['tipo_persona'] ||
                            errores['tipo_identificacion'] ||
                            errores['numero_identificacion'];

                        if (errorGeneral) {
                            setError('root.envio', { message: errorGeneral });
                        }
                    },
                    onNetworkError: () => {
                        setError('root.envio', {
                            message:
                                'No se pudo conectar. Revisa tu conexión e inténtalo de nuevo.',
                        });

                        return false;
                    },
                    onFinish: () => resolve(),
                },
            );
        });
    };

    return {
        register,
        handleSubmit: handleSubmit(onSubmit),
        setValue,
        clearErrors,
        tipoPersona,
        errors,
        errorServidor: flash?.error || flash?.warning,
        isSubmitting,
    };
}

export default useRegistroForm;
