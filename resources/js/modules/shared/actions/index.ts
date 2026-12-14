import { router } from '@inertiajs/react';

export const navegarConFiltros = (
    ruta: string,
    parametros: Record<string, string | number | undefined>,
): void => {
    router.get(ruta, parametros, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

export function abrirEnNuevaPestana(url: string): void {
    if (typeof window === 'undefined') {
        return;
    }

    window.open(url, '_blank', 'noopener,noreferrer');
}
