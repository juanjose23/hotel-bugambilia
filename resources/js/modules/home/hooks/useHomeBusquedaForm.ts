import { zodResolver } from '@hookform/resolvers/zod';
import { useForm, useWatch } from 'react-hook-form';
import { ejecutarBusquedaHomeAction } from '../actions';
import type { HomeBusquedaFormValues } from '../schemas/homeBusquedaSchema';
import { homeBusquedaSchema } from '../schemas/homeBusquedaSchema';

export const useHomeBusquedaForm = () => {
    const form = useForm<HomeBusquedaFormValues>({
        resolver: zodResolver(homeBusquedaSchema),
        defaultValues: {
            categoria: 'todas',
            check_in: '',
            check_out: '',
            personas: '2',
        },
    });

    const llegada = useWatch({ control: form.control, name: 'check_in' });

    const handleSubmit = form.handleSubmit((data) =>
        ejecutarBusquedaHomeAction(data),
    );

    return {
        form,
        llegada,
        handleSubmit,
        isSubmitting: form.formState.isSubmitting,
    };
};

export default useHomeBusquedaForm;
