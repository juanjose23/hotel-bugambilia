import { useEffect, useState } from 'react';

export interface BeneficioAnticipo {
    id: number;
    nombre: string;
    porcentaje: number;
    descripcion: string | null;
    vigente_hasta: string | null;
}

interface OpcionesAnticipo {
    porcentaje_base: number;
    beneficios: BeneficioAnticipo[];
}

export function useBeneficioAnticipo(
    activo: boolean,
    contexto: {
        habitacion_id?: number;
        promocion_id?: number;
        fecha?: string;
        monto?: number;
        noches?: number;
    },
) {
    const parametros = new URLSearchParams();
    Object.entries(contexto).forEach(([nombre, valor]) => {
        if ((typeof valor === 'string' && valor) || Number.isFinite(valor)) {
            parametros.set(nombre, String(valor));
        }
    });
    const consulta = parametros.toString();

    const [respuesta, setRespuesta] = useState<{
        consulta: string;
        datos: OpcionesAnticipo;
    } | null>(null);
    const [seleccion, setSeleccion] = useState<number | null>(null);
    const [error, setError] = useState<string | null>(null);
    const [revision, setRevision] = useState(0);

    useEffect(() => {
        if (!activo) {
            return;
        }

        const controller = new AbortController();
        fetch('/reservas/beneficios-anticipo?' + consulta, {
            headers: { Accept: 'application/json' },
            signal: controller.signal,
        })
            .then(async (response) => {
                if (!response.ok) {
                    throw new Error();
                }

                const datos = (await response.json()) as OpcionesAnticipo;

                if (!controller.signal.aborted) {
                    setRespuesta({ consulta, datos });
                }
            })
            .catch(() => {
                if (!controller.signal.aborted) {
                    setError(consulta);
                }
            });

        return () => controller.abort();
    }, [activo, consulta, revision]);

    const datos = respuesta?.consulta === consulta ? respuesta.datos : null;
    const opciones = datos?.beneficios ?? [];
    const beneficio = opciones.find((item) => item.id === seleccion);

    return {
        opciones,
        beneficio,
        porcentaje: beneficio?.porcentaje ?? datos?.porcentaje_base,
        setSeleccion,
        error: !datos && error === consulta,
        cargando: activo && !datos && error !== consulta,
        listo:
            !activo || Boolean(datos && (opciones.length === 0 || beneficio)),
        actualizar: () => {
            setRespuesta(null);
            setSeleccion(null);
            setError(null);
            setRevision((valor) => valor + 1);
        },
    };
}
