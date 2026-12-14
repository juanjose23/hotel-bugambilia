import { zodResolver } from '@hookform/resolvers/zod';
import { router } from '@inertiajs/react';
import { useForm } from 'react-hook-form';
import type { ContactoFormValues } from '../schemas/contactoSchema';
import { contactoSchema } from '../schemas/contactoSchema';

export const useContactoForm = () => {
    const form = useForm<ContactoFormValues>({
        resolver: zodResolver(contactoSchema),
        defaultValues: {
            nombre_completo: '',
            email: '',
            telefono: '',
            asunto: 'Consulta General',
            mensaje: '',
        },
        mode: 'onTouched',
    });

    const handleSubmit = form.handleSubmit(({ nombre_completo, ...data }) => {
        return new Promise<void>((resolve) => {
            router.post(
                '/contacto',
                { ...data, nombre: nombre_completo },
                {
                    preserveScroll: true,
                    onError: (errors) => {
                        const campos = {
                            nombre: 'nombre_completo',
                            email: 'email',
                            telefono: 'telefono',
                            asunto: 'asunto',
                            mensaje: 'mensaje',
                        } as const;

                        for (const [clave, mensaje] of Object.entries(errors)) {
                            const campo = campos[clave as keyof typeof campos];
                            form.setError(campo ?? 'root', {
                                message: mensaje,
                            });
                        }
                    },
                    onCancel: () =>
                        form.setError('root', {
                            message: 'Se canceló el envío.',
                        }),
                    onFinish: () => resolve(),
                },
            );
        });
    });

    return {
        register: form.register,
        handleSubmit,
        setValue: form.setValue,
        watch: form.watch,
        errors: form.formState.errors,
        isSubmitting: form.formState.isSubmitting,
        isSubmitSuccessful: form.formState.isSubmitSuccessful,
    };
};

export default useContactoForm;
