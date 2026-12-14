import { zodResolver } from '@hookform/resolvers/zod';
import { router, usePage } from '@inertiajs/react';
import { addDays, format } from 'date-fns';
import { useForm, useWatch } from 'react-hook-form';
import { useBeneficioAnticipo } from '@/modules/reservas/hooks/useBeneficioAnticipo';
import { leerSeleccionReserva } from '@/modules/shared/utils/seleccionReserva';
import type {
    ComponenteAgendaPromocion,
    OpcionReservaPromocion,
    PromocionItem,
} from '../interfaces';
import type { ReservarPromocionValues } from '../schemas/reservarPromocionSchema';
import { reservarPromocionSchema } from '../schemas/reservarPromocionSchema';
import {
    enviarReservaPromocion,
    ErrorReservaPromocion,
} from '../services/promocionService';

export function useReservarPromocionForm(
    promocion: PromocionItem,
    opciones: OpcionReservaPromocion[],
    clientePuedeSinPago: boolean,
    componentesAgenda: ComponenteAgendaPromocion[],
) {
    const {
        props: { auth },
        url,
    } = usePage();
    const grupo = leerSeleccionReserva(
        url,
        Math.min(2, promocion.personas_incluidas ?? 2),
    );
    const inicio = addDays(
        new Date(),
        Math.max(1, Math.ceil((promocion.anticipacion_horas ?? 0) / 24)),
    );
    const fechaMinima = format(inicio, 'yyyy-MM-dd');
    const form = useForm<ReservarPromocionValues>({
        resolver: zodResolver(reservarPromocionSchema),
        defaultValues: {
            opcion: opciones[0]?.key ?? '',
            agenda: [],
            nombre_cliente: auth?.user?.name ?? '',
            telefono_cliente: auth?.user?.persona?.telefono ?? '',
            email_cliente: auth?.user?.email ?? '',
            fecha_check_in: grupo.checkIn ?? fechaMinima,
            fecha_check_out:
                grupo.checkOut ??
                format(
                    addDays(inicio, promocion.noches_incluidas ?? 1),
                    'yyyy-MM-dd',
                ),
            hora_reserva: grupo.hora ?? '13:00',
            duracion_horas: 1,
            adultos: grupo.adultos,
            ninos: grupo.ninos,
            tipo_pago_reserva: clientePuedeSinPago ? 'sin_pago' : 'abono_50',
            canal_pago_reserva: clientePuedeSinPago ? 'sin_pago' : 'stripe',
            notas: '',
        },
    });
    const seleccion = useWatch({ control: form.control, name: 'opcion' });
    const fechaLlegada = useWatch({
        control: form.control,
        name: 'fecha_check_in',
    });
    const tipoPago = useWatch({
        control: form.control,
        name: 'tipo_pago_reserva',
    });
    const opcion = opciones.find((item) => item.key === seleccion);

    const salida = useWatch({ control: form.control, name: 'fecha_check_out' });
    const noches =
        opcion?.necesita_salida && salida && fechaLlegada
            ? Math.max(
                  0,
                  Math.round(
                      (Date.parse(salida) - Date.parse(fechaLlegada)) /
                          86400000,
                  ),
              )
            : 0;
    const anticipo = useBeneficioAnticipo(tipoPago === 'abono_50', {
        promocion_id: Number(promocion.id),
        fecha: fechaLlegada,
        habitacion_id:
            opcion?.tipo === 'habitacion' ? opcion.recurso_id : undefined,
        noches,
        monto: Number(promocion.precio_final ?? 0),
    });

    const handleCambioModalidad = (val: string) => {
        if (val === 'sin_pago') {
            form.setValue('canal_pago_reserva', 'sin_pago');
            form.setValue('tipo_pago_reserva', 'sin_pago');
        } else if (val === 'abono_50') {
            form.setValue('canal_pago_reserva', 'stripe');
            form.setValue('tipo_pago_reserva', 'abono_50');
        } else {
            form.setValue('canal_pago_reserva', 'stripe');
            form.setValue('tipo_pago_reserva', 'pago_total');
        }
    };

    const onSubmit = form.handleSubmit(async (datos) => {
        form.clearErrors('root');

        if (
            promocion.personas_incluidas &&
            datos.adultos + (datos.ninos ?? 0) > promocion.personas_incluidas
        ) {
            form.setError('ninos', {
                message: 'El total de huéspedes supera el cupo de la oferta.',
            });

            return;
        }

        if (
            opcion?.necesita_salida &&
            (!datos.fecha_check_out ||
                datos.fecha_check_out <= datos.fecha_check_in)
        ) {
            form.setError('fecha_check_out', {
                message: 'La salida debe ser posterior a la llegada.',
            });

            return;
        }

        if (
            opcion?.necesita_salida &&
            (datos.agenda ?? []).length !== componentesAgenda.length
        ) {
            form.setError('root', {
                message: 'Elige un horario para cada mesa y servicio incluido.',
            });

            return;
        }

        try {
            if (!anticipo.listo) {
                throw new Error(
                    'Selecciona un beneficio de anticipo para continuar.',
                );
            }

            const resultado = await enviarReservaPromocion(promocion.codigo, {
                ...datos,
                beneficio_anticipo_id:
                    tipoPago === 'abono_50'
                        ? anticipo.beneficio?.id
                        : undefined,
                fecha_check_out: opcion?.necesita_salida
                    ? datos.fecha_check_out
                    : null,
            });
            const destino = resultado.requiere_pago_stripe
                ? resultado.url_pago
                : resultado.url_detalle;

            if (!destino) {
                throw new Error(
                    'No se recibió el enlace de seguimiento de la reserva.',
                );
            }

            router.visit(destino);
        } catch (error) {
            if (error instanceof ErrorReservaPromocion) {
                const campos = Object.keys(
                    form.getValues(),
                ) as (keyof ReservarPromocionValues)[];
                const camposInvalidos = campos.filter(
                    (campo) => error.campos[campo]?.[0],
                );

                if (camposInvalidos.length > 0) {
                    for (const campo of camposInvalidos) {
                        form.setError(campo, {
                            message: error.campos[campo][0],
                        });
                    }

                    form.setFocus(camposInvalidos[0]);

                    return;
                }
            }

            form.setError('root', {
                message:
                    error instanceof Error
                        ? error.message
                        : 'No se pudo completar la solicitud.',
            });
        }
    });

    return {
        form,
        opcion,
        onSubmit,
        fechaMinima,
        fechaSalidaMinima: fechaLlegada || fechaMinima,
        tipoPago,
        anticipo,
        handleCambioModalidad,
        clientePuedeSinPago,
    };
}

export default useReservarPromocionForm;
