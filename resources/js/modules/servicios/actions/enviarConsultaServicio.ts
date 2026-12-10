import { router } from '@inertiajs/react';
import { mapearDatosConsulta } from '../mappers/consultaServicio';
import type { ServicioConsultaFormData } from '../schemas/servicioConsultaSchema';

export function enviarConsultaServicio(
    servicioId: number,
    datos: ServicioConsultaFormData,
    eventos: Pick<
        NonNullable<Parameters<typeof router.post>[2]>,
        'onError' | 'onCancel'
    >,
) {
    return new Promise<void>((resolve) => {
        router.post(
            `/servicios/${servicioId}/cotizaciones`,
            mapearDatosConsulta(datos),
            {
                ...eventos,
                preserveScroll: true,
                onFinish: () => resolve(),
            },
        );
    });
}
