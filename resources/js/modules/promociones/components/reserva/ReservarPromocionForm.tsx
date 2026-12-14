import { useWatch } from 'react-hook-form';
import { SelectorBeneficioAnticipo } from '@/modules/reservas/components/forms/SelectorBeneficioAnticipo';
import { BookingSummary } from '@/modules/shared/components/booking/BookingSummary';
import { Button } from '@/modules/shared/components/ui/button';
import { useReservarPromocionForm } from '../../hooks/useReservarPromocionForm';
import type { ReservarPromocionPageProps } from '../../interfaces';
import { obtenerImagenPromocion } from '../../utils';
import { AgendaPromocionSection } from './AgendaPromocionSection';
import { ReservaConfirmacionSection } from './ReservaConfirmacionSection';
import { ReservaContactoSection } from './ReservaContactoSection';
import { ReservaFechasSection } from './ReservaFechasSection';

export function ReservarPromocionForm({
    promocion,
    opciones,
    componentesAgenda = [],
    tarjeta_disponible,
    porcentaje_anticipo,
    puede_coordinar_pago_hotel,
    politicas_pago,
}: ReservarPromocionPageProps) {
    const {
        form,
        opcion,
        onSubmit,
        fechaMinima,
        handleCambioModalidad,
        clientePuedeSinPago,
        tipoPago,
        anticipo,
    } = useReservarPromocionForm(
        promocion,
        opciones,
        puede_coordinar_pago_hotel,
        componentesAgenda,
    );
    const { errors, isSubmitting } = form.formState;

    const totalNeto = Number(promocion.precio_final ?? 0);
    const moneda = promocion.moneda ?? 'C$';
    const [entrada, salida, adultos, ninos] = useWatch({
        control: form.control,
        name: ['fecha_check_in', 'fecha_check_out', 'adultos', 'ninos'],
    });
    const fechaLocal = (valor?: string) =>
        valor ? valor.split('-').reverse().join('/') : 'Por elegir';
    const montoHoy =
        tipoPago === 'sin_pago'
            ? 0
            : tipoPago === 'pago_total'
              ? totalNeto
              : Math.round(
                    totalNeto * (anticipo.porcentaje ?? porcentaje_anticipo),
                ) / 100;

    if (opciones.length === 0) {
        return (
            <div role="alert" className="rounded-2xl bg-muted/55 p-5">
                <h3 className="font-semibold text-foreground">
                    Reserva en línea no disponible
                </h3>
                <p className="mt-2 text-sm leading-relaxed text-muted-foreground">
                    Esta oferta todavía no tiene recursos habilitados para
                    reservar en línea. Recepción puede confirmarte las opciones.
                </p>
            </div>
        );
    }

    return (
        <div className="booking-grid">
            <form
                onSubmit={onSubmit}
                noValidate
                id="formulario-reserva"
                className="booking-panel space-y-6"
            >
                <ReservaFechasSection
                    form={form}
                    opciones={opciones}
                    opcionSeleccionada={opcion}
                    promocionPersonasIncluidas={
                        promocion.personas_incluidas ?? null
                    }
                    fechaMinima={fechaMinima}
                    fechaMaxima={promocion.fecha_fin ?? undefined}
                    codigoPromocion={promocion.codigo}
                    errors={errors}
                />

                {opcion?.necesita_salida && componentesAgenda.length > 0 && (
                    <AgendaPromocionSection
                        codigo={promocion.codigo}
                        componentes={componentesAgenda}
                        form={form}
                    />
                )}

                <ReservaContactoSection form={form} errors={errors} />

                <ReservaConfirmacionSection
                    form={form}
                    tarjetaDisponible={tarjeta_disponible}
                    clientePuedeSinPago={clientePuedeSinPago}
                    porcentajeAnticipo={
                        anticipo.porcentaje ?? porcentaje_anticipo
                    }
                    selectorAnticipo={
                        tipoPago === 'abono_50' && (
                            <SelectorBeneficioAnticipo
                                anticipo={anticipo}
                                total={totalNeto}
                                moneda={moneda}
                            />
                        )
                    }
                    politicasPago={politicas_pago}
                    errors={errors}
                    isSubmitting={isSubmitting}
                    totalNeto={totalNeto}
                    moneda={moneda}
                    handleCambioModalidad={handleCambioModalidad}
                />
            </form>
            <BookingSummary
                title="Tu promoción"
                resourceName={promocion.nombre}
                resourceImage={obtenerImagenPromocion(promocion)}
                rows={[
                    {
                        label: opcion?.necesita_salida ? 'Entrada' : 'Fecha',
                        value: fechaLocal(entrada),
                    },
                    ...(opcion?.necesita_salida
                        ? [{ label: 'Salida', value: fechaLocal(salida) }]
                        : []),
                    {
                        label: 'Personas',
                        value: String(
                            (Number(adultos) || 0) + (Number(ninos) || 0),
                        ),
                    },
                ]}
                pricing={
                    totalNeto > 0
                        ? {
                              subtotal: totalNeto,
                              total: totalNeto,
                              dueToday:
                                  tipoPago === 'abono_50' && !anticipo.listo
                                      ? undefined
                                      : montoHoy,
                              currency: moneda,
                          }
                        : undefined
                }
                mobileAction={
                    <Button
                        type="submit"
                        form="formulario-reserva"
                        className="min-h-11"
                        disabled={isSubmitting}
                    >
                        {isSubmitting ? 'Confirmando…' : 'Confirmar'}
                    </Button>
                }
            />
        </div>
    );
}
