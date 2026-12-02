import { zodResolver } from '@hookform/resolvers/zod';
import { router } from '@inertiajs/react';
import { useForm } from 'react-hook-form';
import {
    cambioReservaSchema

} from '../schemas/cambioReservaSchema';
import type {CambioReservaData} from '../schemas/cambioReservaSchema';
import type { PortalReservaDetalleCompleto } from '../types';
export function useCambioReservaForm(reserva: PortalReservaDetalleCompleto) {
    const form = useForm<CambioReservaData>({
        resolver: zodResolver(cambioReservaSchema),
        defaultValues: {
            fecha_check_in: reserva.fecha_check_in ?? '',
            fecha_check_out: reserva.fecha_check_out ?? '',
            habitacion_id: reserva.recurso.id ?? 0,
            adultos: reserva.adultos,
            ninos: reserva.ninos,
            notas: '',
            clave: '',
        },
    });
    const submit = form.handleSubmit(
        (data) =>
            new Promise<void>((resolve) => {
                const clave = form.getValues('clave') || crypto.randomUUID();
                form.setValue('clave', clave);
                router.post(
                    `/portal/reservas/${reserva.id}/cambios`,
                    { ...data, clave },
                    {
                        preserveScroll: true,
                        onError: (errors) =>
                            form.setError('root', {
                                message: Object.values(errors).join(' '),
                            }),
                        onFinish: () => resolve(),
                    },
                );
            }),
    );

    return { form, submit };
}
