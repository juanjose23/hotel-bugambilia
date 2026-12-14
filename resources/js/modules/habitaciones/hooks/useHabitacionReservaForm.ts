import { zodResolver } from '@hookform/resolvers/zod';
import { usePage } from '@inertiajs/react';
import { useForm, useWatch } from 'react-hook-form';
import {
    calcularNoches,
    verificarConflictoFechas,
} from '@/modules/reservas/utils/reservaCalculos';
import { extraerParametrosUrl } from '@/modules/shared/mappers';
import { abrirConsultaHabitacionWhatsAppAction } from '../actions';
import { mapearMensajeWhatsAppHabitacion } from '../mappers';
import type { HabitacionReservaFormValues } from '../schemas/habitacionReservaSchema';
import { habitacionReservaSchema } from '../schemas/habitacionReservaSchema';
import type { HabitacionDetalleData } from '../types';

interface UseHabitacionReservaFormProps {
    room: HabitacionDetalleData;
    telefonoWhatsApp?: string;
    diasAgotados?: string[];
}

export const useHabitacionReservaForm = ({
    room,
    telefonoWhatsApp = '50587136805',
    diasAgotados = [],
}: UseHabitacionReservaFormProps) => {
    const { url } = usePage();
    const urlParams = extraerParametrosUrl(url);

    const initialCheckIn = urlParams.get('check_in') || '';
    const initialCheckOut = urlParams.get('check_out') || '';
    const initialHuespedes =
        urlParams.get('huespedes') || String(room.capacidad || 2);

    const form = useForm<HabitacionReservaFormValues>({
        resolver: zodResolver(habitacionReservaSchema),
        defaultValues: {
            check_in: initialCheckIn,
            check_out: initialCheckOut,
            huespedes: initialHuespedes,
            notas: '',
        },
    });

    const {
        register,
        handleSubmit,
        setValue,
        control,
        formState: { errors, isSubmitting },
    } = form;

    const checkIn = useWatch({ control, name: 'check_in' });
    const checkOut = useWatch({ control, name: 'check_out' });
    const huespedes = useWatch({ control, name: 'huespedes' });

    const totalNochesCalculadas = calcularNoches(checkIn, checkOut);
    const noches = totalNochesCalculadas > 0 ? totalNochesCalculadas : 1;
    const precioNoche = Number(room.precio ?? room.precio_desde ?? 0);
    const totalEstimado = precioNoche * noches;

    const tieneConflictoDisponibilidad = verificarConflictoFechas(
        checkIn,
        checkOut,
        diasAgotados,
    );

    const onSubmit = (data: HabitacionReservaFormValues) => {
        const enlace = mapearMensajeWhatsAppHabitacion(
            room,
            data,
            noches,
            totalEstimado,
            telefonoWhatsApp,
        );
        abrirConsultaHabitacionWhatsAppAction(enlace);
    };

    return {
        form,
        register,
        handleSubmit: handleSubmit(onSubmit),
        setValue,
        errors,
        isSubmitting,
        noches,
        precioNoche,
        totalEstimado,
        checkIn,
        checkOut,
        huespedes,
        tieneConflictoDisponibilidad,
    };
};

export default useHabitacionReservaForm;
