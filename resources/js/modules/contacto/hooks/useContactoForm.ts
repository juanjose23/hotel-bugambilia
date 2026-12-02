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
                    onError: (errors) =>
                        form.setError('root', {
                            message:
                                Object.values(errors)[0] ??
                                'No se pudo registrar el mensaje.',
                        }),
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
