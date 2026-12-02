import { zodResolver } from '@hookform/resolvers/zod';
import { router } from '@inertiajs/react';
import { useForm } from 'react-hook-form';
import { servicioConsultaSchema } from '../schemas/servicioConsultaSchema';
import type { ServicioConsultaFormData } from '../schemas/servicioConsultaSchema';
import type { ServicioItem } from '../types';

interface UseServicioConsultaFormOptions {
    servicio: ServicioItem;
}

export const useServicioConsultaForm = ({
    servicio,
}: UseServicioConsultaFormOptions) => {
    const form = useForm<ServicioConsultaFormData>({
        resolver: zodResolver(servicioConsultaSchema),
        defaultValues: {
            nombre: '',
            email: '',
            telefono: '',
            fecha: '',
            hora_preferida: '',
            personas: '2',
            notas: '',
        },
    });

    const manejarSubmit = form.handleSubmit(({ fecha, notas, ...data }) => {
        return new Promise<void>((resolve) => {
            router.post(
                `/servicios/${servicio.id}/cotizaciones`,
                {
                    ...data,
                    fecha_solicitada: fecha,
                    mensaje: notas,
                },
                {
                    preserveScroll: true,
                    onError: (errors) =>
                        form.setError('root', {
                            message:
                                Object.values(errors)[0] ??
                                'No se pudo registrar la solicitud.',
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
        manejarSubmit,
        reset: form.reset,
        errors: form.formState.errors,
        isSubmitting: form.formState.isSubmitting,
        isSubmitSuccessful: form.formState.isSubmitSuccessful,
    };
};
