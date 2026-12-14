import { zodResolver } from '@hookform/resolvers/zod';
import { usePage } from '@inertiajs/react';
import { useState, useMemo, useCallback } from 'react';
import { useForm, useWatch } from 'react-hook-form';
import { useBeneficioAnticipo } from '@/modules/reservas/hooks/useBeneficioAnticipo';
import type { RoomItem } from '@/modules/shared/types';
import { crearReservaSchema } from '../schemas/crearReservaSchema';
import type {
    CrearReservaFormInput,
    CrearReservaFormValues,
} from '../schemas/crearReservaSchema';
import { reservasService } from '../services/reservasService';
import type {
    BeneficioClienteItem,
    ServicioAdicionalItem,
    StripePaymentData,
    ReservaCreadaResponse,
    PoliticaReserva,
} from '../types';
import {
    calcularTotalesReserva,
    verificarConflictoFechas,
} from '../utils/reservaCalculos';
import { useDiasAgotados } from './useDiasAgotados';

interface UseCrearReservaFormProps {
    room: RoomItem & {
        precio?: number | string;
        precio_desde?: number | string;
        moneda?: string;
        categoria_id?: number;
        politicas?: PoliticaReserva[];
        slug?: string;
    };
    serviciosDisponibles?: ServicioAdicionalItem[];
    beneficiosCliente?: BeneficioClienteItem[];
    diasAgotados?: string[];
    porcentajeAnticipo: number;
    initialCheckIn?: string;
    initialCheckOut?: string;
    initialAdultos?: number;
    initialNinos?: number;
    onSuccess?: (reserva: ReservaCreadaResponse) => void;
}

export const useCrearReservaForm = ({
    room,
    serviciosDisponibles = [],
    beneficiosCliente = [],
    porcentajeAnticipo,
    diasAgotados: diasAgotadosIniciales = [],
    initialCheckIn = '',
    initialCheckOut = '',
    initialAdultos = 2,
    initialNinos = 0,
    onSuccess,
}: UseCrearReservaFormProps) => {
    const { auth } = usePage().props;
    const authUser = auth?.user;

    // 1. Estados de Stepper y Pasarela de Pago
    const [pasoActual, setPasoActual] = useState<1 | 2 | 3>(1);
    const [stripeData, setStripeData] = useState<StripePaymentData | null>(
        null,
    );
    const [reservaConfirmada, setReservaConfirmada] =
        useState<ReservaCreadaResponse | null>(null);
    const [errorServidor, setErrorServidor] = useState<string | null>(null);

    // 2. Formulario React Hook Form
    const form = useForm<
        CrearReservaFormInput,
        unknown,
        CrearReservaFormValues
    >({
        resolver: zodResolver(crearReservaSchema),
        defaultValues: {
            nombre_cliente: authUser?.name || '',
            email_cliente: authUser?.email || '',
            telefono_cliente: authUser?.persona?.telefono || '',
            tipo_reserva: 'habitacion',
            habitacion_id: room.id,
            fecha_check_in: initialCheckIn,
            fecha_check_out: initialCheckOut,
            adultos: initialAdultos,
            ninos: initialNinos,
            canal_pago_reserva: 'stripe',
            tipo_pago_reserva: 'pago_completo',
            notas: '',
            acompanantes: [],
            servicios_adicionales: [],
            beneficio_id: beneficiosCliente[0]?.id || null,
            requiere_factura: false,
            razon_social: '',
            ruc: '',
            direccion_fiscal: '',
        },
    });

    const {
        register,
        handleSubmit,
        setValue,
        watch,
        control,
        trigger,
        formState: { errors, isSubmitting },
    } = form;

    // 3. Suscripción a campos reactivos
    const checkIn = useWatch({ control, name: 'fecha_check_in' });
    const checkOut = useWatch({ control, name: 'fecha_check_out' });
    const adultos = useWatch({ control, name: 'adultos' });
    const ninos = useWatch({ control, name: 'ninos' });
    const canalPago = useWatch({ control, name: 'canal_pago_reserva' });
    const tipoPago = useWatch({ control, name: 'tipo_pago_reserva' });
    const beneficioId = useWatch({ control, name: 'beneficio_id' });
    const rawServicios = useWatch({ control, name: 'servicios_adicionales' });
    const serviciosSeleccionados = useMemo(
        () => rawServicios ?? [],
        [rawServicios],
    );

    // 4. Lógica de Dominio Aislada
    const {
        diasAgotados,
        cargando: cargandoDiasAgotados,
        recargar: recargarDiasAgotados,
    } = useDiasAgotados({
        slug: room.slug,
        diasIniciales: diasAgotadosIniciales,
        adultos,
        ninos,
    });

    const tieneConflictoFechas = useMemo(
        () => verificarConflictoFechas(checkIn, checkOut, diasAgotados),
        [checkIn, checkOut, diasAgotados],
    );

    const {
        noches,
        precioNoche,
        subtotalHabitacion,
        subtotalServicios,
        beneficioAplicado,
        montoDescuento,
        totalNeto,
        montoACobrarAhora: montoSinSeleccion,
    } = useMemo(
        () =>
            calcularTotalesReserva({
                checkIn,
                checkOut,
                room,
                serviciosSeleccionados,
                serviciosDisponibles,
                beneficiosCliente,
                beneficioId,
                canalPago,
                tipoPago,
                porcentajeAnticipoPolitica: porcentajeAnticipo,
            }),
        [
            checkIn,
            checkOut,
            room,
            serviciosSeleccionados,
            serviciosDisponibles,
            beneficiosCliente,
            beneficioId,
            canalPago,
            tipoPago,
            porcentajeAnticipo,
        ],
    );

    const anticipo = useBeneficioAnticipo(tipoPago === 'abono_50', {
        habitacion_id: Number(room.id),
        fecha: checkIn,
        noches,
        monto: totalNeto,
    });
    const porcentajeAnticipoPolitica =
        anticipo.porcentaje ?? porcentajeAnticipo;
    const montoACobrarAhora =
        tipoPago === 'abono_50'
            ? Number(
                  ((totalNeto * porcentajeAnticipoPolitica) / 100).toFixed(2),
              )
            : montoSinSeleccion;

    // 5. Mutaciones de Servicios Adicionales
    const toggleServicio = useCallback(
        (servicioId: number) => {
            const existe = serviciosSeleccionados.find(
                (s) => s.servicio_id === servicioId,
            );
            const updated = existe
                ? serviciosSeleccionados.filter(
                      (s) => s.servicio_id !== servicioId,
                  )
                : [
                      ...serviciosSeleccionados,
                      { servicio_id: servicioId, cantidad: 1 },
                  ];

            setValue('servicios_adicionales', updated);
        },
        [serviciosSeleccionados, setValue],
    );

    const cambiarCantidadServicio = useCallback(
        (servicioId: number, cantidad: number) => {
            if (cantidad < 1) {
                return;
            }

            const updated = serviciosSeleccionados.map((s) =>
                s.servicio_id === servicioId ? { ...s, cantidad } : s,
            );
            setValue('servicios_adicionales', updated);
        },
        [serviciosSeleccionados, setValue],
    );

    // 6. Transición de Pasos con Validación
    const irAlPaso = async (nuevoPaso: 1 | 2 | 3) => {
        setErrorServidor(null);

        if (nuevoPaso > pasoActual) {
            if (pasoActual === 1) {
                const valido = await trigger([
                    'fecha_check_in',
                    'fecha_check_out',
                    'adultos',
                    'ninos',
                ]);

                if (!valido) {
                    return;
                }

                if (room.capacidad && adultos + (ninos || 0) > room.capacidad) {
                    setErrorServidor(
                        'El grupo supera la capacidad de esta habitación.',
                    );

                    return;
                }

                if (tieneConflictoFechas) {
                    setErrorServidor(
                        'No hay habitaciones disponibles en esta categoría para las fechas seleccionadas.',
                    );

                    return;
                }
            }

            if (pasoActual === 2) {
                const valido = await trigger([
                    'nombre_cliente',
                    'email_cliente',
                    'telefono_cliente',
                ]);

                if (!valido) {
                    return;
                }
            }
        }

        setPasoActual(nuevoPaso);
    };

    // 7. Handlers de Envío y Pasarela Stripe
    const onSubmit = async (data: CrearReservaFormValues) => {
        setErrorServidor(null);

        if (tieneConflictoFechas) {
            setErrorServidor(
                'No hay habitaciones disponibles en esta categoría para las fechas seleccionadas.',
            );

            return;
        }

        try {
            if (!anticipo.listo) {
                throw new Error(
                    'Selecciona un beneficio de anticipo para continuar.',
                );
            }

            const result = await reservasService.crearReserva({
                ...data,
                beneficio_anticipo_id:
                    tipoPago === 'abono_50'
                        ? anticipo.beneficio?.id
                        : undefined,
            });

            if (result.requiere_pago_stripe && result.stripe_pago) {
                setStripeData(result.stripe_pago);

                return;
            }

            if (result.reserva) {
                setReservaConfirmada(result.reserva);
                onSuccess?.(result.reserva);
            }
        } catch (err: unknown) {
            setErrorServidor(
                err instanceof Error
                    ? err.message
                    : 'No se pudo completar la reserva.',
            );
        }
    };

    const handleStripeSuccess = async (paymentIntentId: string) => {
        try {
            const result = await reservasService.finalizarReservaPago({
                payment_intent_id: paymentIntentId,
            });

            setStripeData(null);
            setReservaConfirmada(result.reserva);
            onSuccess?.(result.reserva);
        } catch (err: unknown) {
            setErrorServidor(
                err instanceof Error
                    ? err.message
                    : 'Error al registrar la confirmación del pago.',
            );

            throw err;
        }
    };

    const cancelarStripe = () => {
        setStripeData(null);
    };

    return {
        form,
        register,
        anticipo,
        handleSubmit: handleSubmit(onSubmit),
        setValue,
        watch,
        errors,
        isSubmitting,
        pasoActual,
        irAlPaso,
        checkIn,
        checkOut,
        adultos,
        ninos,
        canalPago,
        tipoPago,
        noches,
        precioNoche,
        subtotalHabitacion,
        subtotalServicios,
        montoDescuento,
        totalNeto,
        montoACobrarAhora,
        beneficioAplicado,
        serviciosSeleccionados,
        toggleServicio,
        cambiarCantidadServicio,
        stripeData,
        reservaConfirmada,
        porcentajeAnticipoPolitica,
        cancelarStripe,
        errorServidor,
        handleStripeSuccess,
        authUser,
        tieneConflictoFechas,
        diasAgotados,
        cargandoDiasAgotados,
        recargarDiasAgotados,
    };
};

export default useCrearReservaForm;
