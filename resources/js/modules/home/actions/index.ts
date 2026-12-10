import { router } from '@inertiajs/react';
import type { HomeBusquedaFormValues } from '../schemas/homeBusquedaSchema';

export function ejecutarBusquedaHomeAction(
    data: HomeBusquedaFormValues,
): Promise<void> {
    const queryParams: Record<string, string> = {
        huespedes: data.personas,
    };

    if (
        data.categoria &&
        data.categoria.trim() !== '' &&
        data.categoria !== 'todas'
    ) {
        queryParams.categoria = data.categoria;
    }

    if (data.check_in && data.check_in.trim() !== '') {
        queryParams.check_in = data.check_in;
    }

    if (data.check_out && data.check_out.trim() !== '') {
        queryParams.check_out = data.check_out;
    }

    return new Promise<void>((resolve) => {
        router.get('/habitaciones', queryParams, {
            preserveState: true,
            onCancel: resolve,
            onFinish: () => resolve(),
        });
    });
}
