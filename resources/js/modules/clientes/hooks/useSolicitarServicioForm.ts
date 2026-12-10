import { zodResolver } from '@hookform/resolvers/zod';
import { router } from '@inertiajs/react';
import { useForm } from 'react-hook-form';
import { solicitarServicioSchema } from '../schemas/solicitarServicioSchema';
import type { SolicitarServicioFormData } from '../schemas/solicitarServicioSchema';

interface UseSolicitarServicioFormProps {
    reservaId: number;
    servicioIdInicial?: number;
    onSuccessCallback?: () => void;
}

export const useSolicitarServicioForm = ({
    reservaId,
    servicioIdInicial = 0,
    onSuccessCallback,
}: UseSolicitarServicioFormProps) => {
    const form = useForm<SolicitarServicioFormData>({
        resolver: zodResolver(solicitarServicioSchema),
        defaultValues: {
            servicio_id: servicioIdInicial,
            cantidad: 1,
            notas: '',
            clave: '',
        },
    });

    const onSubmit = (data: SolicitarServicioFormData) =>
        new Promise<void>((resolve) => {
            form.clearErrors('root');
            const clave = form.getValues('clave') || crypto.randomUUID();
            form.setValue('clave', clave);
            router.post(
                `/portal/reservas/${reservaId}/servicios`,
                { ...data, clave },
                {
                    preserveScroll: true,
                    onSuccess: () => {
                        form.reset();
                        onSuccessCallback?.();
                    },
                    onError: (errors) =>
                        form.setError('root', {
                            message: Object.values(errors).join(' '),
                        }),
                    onCancel: () =>
                        form.setError('root', {
                            message:
                                'El envío se interrumpió. Puedes reintentar la misma solicitud.',
                        }),
                    onFinish: () => resolve(),
                },
            );
        });

    return {
        form,
        register: form.register,
        setValue: form.setValue,
        watch: form.watch,
        handleSubmit: form.handleSubmit(onSubmit),
        isSubmitting: form.formState.isSubmitting,
        errors: form.formState.errors,
    };
};
