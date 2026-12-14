export function leerSeleccionReserva(
    url: string,
    adultosPredeterminados = 2,
    maxAdultos = 30,
) {
    const parametros = new URL(url, 'https://local.invalid').searchParams;
    const adultos = Number(
        parametros.get('adultos') ??
            parametros.get('huespedes') ??
            adultosPredeterminados,
    );
    const ninos = Number(parametros.get('ninos') ?? 0);
    const fecha = (campo: string) => {
        const valor = parametros.get(campo);

        return valor && /^\d{4}-\d{2}-\d{2}$/.test(valor) ? valor : undefined;
    };
    const hora = parametros.get('hora');

    return {
        adultos:
            Number.isInteger(adultos) && adultos >= 1 && adultos <= maxAdultos
                ? adultos
                : adultosPredeterminados,
        ninos: Number.isInteger(ninos) && ninos >= 0 && ninos <= 20 ? ninos : 0,
        checkIn: fecha('check_in'),
        checkOut: fecha('check_out'),
        hora: hora && /^\d{2}:\d{2}$/.test(hora) ? hora : undefined,
    };
}

export function conservarSeleccionReserva(destino: string, origen: string) {
    const fuente = new URL(origen, 'https://local.invalid');
    const url = new URL(destino, 'https://local.invalid');

    for (const campo of [
        'adultos',
        'ninos',
        'huespedes',
        'check_in',
        'check_out',
        'hora',
    ]) {
        const valor = fuente.searchParams.get(campo);

        if (valor !== null && !url.searchParams.has(campo)) {
            url.searchParams.set(campo, valor);
        }
    }

    return url.pathname + url.search + url.hash;
}
