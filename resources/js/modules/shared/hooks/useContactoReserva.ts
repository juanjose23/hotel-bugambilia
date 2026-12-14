import { usePage } from '@inertiajs/react';

export function useContactoReserva() {
    const { auth } = usePage().props;
    const usuario = auth?.user;

    if (!usuario) {
        return null;
    }

    return {
        nombre: usuario.persona?.nombre_completo || usuario.name,
        correo: usuario.email,
        telefono: usuario.persona?.telefono?.trim() ?? '',
    };
}
