import { zodResolver } from '@hookform/resolvers/zod';
import { useForm, useWatch } from 'react-hook-form';
import type { HomeBusquedaFormValues } from '../schemas/homeBusquedaSchema';
import { homeBusquedaSchema } from '../schemas/homeBusquedaSchema';
import { navegarABusquedaHabitaciones } from '../services/homeService';

export const useHomeBusquedaForm = (
    valoresIniciales?: HomeBusquedaFormValues,
) => {
    const form = useForm<HomeBusquedaFormValues>({
        resolver: zodResolver(homeBusquedaSchema),
        defaultValues: {
            categoria: 'todas',
            check_in: '',
            check_out: '',
            adultos: '2',
            ninos: '0',
            ...valoresIniciales,
        },
    });

    const llegada = useWatch({ control: form.control, name: 'check_in' });

    const handleSubmit = form.handleSubmit((data) =>
        navegarABusquedaHabitaciones(data),
    );

    return {
        form,
        llegada,
        handleSubmit,
        isSubmitting: form.formState.isSubmitting,
    };
};

export default useHomeBusquedaForm;
