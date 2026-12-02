import { zodResolver } from '@hookform/resolvers/zod';
import { router } from '@inertiajs/react';
import { useForm } from 'react-hook-form';
import { z } from 'zod';
const schema = z.object({ estado: z.enum(['cancelada', 'completada']) });
export function useSolicitudPortalForm(id: number) {
    const form = useForm<z.infer<typeof schema>>({
        resolver: zodResolver(schema),
        defaultValues: { estado: 'cancelada' },
    });
    const enviar = (estado: 'cancelada' | 'completada') => {
        form.setValue('estado', estado);
        void form.handleSubmit(
            (data) =>
                new Promise<void>((resolve) =>
                    router.post(`/portal/solicitudes/${id}`, data, {
                        preserveScroll: true,
                        onError: (errors) =>
                            form.setError('root', {
                                message: Object.values(errors).join(' '),
                            }),
                        onFinish: () => resolve(),
                    }),
                ),
        )();
    };

    return { form, enviar };
}
