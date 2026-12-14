import { Link, usePage } from '@inertiajs/react';
import { CalendarCheck, Moon, Sun } from 'lucide-react';
import { useMemo } from 'react';
import { Button, buttonVariants } from '@/modules/shared/components/ui/button';
import { useTheme } from '@/modules/shared/hooks/useTheme';
import { ConsultarReservaDialog } from './ConsultarReservaDialog';
import { HeaderMenuMovil } from './HeaderMenuMovil';
import { HeaderMenuUsuario } from './HeaderMenuUsuario';
import { HeaderNavegacion } from './HeaderNavegacion';
import type { EnlaceNavegacion } from './HeaderNavegacion';

export const Header = () => {
    const ruta = usePage().url;
    const { isDark, toggleTheme } = useTheme();
    const { auth, restaurante_activo } = usePage().props;
    const usuario = auth?.user;

    const listaEnlaces = useMemo<EnlaceNavegacion[]>(() => {
        const base: EnlaceNavegacion[] = [
            { nombre: 'Inicio', href: '/' },
            { nombre: 'Habitaciones', href: '/habitaciones' },
            { nombre: 'Promociones', href: '/promociones' },
            { nombre: 'Espacios', href: '/espacios' },
        ];

        if (restaurante_activo) {
            base.push({ nombre: 'Restaurante', href: '/restaurante' });
        }

        base.push(
            { nombre: 'Servicios', href: '/servicios' },
            { nombre: 'Nosotros', href: '/acerca-de' },
            { nombre: 'Contacto', href: '/contacto' },
        );

        return base;
    }, [restaurante_activo]);

    const iniciales = usuario?.name
        ? usuario.name
              .split(' ')
              .map((n) => n[0])
              .slice(0, 2)
              .join('')
              .toUpperCase()
        : 'HB';

    return (
        <header className="sticky top-0 z-50 border-b border-border/60 bg-background/95 backdrop-blur-md">
            <div className="site-container flex h-[4.5rem] items-center justify-between gap-1 sm:gap-3">
                <Link href="/" className="flex min-w-0 shrink-0 items-center">
                    <img
                        src="/images/logo-dark.webp"
                        alt="Hotel Bugambilias"
                        className="h-9 w-auto max-w-20 object-contain min-[360px]:max-w-28 sm:max-w-40 dark:hidden"
                    />
                    <img
                        src="/images/logo-claro.webp"
                        alt="Hotel Bugambilias"
                        className="hidden h-9 w-auto max-w-20 object-contain min-[360px]:max-w-28 sm:max-w-40 dark:block"
                    />
                </Link>

                <HeaderNavegacion listaEnlaces={listaEnlaces} ruta={ruta} />

                <div className="flex min-w-0 items-center gap-1 sm:gap-2.5">
                    <Button
                        type="button"
                        variant="outline"
                        size="icon"
                        onClick={toggleTheme}
                        aria-label="Alternar tema"
                        className="size-11 shrink-0 rounded-full"
                    >
                        {isDark ? (
                            <Sun className="size-4 text-amber-400" />
                        ) : (
                            <Moon className="size-4 text-slate-700 dark:text-slate-200" />
                        )}
                    </Button>

                    {!usuario && <ConsultarReservaDialog />}

                    <div className="hidden xl:block">
                        <HeaderMenuUsuario
                            usuario={usuario}
                            iniciales={iniciales}
                        />
                    </div>

                    <Link
                        href="/habitaciones"
                        className={buttonVariants({
                            size: 'sm',
                            className:
                                'min-h-11 shrink-0 items-center gap-1.5 rounded-full px-3 sm:px-4',
                        })}
                    >
                        <CalendarCheck
                            className="hidden size-3.5 sm:block"
                            aria-hidden="true"
                        />
                        <span>Reservar</span>
                    </Link>

                    <HeaderMenuMovil
                        usuario={usuario}
                        iniciales={iniciales}
                        listaEnlaces={listaEnlaces}
                    />
                </div>
            </div>
        </header>
    );
};

export default Header;
