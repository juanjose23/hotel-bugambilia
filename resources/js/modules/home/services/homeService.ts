import { router } from '@inertiajs/react';
import type { HomeBusquedaFormValues } from '../schemas/homeBusquedaSchema';

export function navegarABusquedaHabitaciones(
    data: HomeBusquedaFormValues,
): Promise<void> {
    const parametros: Record<string, string> = {
        adultos: data.adultos,
        ninos: data.ninos,
    };

    if (data.categoria && data.categoria !== 'todas') {
        parametros['categoria'] = data.categoria;
    }

    if (data.check_in) {
        parametros['check_in'] = data.check_in;
    }

    if (data.check_out) {
        parametros['check_out'] = data.check_out;
    }

    for (const campo of [
        'precio_min',
        'precio_max',
        'amenidad',
        'orden',
    ] as const) {
        const valor = data[campo];

        if (valor && valor !== 'todas' && valor !== 'recomendado') {
            parametros[campo] = valor;
        }
    }

    return new Promise<void>((resolve) => {
        router.get('/habitaciones', parametros, {
            preserveState: true,
            onCancel: resolve,
            onFinish: () => resolve(),
        });
    });
}
