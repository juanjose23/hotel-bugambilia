import { Link } from '@inertiajs/react';
import { ChevronDown } from 'lucide-react';
import { buttonVariants } from '@/modules/shared/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/modules/shared/components/ui/dropdown-menu';

export interface EnlaceNavegacion {
    nombre: string;
    href: string;
}

export function HeaderNavegacion({
    listaEnlaces,
    ruta,
}: {
    listaEnlaces: EnlaceNavegacion[];
    ruta: string;
}) {
    const actual = ruta.split('?')[0];
    const esActual = (href: string) =>
        actual === href || (href !== '/' && actual.startsWith(href + '/'));
    const [inicio, habitaciones, promociones, ...secundarios] = listaEnlaces;
    const clase = buttonVariants({
        variant: 'ghost',
        size: 'sm',
        className:
            'min-h-11 px-2 aria-[current=page]:bg-accent aria-[current=page]:text-foreground 2xl:px-3',
    });

    return (
        <nav
            aria-label="Navegación principal"
            className="hidden items-center gap-1 xl:flex"
        >
            {[inicio, habitaciones, promociones]
                .filter(Boolean)
                .map((enlace) => (
                    <Link
                        key={enlace.href}
                        href={enlace.href}
                        aria-current={
                            esActual(enlace.href) ? 'page' : undefined
                        }
                        className={clase}
                    >
                        {enlace.nombre}
                    </Link>
                ))}
            <DropdownMenu>
                <DropdownMenuTrigger
                    className={clase}
                    aria-current={
                        secundarios.some((enlace) => esActual(enlace.href))
                            ? 'true'
                            : undefined
                    }
                >
                    Explorar{' '}
                    <ChevronDown className="size-3.5" aria-hidden="true" />
                </DropdownMenuTrigger>
                <DropdownMenuContent className="w-44">
                    {secundarios.map((enlace) => (
                        <DropdownMenuItem
                            key={enlace.href}
                            render={
                                <Link
                                    href={enlace.href}
                                    aria-current={
                                        esActual(enlace.href)
                                            ? 'page'
                                            : undefined
                                    }
                                />
                            }
                            className="min-h-11"
                        >
                            {enlace.nombre}
                        </DropdownMenuItem>
                    ))}
                </DropdownMenuContent>
            </DropdownMenu>
        </nav>
    );
}

export default HeaderNavegacion;
