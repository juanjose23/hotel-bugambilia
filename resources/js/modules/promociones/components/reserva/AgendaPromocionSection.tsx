import { useQuery } from '@tanstack/react-query';
import { useState } from 'react';
import { useWatch } from 'react-hook-form';
import type { UseFormReturn } from 'react-hook-form';
import { CalendarioRangoReserva } from '@/modules/shared/components/booking/CalendarioRangoReserva';
import { Button } from '@/modules/shared/components/ui/button';
import type { ComponenteAgendaPromocion } from '../../interfaces';
import type { ReservarPromocionValues } from '../../schemas/reservarPromocionSchema';

type Seleccion = NonNullable<ReservarPromocionValues['agenda']>[number];
type Horarios = Record<string, { hora: string; fin: string }[]>;

function CalendarioComponente({
    codigo,
    componente,
    entrada,
    salida,
    personas,
    seleccion,
    alElegir,
}: {
    codigo: string;
    componente: ComponenteAgendaPromocion;
    entrada: string;
    salida: string;
    personas: number;
    seleccion?: Seleccion;
    alElegir: (seleccion: Seleccion | null) => void;
}) {
    const [fecha, setFecha] = useState(seleccion?.fecha ?? entrada);
    const [mes, setMes] = useState(fecha.slice(0, 7));
    const parametros = new URLSearchParams({
        recurso: componente.clave,
        mes,
        entrada,
        salida,
        personas: String(personas),
    });
    const horarios = useQuery({
        queryKey: ['agenda-promocion', codigo, parametros.toString()],
        queryFn: async ({ signal }): Promise<Horarios> => {
            const respuesta = await fetch(
                '/promociones/' +
                    encodeURIComponent(codigo) +
                    '/agenda?' +
                    parametros,
                {
                    headers: { Accept: 'application/json' },
                    signal,
                },
            );

            if (!respuesta.ok) {
                throw new Error('No se pudo consultar el horario.');
            }

            return (await respuesta.json()).horarios;
        },
    });
    const diasAgotados: string[] = [];

    if (horarios.data) {
        const inicioMes = new Date(mes + '-01T00:00:00Z');
        const finMes = new Date(inicioMes);
        finMes.setUTCMonth(finMes.getUTCMonth() + 2);

        for (
            const dia = new Date(inicioMes);
            dia < finMes;
            dia.setUTCDate(dia.getUTCDate() + 1)
        ) {
            const valor = dia.toISOString().slice(0, 10);

            if (!horarios.data[valor]?.length) {
                diasAgotados.push(valor);
            }
        }
    }

    return (
        <details className="space-y-3 rounded-2xl border bg-card p-4">
            <summary className="cursor-pointer font-semibold">
                {componente.nombre}
                <span className="ml-2 text-sm font-normal text-muted-foreground">
                    {seleccion
                        ? seleccion.fecha + ' · ' + seleccion.hora
                        : 'Elige día y hora'}
                </span>
            </summary>
            <CalendarioRangoReserva
                checkIn={fecha}
                checkOut=""
                fechaUnica
                meses={1}
                fechaMinima={entrada}
                fechaMaxima={salida}
                diasAgotados={diasAgotados}
                cargando={horarios.isPending}
                errorDisponibilidad={
                    horarios.isError ? horarios.error.message : null
                }
                onConsultarMes={setMes}
                onSelectRango={(dia) => {
                    setFecha(dia);
                    alElegir(null);
                }}
            />
            <div
                className="flex flex-wrap gap-2"
                aria-label={'Horarios disponibles de ' + componente.nombre}
            >
                {(horarios.data?.[fecha] ?? []).map(({ hora, fin }) => (
                    <Button
                        key={hora}
                        type="button"
                        variant={
                            seleccion?.fecha === fecha &&
                            seleccion.hora === hora
                                ? 'default'
                                : 'outline'
                        }
                        aria-pressed={
                            seleccion?.fecha === fecha &&
                            seleccion.hora === hora
                        }
                        onClick={() =>
                            alElegir({ recurso: componente.clave, fecha, hora })
                        }
                    >
                        {hora} – {fin}
                    </Button>
                ))}
                {horarios.data && !horarios.data[fecha]?.length && (
                    <p className="text-sm text-muted-foreground">
                        Elige otro día de tu estancia para consultar sus
                        horarios.
                    </p>
                )}
            </div>
        </details>
    );
}

export function AgendaPromocionSection({
    codigo,
    componentes,
    form,
}: {
    codigo: string;
    componentes: ComponenteAgendaPromocion[];
    form: UseFormReturn<ReservarPromocionValues>;
}) {
    const [entrada, salida, adultos, ninos, agenda] = useWatch({
        control: form.control,
        name: [
            'fecha_check_in',
            'fecha_check_out',
            'adultos',
            'ninos',
            'agenda',
        ],
    });
    const personas = (Number(adultos) || 1) + (Number(ninos) || 0);

    return (
        <section aria-labelledby="agenda-promocion" className="space-y-3">
            <h2
                id="agenda-promocion"
                className="font-serif text-2xl font-semibold"
            >
                Horarios incluidos
            </h2>
            {entrada && salida && salida > entrada ? (
                componentes.map((componente) => (
                    <CalendarioComponente
                        key={[componente.clave, entrada, salida, personas].join(
                            ':',
                        )}
                        codigo={codigo}
                        componente={componente}
                        entrada={entrada}
                        salida={salida}
                        personas={personas}
                        seleccion={agenda?.find(
                            (item) => item.recurso === componente.clave,
                        )}
                        alElegir={(seleccion) => {
                            const otras = (
                                form.getValues('agenda') ?? []
                            ).filter(
                                (item) => item.recurso !== componente.clave,
                            );
                            form.setValue(
                                'agenda',
                                seleccion ? [...otras, seleccion] : otras,
                            );
                        }}
                    />
                ))
            ) : (
                <p className="text-sm text-muted-foreground">
                    Elige primero la entrada y la salida de la habitación.
                </p>
            )}
        </section>
    );
}
