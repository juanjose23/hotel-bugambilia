export function extraerParametrosUrl(inertiaUrl: string): URLSearchParams {
    const queryIndex = inertiaUrl.indexOf('?');

    if (queryIndex === -1) {
        return new URLSearchParams();
    }

    return new URLSearchParams(inertiaUrl.slice(queryIndex + 1));
}

export function formatearMoneda(
    monto: number | string | null | undefined,
    simbolo = 'C$',
): string {
    const valor = Number(monto ?? 0);
    const seguro = Number.isFinite(valor) ? valor : 0;

    return `${simbolo} ${seguro.toLocaleString('es-NI', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    })}`;
}

export function construirEnlaceWhatsApp(
    telefono: string | null | undefined,
    mensaje: string,
): string | null {
    const limpio = (telefono ?? '').replace(/\D/g, '');

    if (!limpio) {
        return null;
    }

    return `https://wa.me/${limpio}?text=${encodeURIComponent(mensaje)}`;
}
