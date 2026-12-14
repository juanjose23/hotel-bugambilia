import { useQuery } from '@tanstack/react-query';
import { useState } from 'react';

export function useDisponibilidadCalendario(
    fecha: string,
    filtros: Record<string, string | number | undefined>,
    activo = true,
) {
    const hoy = new Date();
    const mesActual =
        hoy.getFullYear() + '-' + String(hoy.getMonth() + 1).padStart(2, '0');
    const [mesVisible, setMesVisible] = useState(
        fecha.slice(0, 7) || mesActual,
    );
    const mes = mesVisible < mesActual ? mesActual : mesVisible;
    const params = new URLSearchParams({ mes });

    for (const [nombre, valor] of Object.entries(filtros)) {
        if (valor !== undefined && valor !== '') {
            params.set(nombre, String(valor));
        }
    }

    const consulta = params.toString();

    const { data, isPending, isError } = useQuery({
        queryKey: ['calendario-recursos', consulta],
        enabled: activo,
        staleTime: 15_000,
        queryFn: async ({ signal }): Promise<string[]> => {
            const respuesta = await fetch(
                '/reservas/calendario-recursos?' + consulta,
                {
                    headers: { Accept: 'application/json' },
                    signal,
                },
            );

            if (!respuesta.ok) {
                throw new Error('No se pudo consultar la disponibilidad.');
            }

            const resultado: { dias_agotados: string[] } =
                await respuesta.json();

            return resultado.dias_agotados;
        },
    });

    return {
        diasAgotados: data ?? [],
        cargando: activo && isPending && !isError,
        errorDisponibilidad: isError
            ? 'No se pudo consultar la disponibilidad. Cambia de mes o vuelve a abrir el calendario.'
            : null,
        onConsultarMes: setMesVisible,
    };
}
