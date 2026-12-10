import { Link, router, usePage } from '@inertiajs/react';
import { CalendarPlus, LogOut, Moon, ShoppingBag, Sun } from 'lucide-react';
import { Button } from '@/modules/shared/components/ui/button';
import { usePropiedadesPagina } from '@/modules/shared/hooks/usePropiedadesPagina';
import { useTema } from '@/modules/shared/hooks/useTema';
import { enlacePortalActivo, enlacesPortal } from './portalNavegacion';
interface PortalSidebarProps {
    nombre?: string;
    tipoCliente?: string | null;
    autenticado: boolean;
}

export const PortalSidebar = ({
    nombre,
    tipoCliente,
    autenticado,
}: PortalSidebarProps) => {
    const url = usePage().url;
    const { tema, alternarTema } = useTema();

    const { restaurante_activo } = usePropiedadesPagina();

    const iniciales = nombre
        ? nombre
            .trim()
            .split(/\s+/)
            .map((n) => n[0])
            .slice(0, 2)
            .join('')
            .toUpperCase()
        : 'HB';

    return (
        <aside className="sticky top-0 hidden h-dvh w-64 shrink-0 flex-col justify-between gap-5 overflow-y-auto border-r border-border bg-card px-5 py-6 lg:flex">
            {/* Header del Sidebar */}
            <div className="space-y-6">
                <div className="flex items-center justify-between">
                    <Link
                        href={autenticado ? '/portal' : '/'}
                        className="flex items-center gap-2.5"
                    >
                        <img
                            src="/images/logo-dark.webp"
                            alt="Hotel Bugambilias"
                            className="h-10 w-auto object-contain dark:hidden"
                        />
                        <img
                            src="/images/logo-claro.webp"
                            alt="Hotel Bugambilias"
                            className="hidden h-10 w-auto object-contain dark:block"
                        />
                    </Link>
                </div>

                {/* Perfil del Huésped */}
                <div className="flex items-center gap-3.5 rounded-2xl bg-muted/60 p-3">
                    <div className="flex size-11 items-center justify-center rounded-xl bg-linear-to-br from-primary to-primary/80 text-base font-bold text-white shadow-sm">
                        {iniciales}
                    </div>
                    <div className="min-w-0 flex-1">
                        <h4 className="truncate text-sm font-bold text-foreground">
                            {nombre || 'Huésped'}
                        </h4>
                        {tipoCliente && (
                            <p className="truncate text-xs text-muted-foreground">
                                {tipoCliente}
                            </p>
                        )}
                    </div>
                </div>

                {/* Menú de Navegación */}
                <nav
                    aria-label="Portal de huéspedes"
                    className="space-y-1 pt-2"
                >
                    <div className="px-3 pb-2 text-[11px] font-bold tracking-wider text-muted-foreground uppercase">
                        Portal de Huéspedes
                    </div>
                    {enlacesPortal
                        .filter(
                            (enlace) =>
                                autenticado ||
                                enlace.href === '/portal/reservas',
                        )
                        .map((enlace) => {
                            const Icono = enlace.icono;
                            const activo = enlacePortalActivo(url, enlace.href);

                            return (
                                <Link
                                    key={enlace.href}
                                    href={enlace.href}
                                    aria-current={activo ? 'page' : undefined}
                                    className={`flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition-all ${activo
                                        ? 'bg-primary/10 font-semibold text-primary'
                                        : 'text-muted-foreground hover:bg-secondary/60 hover:text-foreground'
                                        }`}
                                >
                                    <Icono className="size-4.5" />
                                    <span>{enlace.nombre}</span>
                                </Link>
                            );
                        })}
                </nav>
                <div className="space-y-1 border-t border-border pt-4">
                    <Link
                        href="/habitaciones"
                        className="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm hover:bg-muted"
                    >
                        <CalendarPlus className="size-4" aria-hidden="true" />
                        Reservar habitación
                    </Link>
                    {restaurante_activo && (
                        <Link
                            href="/restaurante"
                            className="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm hover:bg-muted"
                        >
                            <ShoppingBag
                                className="size-4"
                                aria-hidden="true"
                            />
                            Ver restaurante
                        </Link>
                    )}
                </div>
            </div>

            {/* Footer del Sidebar */}
            <div className="space-y-3 border-t border-border/50 pt-6">
                <div className="flex items-center justify-between gap-2 pt-1">
                    <Button
                        type="button"
                        variant="ghost"
                        size="sm"
                        onClick={alternarTema}
                        className="flex-1 justify-start gap-2 text-xs text-muted-foreground"
                    >
                        {tema === 'dark' ? (
                            <>
                                <Sun className="size-4 text-amber-400" />
                                <span>Modo Claro</span>
                            </>
                        ) : (
                            <>
                                <Moon className="size-4" />
                                <span>Modo Oscuro</span>
                            </>
                        )}
                    </Button>

                    {autenticado ? (
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            onClick={() => router.post('/auth/logout')}
                            className="text-destructive hover:bg-destructive/10 hover:text-destructive"
                            aria-label="Cerrar sesión"
                        >
                            <LogOut className="size-4" />
                        </Button>
                    ) : (
                        <Link
                            href="/auth/login"
                            className="inline-flex min-h-11 items-center text-sm font-medium text-primary"
                        >
                            Iniciar sesión
                        </Link>
                    )}
                </div>
            </div>
        </aside>
    );
};
