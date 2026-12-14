import {
    CalendarDays,
    ChefHat,
    FileText,
    Gift,
    LayoutDashboard,
    UserCircle,
} from 'lucide-react';

export const enlacesPortal = [
    { nombre: 'Inicio', href: '/portal', icono: LayoutDashboard },
    { nombre: 'Reservas', href: '/portal/reservas', icono: CalendarDays },
    { nombre: 'Pedidos', href: '/portal/pedidos', icono: ChefHat },
    { nombre: 'Documentos', href: '/portal/documentos', icono: FileText },
    { nombre: 'Beneficios', href: '/portal/beneficios', icono: Gift },
    { nombre: 'Perfil', href: '/portal/perfil', icono: UserCircle },
];

export function enlacePortalActivo(url: string, href: string): boolean {
    const ruta = url.split(/[?#]/)[0].replace(/\/$/, '');

    if (
        href === '/portal/documentos' &&
        /^\/portal\/(cuentas|recibos)\//.test(ruta)
    ) {
        return true;
    }

    return ruta === href || (href !== '/portal' && ruta.startsWith(`${href}/`));
}
