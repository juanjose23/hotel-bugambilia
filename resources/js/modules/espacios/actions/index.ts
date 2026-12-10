import { abrirEnNuevaPestana } from '@/modules/shared/actions';

export function enviarCotizacionEspacioWhatsAppAction(url: string): void {
    abrirEnNuevaPestana(url);
}
