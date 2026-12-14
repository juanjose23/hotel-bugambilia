import { Link } from '@inertiajs/react';
import { MapPin, Phone, Mail } from 'lucide-react';
import { usePropiedadesPagina } from '@/modules/shared/hooks/usePropiedadesPagina';

export const Footer = () => {
    const { hotel, restaurante_activo } = usePropiedadesPagina();
    const nombre = hotel?.nombre || hotel?.name || 'Hotel Bugambilias';
    const { telefono, email, direccion } = hotel ?? {};

    return (
        <footer className="border-t border-border/60 bg-muted/40 font-sans text-foreground">
            <div className="site-container py-10">
                <div className="grid grid-cols-1 gap-8 md:grid-cols-3">
                    {/* Marca */}
                    <div>
                        <Link href="/" className="inline-block">
                            <span className="font-serif text-2xl font-semibold">
                                {nombre}
                            </span>
                        </Link>
                    </div>

                    {/* Enlaces */}
                    <div>
                        <h4 className="text-sm font-semibold">Navegación</h4>
                        <ul className="mt-3 space-y-2 text-sm">
                            <li>
                                <Link
                                    href="/"
                                    className="text-muted-foreground transition-colors hover:text-foreground"
                                >
                                    Inicio
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/habitaciones"
                                    className="text-muted-foreground transition-colors hover:text-foreground"
                                >
                                    Habitaciones & Suites
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/promociones"
                                    className="text-muted-foreground transition-colors hover:text-foreground"
                                >
                                    Promociones & Paquetes
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/espacios"
                                    className="text-muted-foreground transition-colors hover:text-foreground"
                                >
                                    Eventos & Espacios
                                </Link>
                            </li>
                            {restaurante_activo && (
                                <li>
                                    <Link
                                        href="/restaurante"
                                        className="text-muted-foreground transition-colors hover:text-foreground"
                                    >
                                        Restaurante & Bar
                                    </Link>
                                </li>
                            )}
                            <li>
                                <Link
                                    href="/servicios"
                                    className="text-muted-foreground transition-colors hover:text-foreground"
                                >
                                    Servicios & Experiencias
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/acerca-de"
                                    className="text-muted-foreground transition-colors hover:text-foreground"
                                >
                                    Nosotros
                                </Link>
                            </li>
                        </ul>
                    </div>

                    {/* Contacto */}
                    <div>
                        <h4 className="text-sm font-semibold">Contacto</h4>
                        <ul className="mt-3 space-y-2 text-sm text-muted-foreground">
                            {direccion && (
                                <li className="flex items-center gap-2">
                                    <MapPin className="size-3.5 shrink-0 text-bugambilia-500" />
                                    <span>{direccion}</span>
                                </li>
                            )}
                            {telefono && (
                                <li className="flex items-center gap-2">
                                    <Phone className="size-3.5 shrink-0 text-bugambilia-500" />
                                    <a
                                        href={`tel:${telefono}`}
                                        className="hover:text-foreground"
                                    >
                                        {telefono}
                                    </a>
                                </li>
                            )}
                            {email && (
                                <li className="flex items-center gap-2">
                                    <Mail className="size-3.5 shrink-0 text-bugambilia-500" />
                                    <a
                                        href={`mailto:${email}`}
                                        className="hover:text-foreground"
                                    >
                                        {email}
                                    </a>
                                </li>
                            )}
                        </ul>
                        <Link
                            href="/contacto"
                            className="mt-3 inline-block text-sm underline underline-offset-4"
                        >
                            Contactar recepción
                        </Link>
                    </div>
                </div>

                <div className="mt-8 border-t border-border pt-6 text-center text-xs text-muted-foreground">
                    © {new Date().getFullYear()} {nombre}. Todos los derechos
                    reservados.
                </div>
            </div>
        </footer>
    );
};

export default Footer;
