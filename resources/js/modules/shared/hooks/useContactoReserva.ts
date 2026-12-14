import { usePropiedadesPagina } from './usePropiedadesPagina';

export function useContactoReserva() {
    const { auth } = usePropiedadesPagina();
    const usuario = auth?.user;
    if (!usuario) return null;

    return {
        nombre: usuario.persona?.nombre_completo || usuario.name,
        correo: usuario.email,
        telefono: usuario.persona?.telefono?.trim() ?? '',
    };
}
