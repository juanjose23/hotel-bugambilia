import { zodResolver } from '@hookform/resolvers/zod';
import { enviarConsultaServicio } from '../actions/enviarConsultaServicio';
import { mapearCampoErrorConsulta } from '../mappers/consultaServicio';
import { useForm } from 'react-hook-form';
import { servicioConsultaSchema } from '../schemas/servicioConsultaSchema';
import type { ServicioConsultaFormData } from '../schemas/servicioConsultaSchema';
import type { ServicioItem } from '../dtos';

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

    const manejarSubmit = form.handleSubmit((datos) =>
        enviarConsultaServicio(servicio.id, datos, {
            onError: (errors) => {
                for (const [clave, message] of Object.entries(errors)) {
                    form.setError(mapearCampoErrorConsulta(clave), { message });
                }
            },
            onCancel: () =>
                form.setError('root', { message: 'Se canceló el envío.' }),
        }),
    );

    return {
        register: form.register,
        manejarSubmit,
        reset: form.reset,
        errors: form.formState.errors,
        isSubmitting: form.formState.isSubmitting,
        isSubmitSuccessful: form.formState.isSubmitSuccessful,
    };
};
