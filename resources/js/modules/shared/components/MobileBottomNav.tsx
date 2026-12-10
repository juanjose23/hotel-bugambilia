import { Link, usePage } from '@inertiajs/react';
import {
    Home,
    BedDouble,
    Landmark,
    UtensilsCrossed,
    ConciergeBell,
} from 'lucide-react';
import { usePropiedadesPagina } from '@/modules/shared/hooks/usePropiedadesPagina';

export const MobileBottomNav = () => {
    const ruta = usePage().url.split('?')[0];
    const { restaurante_activo } = usePropiedadesPagina();

    const items = [
        {
            nombre: 'Inicio',
            href: '/',
            icono: Home,
            activo: ruta === '/',
        },
        {
            nombre: 'Habitaciones',
            href: '/habitaciones',
            icono: BedDouble,
            activo:
                ruta === '/habitaciones' ||
                ruta.startsWith('/habitaciones/') ||
                ruta.startsWith('/reservas/'),
        },
        {
            nombre: 'Espacios',
            href: '/espacios',
            icono: Landmark,
            activo: ruta === '/espacios' || ruta.startsWith('/espacios/'),
        },
        ...(restaurante_activo
            ? [
                  {
                      nombre: 'Restaurante',
                      href: '/restaurante',
                      icono: UtensilsCrossed,
                      activo:
                          ruta === '/restaurante' ||
                          ruta.startsWith('/restaurante/'),
                  },
              ]
            : []),
        {
            nombre: 'Servicios',
            href: '/servicios',
            icono: ConciergeBell,
            activo: ruta === '/servicios' || ruta.startsWith('/servicios/'),
        },
    ];

    return (
        <nav
            aria-label="Navegación móvil"
            className="fixed inset-x-0 bottom-0 z-40 flex min-h-16 items-stretch border-t border-border bg-background/95 px-2 pb-[env(safe-area-inset-bottom)] backdrop-blur md:hidden"
        >
            {items.map(({ nombre, href, icono: Icono, activo }) => (
                <Link
                    key={href}
                    href={href}
                    aria-current={activo ? 'page' : undefined}
                    className="flex min-h-14 min-w-0 flex-1 flex-col items-center justify-center gap-1 rounded-lg px-0.5 text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset aria-[current=page]:font-semibold aria-[current=page]:text-primary"
                >
                    <Icono className="size-5 shrink-0" aria-hidden="true" />
                    <span className="text-center text-[11px] leading-tight">
                        {nombre}
                    </span>
                </Link>
            ))}
        </nav>
    );
};

export default MobileBottomNav;
