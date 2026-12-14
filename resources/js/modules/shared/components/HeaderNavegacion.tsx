import { Link } from '@inertiajs/react';
import { buttonVariants } from '@/modules/shared/components/ui/button';

export interface EnlaceNavegacion {
    nombre: string;
    href: string;
}

interface HeaderNavegacionProps {
    listaEnlaces: EnlaceNavegacion[];
    ruta: string;
}

export const HeaderNavegacion = ({
    listaEnlaces,
    ruta,
}: HeaderNavegacionProps) => {
    return (
        <nav
            aria-label="Navegación principal"
            className="site-container hidden items-center justify-center gap-1 overflow-x-auto border-t border-border/60 py-1 md:flex"
        >
            {listaEnlaces.map((item) => {
                const activo =
                    ruta.split('?')[0] === item.href ||
                    (item.href !== '/' && ruta.startsWith(`${item.href}/`));

                return (
                    <Link
                        key={item.nombre}
                        href={item.href}
                        aria-current={activo ? 'page' : undefined}
                        prefetch="hover"
                        className={buttonVariants({
                            variant: 'ghost',
                            size: 'sm',
                            className:
                                'min-h-10 shrink-0 rounded-full px-3 text-sm aria-[current=page]:bg-accent aria-[current=page]:text-foreground',
                        })}
                    >
                        {item.nombre}
                    </Link>
                );
            })}
        </nav>
    );
};

export default HeaderNavegacion;
