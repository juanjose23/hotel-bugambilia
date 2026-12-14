import { abrirEnNuevaPestana, navegarConFiltros } from '@/modules/shared/actions';

export function filtrarHabitacionesAction(parametros: {
    categoria?: string;
    buscar?: string;
    huespedes?: string;
    check_in?: string;
    check_out?: string;
}): void {
    navegarConFiltros('/habitaciones', parametros);
}

export function abrirConsultaHabitacionWhatsAppAction(url: string | null): void {
    if (!url) {
        return;
    }

    abrirEnNuevaPestana(url);
}
