import {
    CalendarDays,
    ChefHat,
    FileText,
    LayoutDashboard,
    UserCircle,
} from 'lucide-react';

export const enlacesPortal = [
    { nombre: 'Inicio', href: '/portal', icono: LayoutDashboard },
    { nombre: 'Reservas', href: '/portal/reservas', icono: CalendarDays },
    { nombre: 'Pedidos', href: '/portal/pedidos', icono: ChefHat },
    { nombre: 'Documentos', href: '/portal/documentos', icono: FileText },
    { nombre: 'Perfil', href: '/portal/perfil', icono: UserCircle },
];

export function enlacePortalActivo(url: string, href: string): boolean {
    const ruta = url.split(/[?#]/)[0].replace(/\/$/, '');
    return ruta === href || (href !== '/portal' && ruta.startsWith(`${href}/`));
}
