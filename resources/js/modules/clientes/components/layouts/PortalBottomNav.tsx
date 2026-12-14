import { Link, router, usePage } from '@inertiajs/react';
import { Ellipsis, LogOut } from 'lucide-react';
import { useState } from 'react';
import { Button } from '@/modules/shared/components/ui/button';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetHeader,
    SheetTitle,
    SheetTrigger,
} from '@/modules/shared/components/ui/sheet';
import { enlacePortalActivo, enlacesPortal } from './portalNavegacion';

const rutasPrincipales = ['/portal', '/portal/reservas', '/portal/pedidos'];
const enlaceClase =
    'flex min-h-14 min-w-0 flex-col items-center justify-center gap-1 rounded-xl text-xs text-muted-foreground focus-visible:ring-2 focus-visible:ring-ring aria-[current=page]:bg-accent aria-[current=page]:font-semibold aria-[current=page]:text-accent-foreground';

export const PortalBottomNav = () => {
    const { url } = usePage();
    const [abierto, setAbierto] = useState(false);
    const principales = enlacesPortal.filter(({ href }) =>
        rutasPrincipales.includes(href),
    );
    const adicionales = enlacesPortal.filter(
        ({ href }) => !rutasPrincipales.includes(href),
    );
    const menuActivo = adicionales.some(({ href }) =>
        enlacePortalActivo(url, href),
    );

    return (
        <nav
            aria-label="Portal de huéspedes"
            className="fixed inset-x-0 bottom-0 z-40 border-t border-border bg-card px-2 pt-1 pb-[calc(.25rem+env(safe-area-inset-bottom))] lg:hidden"
        >
            <div className="mx-auto grid max-w-lg grid-cols-4 gap-1">
                {principales.map(({ nombre, href, icono: Icono }) => (
                    <Link
                        key={href}
                        href={href}
                        aria-current={
                            enlacePortalActivo(url, href) ? 'page' : undefined
                        }
                        className={enlaceClase}
                    >
                        <Icono className="size-5" aria-hidden="true" />
                        {nombre}
                    </Link>
                ))}
                <Sheet open={abierto} onOpenChange={setAbierto}>
                    <SheetTrigger
                        render={
                            <button
                                type="button"
                                className={enlaceClase}
                                aria-current={menuActivo ? 'page' : undefined}
                            />
                        }
                    >
                        <Ellipsis className="size-5" aria-hidden="true" />
                        Más
                    </SheetTrigger>
                    <SheetContent
                        side="bottom"
                        className="max-h-[85dvh] gap-3 overflow-auto rounded-t-3xl bg-card pb-[calc(1rem+env(safe-area-inset-bottom))]"
                    >
                        <SheetHeader>
                            <SheetTitle>Mi cuenta</SheetTitle>
                            <SheetDescription>
                                Consulta tu perfil, tus documentos y tus
                                beneficios.
                            </SheetDescription>
                        </SheetHeader>
                        <div className="space-y-1 px-4">
                            {adicionales.map(
                                ({ nombre, href, icono: Icono }) => (
                                    <Link
                                        key={href}
                                        href={href}
                                        onClick={() => setAbierto(false)}
                                        aria-current={
                                            enlacePortalActivo(url, href)
                                                ? 'page'
                                                : undefined
                                        }
                                        className="flex min-h-12 items-center gap-3 rounded-xl px-3 text-sm aria-[current=page]:bg-accent aria-[current=page]:text-accent-foreground"
                                    >
                                        <Icono
                                            className="size-5"
                                            aria-hidden="true"
                                        />
                                        {nombre}
                                    </Link>
                                ),
                            )}
                            <Button
                                type="button"
                                variant="ghost"
                                className="mt-2 min-h-12 w-full justify-start px-3"
                                onClick={() => {
                                    setAbierto(false);
                                    router.post('/auth/logout');
                                }}
                            >
                                <LogOut className="size-5" aria-hidden="true" />
                                Cerrar sesión
                            </Button>
                        </div>
                    </SheetContent>
                </Sheet>
            </div>
        </nav>
    );
};
