import { Link, usePage } from '@inertiajs/react';
import { enlacePortalActivo, enlacesPortal } from './portalNavegacion';

export const PortalBottomNav = () => {
    const { url } = usePage();

    return (
        <nav
            aria-label="Portal de huéspedes"
            className="fixed inset-x-0 bottom-0 z-40 grid grid-cols-5 border-t border-border bg-card/95 px-1 pb-[env(safe-area-inset-bottom)] backdrop-blur lg:hidden"
        >
            {enlacesPortal.map(({ nombre, href, icono: Icono }) => (
                <Link
                    key={href}
                    href={href}
                    aria-current={
                        enlacePortalActivo(url, href) ? 'page' : undefined
                    }
                    className="flex min-h-16 min-w-0 flex-col items-center justify-center gap-1 px-0.5 text-[11px] text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset aria-[current=page]:font-semibold aria-[current=page]:text-primary"
                >
                    <Icono className="size-5" aria-hidden="true" />
                    {nombre}
                </Link>
            ))}
        </nav>
    );
};
