import { zodResolver } from '@hookform/resolvers/zod';
import { usePage } from '@inertiajs/react';
import { useState } from 'react';
import { useForm } from 'react-hook-form';
import { useContactoReserva } from '@/modules/shared/hooks/useContactoReserva';
import { leerSeleccionReserva } from '@/modules/shared/utils/seleccionReserva';
import { enviarCotizacionEspacioWhatsAppAction } from '../actions';
import { mapearMensajeCotizacionEspacio } from '../mappers';
import { crearEspacioReservaSchema } from '../schemas/espacioReservaSchema';
import type { EspacioReservaFormData } from '../schemas/espacioReservaSchema';
import type { EspacioItem } from '../types';

interface UseEspacioReservaFormProps {
    space: Pick<EspacioItem, 'nombre' | 'capacidad'>;
    fechaMinima: string;
    whatsappEventos?: string | null;
}

export const useEspacioReservaForm = ({
    space,
    fechaMinima,
    whatsappEventos,
}: UseEspacioReservaFormProps) => {
    const contacto = useContactoReserva();
    const url = usePage().url;
    const grupo = leerSeleccionReserva(url);
    const [enlaceWhatsApp, setEnlaceWhatsApp] = useState<string | null>(null);
    const {
        control,
        register,
        handleSubmit,
        setValue,
        watch,
        reset,
        setError,
        formState: { errors, isSubmitting },
    } = useForm<EspacioReservaFormData>({
        resolver: zodResolver(
            crearEspacioReservaSchema(fechaMinima, space.capacidad),
        ),
        defaultValues: {
            nombre: contacto?.nombre ?? '',
            email: contacto?.correo ?? '',
            telefono: contacto?.telefono ?? '',
            tipo_evento: 'Otro',
            fecha: grupo.checkIn ?? '',
            hora_inicio: grupo.hora ?? '09:00',
            hora_fin: '18:00',
            asistentes: new URL(url, 'https://local.invalid').searchParams.has(
                'adultos',
            )
                ? String(grupo.adultos)
                : '',
            ninos: String(grupo.ninos),
            requiere_catering: false,
            notas: '',
        },
    });

    const onSubmit = (data: EspacioReservaFormData) => {
        const enlace = mapearMensajeCotizacionEspacio(
            space,
            data,
            whatsappEventos,
        );

        if (!enlace) {
            setError('root', {
                message:
                    'El número de eventos no está configurado. Comunícate con recepción.',
            });

            return;
        }

        setEnlaceWhatsApp(enlace);
        enviarCotizacionEspacioWhatsAppAction(enlace);
    };

    return {
        control,
        register,
        manejarSubmit: handleSubmit(onSubmit),
        prepararReserva: handleSubmit,
        setError,
        setValue,
        watch,
        reset: () => {
            reset();
            setEnlaceWhatsApp(null);
        },
        enlaceWhatsApp,
        errors,
        isSubmitting,
    };
};

export default useEspacioReservaForm;
