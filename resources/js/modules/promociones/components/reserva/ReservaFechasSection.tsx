import { useQuery } from '@tanstack/react-query';
import { Controller, useWatch } from 'react-hook-form';
import type { FieldErrors, UseFormReturn } from 'react-hook-form';
import { restauranteService } from '@/modules/restaurante/services/restauranteService';
import { CalendarioRangoReserva } from '@/modules/shared/components/booking/CalendarioRangoReserva';
import {
    Field,
    FieldError,
    FieldLabel,
} from '@/modules/shared/components/ui/field';
import { Input } from '@/modules/shared/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/modules/shared/components/ui/select';
import { useDisponibilidadCalendario } from '@/modules/shared/hooks/useDisponibilidadCalendario';
import type { OpcionReservaPromocion } from '../../interfaces';
import type { ReservarPromocionValues } from '../../schemas/reservarPromocionSchema';

interface ReservaFechasSectionProps {
    form: UseFormReturn<ReservarPromocionValues>;
    opciones: OpcionReservaPromocion[];
    opcionSeleccionada: OpcionReservaPromocion | undefined;
    promocionPersonasIncluidas: number | null;
    fechaMinima: string;
    fechaMaxima?: string;
    codigoPromocion: string;
    errors: FieldErrors<ReservarPromocionValues>;
}

export function ReservaFechasSection({
    form,
    opciones,
    opcionSeleccionada,
    promocionPersonasIncluidas,
    fechaMinima,
    fechaMaxima,
    codigoPromocion,
    errors,
}: ReservaFechasSectionProps) {
    const [checkIn, checkOut, adultos, ninos, hora, duracion] = useWatch({
        control: form.control,
        name: [
            'fecha_check_in',
            'fecha_check_out',
            'adultos',
            'ninos',
            'hora_reserva',
            'duracion_horas',
        ],
    });
    const requiereSalida = Boolean(opcionSeleccionada?.necesita_salida);
    const calendario = useDisponibilidadCalendario(
        checkIn || fechaMinima,
        {
            promocion: codigoPromocion,
            opcion: opcionSeleccionada?.key,
            adultos: Number(adultos) || 1,
            ninos: Number(ninos) || 0,
            hora,
            duracion_horas: duracion,
        },
        Boolean(opcionSeleccionada),
    );

    const mesaId = opcionSeleccionada?.mesa_id ?? undefined;
    const comensales = Math.min(
        30,
        (Number(adultos) || 1) + (Number(ninos) || 0),
    );
    const horarios = useQuery({
        queryKey: ['horarios-promocion', checkIn, duracion, comensales, mesaId],
        enabled: Boolean(
            opcionSeleccionada?.es_mesa && checkIn && checkIn >= fechaMinima,
        ),
        queryFn: () =>
            restauranteService.consultarMesasDisponibles({
                fecha: checkIn,
                hora: '13:00',
                duracion_horas: duracion,
                comensales,
                mesa_id: mesaId,
            }),
    });
    const horasDisponibles =
        horarios.data?.horarios_disponibles.filter((slot) => slot.disponible) ??
        [];

    return (
        <section aria-labelledby="promocion-fechas" className="space-y-4">
            <div>
                <h2
                    id="promocion-fechas"
                    className="font-serif text-2xl font-semibold text-foreground"
                >
                    Elige cómo disfrutarla
                </h2>
                <p className="mt-1 text-sm text-muted-foreground">
                    Selecciona el recurso y las fechas de tu visita.
                </p>
            </div>

            <Field>
                <FieldLabel htmlFor="promocion-recurso">
                    Recurso de la promoción
                </FieldLabel>
                <Controller
                    control={form.control}
                    name="opcion"
                    render={({ field }) => (
                        <Select
                            value={field.value}
                            onValueChange={(valor) => {
                                field.onChange(valor);
                                form.setValue('agenda', []);
                                const recurso = opciones.find(
                                    (opcion) => opcion.key === valor,
                                );
                                form.setValue(
                                    'hora_reserva',
                                    recurso?.es_mesa ? '' : '13:00',
                                );
                            }}
                        >
                            <SelectTrigger
                                id="promocion-recurso"
                                className="h-11 w-full rounded-xl"
                            >
                                <SelectValue placeholder="Selecciona una opción" />
                            </SelectTrigger>
                            <SelectContent>
                                {opciones.map((item) => (
                                    <SelectItem key={item.key} value={item.key}>
                                        {item.nombre}
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                    )}
                />
                <FieldError>{errors.opcion?.message}</FieldError>
            </Field>

            {opcionSeleccionada && (
                <div className="space-y-2">
                    <CalendarioRangoReserva
                        {...calendario}
                        checkIn={checkIn ?? ''}
                        checkOut={requiereSalida ? (checkOut ?? '') : ''}
                        fechaUnica={!requiereSalida}
                        fechaMinima={fechaMinima}
                        fechaMaxima={fechaMaxima}
                        onSelectRango={(entrada, salida) => {
                            form.setValue('agenda', []);
                            form.setValue('fecha_check_in', entrada, {
                                shouldValidate: true,
                            });
                            form.setValue('fecha_check_out', salida, {
                                shouldValidate: true,
                            });

                            if (opcionSeleccionada.es_mesa) {
                                form.setValue('hora_reserva', '');
                            }
                        }}
                    />
                    <p className="text-sm text-muted-foreground">
                        {checkIn && 'Entrada ' + checkIn}
                        {requiereSalida && checkOut && ' · Salida ' + checkOut}
                    </p>
                    <FieldError>
                        {errors.fecha_check_in?.message ??
                            errors.fecha_check_out?.message}
                    </FieldError>
                </div>
            )}

            {!requiereSalida && (
                <Field>
                    <FieldLabel htmlFor="promocion-hora">Hora</FieldLabel>
                    {opcionSeleccionada?.es_mesa ? (
                        <select
                            id="promocion-hora"
                            className="h-11 rounded-xl border bg-background px-3"
                            {...form.register('hora_reserva')}
                        >
                            <option value="">
                                {horarios.isFetching
                                    ? 'Consultando horarios…'
                                    : 'Selecciona un horario disponible'}
                            </option>
                            {horasDisponibles.map((slot) => (
                                <option key={slot.hora} value={slot.hora}>
                                    {slot.hora} · {slot.turno}
                                </option>
                            ))}
                        </select>
                    ) : (
                        <Input
                            id="promocion-hora"
                            type="time"
                            className="h-11 rounded-xl"
                            {...form.register('hora_reserva')}
                        />
                    )}
                    <FieldError>{errors.hora_reserva?.message}</FieldError>
                </Field>
            )}

            <Field>
                <FieldLabel htmlFor="promocion-personas">Adultos</FieldLabel>
                <Input
                    id="promocion-personas"
                    type="number"
                    inputMode="numeric"
                    min={1}
                    max={promocionPersonasIncluidas ?? 30}
                    className="h-11 rounded-xl"
                    {...form.register('adultos', { valueAsNumber: true })}
                />
                <FieldError>{errors.adultos?.message}</FieldError>
            </Field>
            <Field>
                <FieldLabel htmlFor="promocion-ninos">Niños</FieldLabel>
                <Input
                    id="promocion-ninos"
                    type="number"
                    min={0}
                    max={20}
                    className="h-11"
                    {...form.register('ninos', { valueAsNumber: true })}
                />
                <FieldError>{errors.ninos?.message}</FieldError>
            </Field>
        </section>
    );
}
