import { usePage } from '@inertiajs/react';
import { useEffect } from 'react';
import { toast, Toaster } from 'sonner';

export const Toast = () => {
    const { flash } = usePage().props;

    useEffect(() => {
        if (!flash) {
            return;
        }

        const mensajeExito = flash.exito || flash.success;

        if (mensajeExito) {
            toast.success(mensajeExito);
        }

        if (flash.error) {
            toast.error(flash.error);
        }

        if (flash.warning) {
            toast.warning(flash.warning);
        }

        if (flash.info) {
            toast.info(flash.info);
        }
    }, [flash]);

    return <Toaster richColors position="top-right" />;
};

export default Toast;
