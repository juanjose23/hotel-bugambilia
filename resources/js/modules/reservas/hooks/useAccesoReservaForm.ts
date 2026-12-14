import { zodResolver } from '@hookform/resolvers/zod';
import { router } from '@inertiajs/react';
import { useForm } from 'react-hook-form';
import { z } from 'zod';
import { leerSeleccionReserva } from '@/modules/shared/utils/seleccionReserva';

const esquema = z
    .object({
        adultos: z.number().int().min(1, 'Indica al menos un adulto.').max(30),
        ninos: z.number().int().min(0).max(20),
        checkIn: z.string(),
        checkOut: z.string(),
        hora: z.string(),
    })
    .refine(
        (data) =>
            !data.checkOut || (data.checkIn && data.checkOut > data.checkIn),
        {
            message: 'La salida debe ser posterior a la llegada.',
            path: ['checkOut'],
        },
    );

export function useAccesoReservaForm(urlLogin: string, urlSolicitud: string) {
    const base = 'https://local.invalid';
    const login = new URL(urlLogin, base);
    const reserva = new URL(login.searchParams.get('reserva') ?? '/', base);
    const grupo = leerSeleccionReserva(reserva.href);
    const form = useForm<z.infer<typeof esquema>>({
        resolver: zodResolver(esquema),
        defaultValues: {
            ...grupo,
            checkIn: grupo.checkIn ?? '',
            checkOut: grupo.checkOut ?? '',
            hora: grupo.hora ?? '',
        },
    });

    const continuar = (destino: 'login' | 'solicitud') =>
        form.handleSubmit((seleccion) => {
            if (destino === 'login') {
                for (const [campo, valor] of Object.entries({
                    adultos: seleccion.adultos,
                    ninos: seleccion.ninos,
                    check_in: seleccion.checkIn,
                    check_out: seleccion.checkOut,
                    hora: seleccion.hora,
                })) {
                    if (valor === '') {
                        reserva.searchParams.delete(campo);
                    } else {
                        reserva.searchParams.set(campo, String(valor));
                    }
                }

                login.searchParams.set(
                    'reserva',
                    reserva.pathname + reserva.search,
                );
                router.visit(login.pathname + login.search);

                return;
            }

            const solicitud = new URL(urlSolicitud, base);
            const detalle = (solicitud.searchParams.get('mensaje') ?? '')
                .split('\n')
                .filter(
                    (linea) =>
                        !/^(Llegada|Salida|Hora|Adultos|Niños):/.test(linea),
                );
            detalle.push(
                'Adultos: ' + seleccion.adultos,
                'Niños: ' + seleccion.ninos,
            );

            if (seleccion.checkIn) {
                detalle.push('Llegada: ' + seleccion.checkIn);
            }

            if (seleccion.checkOut) {
                detalle.push('Salida: ' + seleccion.checkOut);
            }

            if (seleccion.hora) {
                detalle.push('Hora: ' + seleccion.hora);
            }

            solicitud.searchParams.set('mensaje', detalle.join('\n'));
            router.visit(
                solicitud.pathname + solicitud.search + solicitud.hash,
            );
        });

    return { form, continuar };
}
