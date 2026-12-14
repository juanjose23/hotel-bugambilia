import { usePoll } from '@inertiajs/react';
import { Controller } from 'react-hook-form';
import { Button } from '@/modules/shared/components/ui/button';
import { Input } from '@/modules/shared/components/ui/input';
import {
    Select,
    SelectTrigger,
    SelectContent,
    SelectItem,
    SelectValue,
} from '@/modules/shared/components/ui/select';
import { Textarea } from '@/modules/shared/components/ui/textarea';
import { useCambioReservaForm } from '../../hooks/useCambioReservaForm';
import { useSolicitudPortalForm } from '../../hooks/useSolicitudPortalForm';
import type {
    PortalReservaDetalleCompleto,
    SolicitudPortalItem,
} from '../../types';
export function SolicitudesPortalCard({
    reserva,
}: {
    reserva: PortalReservaDetalleCompleto;
}) {
    usePoll(15000, { only: ['reserva'] });
    const { form, submit } = useCambioReservaForm(reserva);
    const {
        register,
        formState: { errors, isSubmitting },
    } = form;

    return (
        <section className="space-y-5 rounded-3xl border bg-card p-6">
            <h3 className="text-lg font-bold">Solicitudes y cambios</h3>
            {reserva.devolucion_cancelacion && (
                <div className="rounded-xl border p-4 text-sm">
                    <p>
                        Devolución por cancelación: {reserva.moneda.codigo}{' '}
                        {reserva.devolucion_cancelacion.importe.toFixed(2)}
                    </p>
                    <p>
                        Penalización: {reserva.moneda.codigo}{' '}
                        {reserva.devolucion_cancelacion.penalizacion.toFixed(2)}
                    </p>
                    <p>{reserva.devolucion_cancelacion.estado}</p>
                </div>
            )}
            {(reserva.solicitudes ?? []).map((s) => (
                <Solicitud
                    key={s.id}
                    solicitud={s}
                    moneda={reserva.moneda.codigo}
                />
            ))}
            {reserva.puede_cancelar &&
                reserva.tipo_reserva === 'habitacion' && (
                    <details>
                        <summary className="cursor-pointer font-semibold">
                            Solicitar cambio de reserva
                        </summary>
                        <p className="my-3 text-sm text-muted-foreground">
                            El hotel validará disponibilidad y tarifa. El cambio
                            se aplicará cuando aceptes la propuesta.
                        </p>
                        <form
                            onSubmit={submit}
                            className="grid gap-3 sm:grid-cols-2"
                        >
                            <label className="space-y-1 text-sm">
                                Entrada
                                <Input
                                    type="date"
                                    {...register('fecha_check_in')}
                                />
                            </label>
                            <label className="space-y-1 text-sm">
                                Salida
                                <Input
                                    type="date"
                                    {...register('fecha_check_out')}
                                />
                            </label>
                            <label className="space-y-1 text-sm">
                                Habitación solicitada
                                <Controller
                                    control={form.control}
                                    name="habitacion_id"
                                    render={({ field }) => (
                                        <Select
                                            value={String(field.value)}
                                            onValueChange={(value) =>
                                                field.onChange(Number(value))
                                            }
                                        >
                                            <SelectTrigger>
                                                <SelectValue placeholder="Selecciona habitación" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                {(
                                                    reserva.habitaciones_opciones ??
                                                    []
                                                ).map((h) => (
                                                    <SelectItem
                                                        key={h.id}
                                                        value={String(h.id)}
                                                    >
                                                        {h.nombre}
                                                    </SelectItem>
                                                ))}
                                            </SelectContent>
                                        </Select>
                                    )}
                                />
                            </label>
                            <label className="space-y-1 text-sm">
                                Adultos
                                <Input
                                    type="number"
                                    min={1}
                                    max={30}
                                    {...register('adultos', {
                                        valueAsNumber: true,
                                    })}
                                />
                            </label>
                            <label className="space-y-1 text-sm">
                                Niños
                                <Input
                                    type="number"
                                    min={0}
                                    max={30}
                                    {...register('ninos', {
                                        valueAsNumber: true,
                                    })}
                                />
                            </label>
                            <label className="space-y-1 text-sm">
                                Preferencias
                                <Textarea
                                    {...register('notas')}
                                    maxLength={500}
                                />
                            </label>
                            {Object.entries(errors).map(([key, error]) => (
                                <p
                                    key={key}
                                    role="alert"
                                    className="text-sm text-destructive"
                                >
                                    {error.message}
                                </p>
                            ))}
                            <Button type="submit" disabled={isSubmitting}>
                                Enviar solicitud
                            </Button>
                        </form>
                    </details>
                )}
        </section>
    );
}
function Solicitud({
    solicitud: s,
    moneda,
}: {
    solicitud: SolicitudPortalItem;
    moneda: string;
}) {
    const { form, enviar } = useSolicitudPortalForm(s.id);

    return (
        <article className="space-y-2 rounded-xl border p-4 text-sm">
            <p className="font-semibold">
                #{s.id} · {s.datos.nombre ?? 'Cambio de reserva'} ·{' '}
                {s.estado.replaceAll('_', ' ')}
            </p>
            {s.datos.total !== undefined && (
                <p>
                    Subtotal del servicio antes de cargos de la cuenta: {moneda}{' '}
                    {s.datos.total.toFixed(2)}
                </p>
            )}
            {s.datos.solicitado && (
                <p>
                    Habitación {s.datos.habitacion_nombre} · Entrada{' '}
                    {s.datos.solicitado.fecha_check_in} · Salida{' '}
                    {s.datos.solicitado.fecha_check_out} · Adultos{' '}
                    {s.datos.solicitado.adultos} · Niños{' '}
                    {s.datos.solicitado.ninos}
                </p>
            )}
            {s.programada_para && (
                <p>
                    Atención:{' '}
                    {new Date(s.programada_para).toLocaleString('es-NI', {
                        timeZone: 'America/Managua',
                    })}
                </p>
            )}
            {s.respuesta && <p>{s.respuesta}</p>}
            {s.datos.propuesta && (
                <p>
                    Total propuesto: {moneda}{' '}
                    {s.datos.propuesta.total.toFixed(2)} · Diferencia: {moneda}{' '}
                    {(
                        s.datos.propuesta.total - (s.datos.total_anterior ?? 0)
                    ).toFixed(2)}{' '}
                    · Vigente hasta{' '}
                    {s.datos.vence
                        ? new Date(s.datos.vence).toLocaleString('es-NI', {
                              timeZone: 'America/Managua',
                          })
                        : ''}
                </p>
            )}
            <ol className="text-xs text-muted-foreground">
                {s.historial.map((h, i) => (
                    <li key={`${h.fecha}-${i}`}>
                        {h.estado.replaceAll('_', ' ')} ·{' '}
                        {new Date(h.fecha).toLocaleString('es-NI', {
                            timeZone: 'America/Managua',
                        })}
                    </li>
                ))}
            </ol>
            {s.estado === 'propuesta' && (
                <Button
                    disabled={form.formState.isSubmitting}
                    onClick={() => enviar('completada')}
                >
                    Aceptar propuesta y aplicar cambio
                </Button>
            )}
            {['pendiente', 'propuesta'].includes(s.estado) && (
                <Button
                    variant="outline"
                    disabled={form.formState.isSubmitting}
                    onClick={() => enviar('cancelada')}
                >
                    Cancelar solicitud
                </Button>
            )}
            {form.formState.errors.root && (
                <p role="alert" className="text-destructive">
                    {form.formState.errors.root.message}
                </p>
            )}
        </article>
    );
}
