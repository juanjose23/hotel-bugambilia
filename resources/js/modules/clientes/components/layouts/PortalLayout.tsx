import { Head, Link, usePage } from '@inertiajs/react';
import { Sun, Moon } from 'lucide-react';
import type { ReactNode } from 'react';
import { PageLoadingBoundary } from '@/modules/shared/components/loading/NavigationLoadingProvider';
import { Toast } from '@/modules/shared/components/Toast';
import { Button } from '@/modules/shared/components/ui/button';
import { useTheme } from '@/modules/shared/hooks/useTheme';
import type { ClienteProfile } from '../../types';
import { PortalBottomNav } from './PortalBottomNav';
import { PortalSidebar } from './PortalSidebar';

export interface PortalLayoutProps {
    children: ReactNode;
}

export const PortalLayout = ({ children }: PortalLayoutProps) => {
    const { auth, cliente } = usePage<{
        cliente?: ClienteProfile | null;
    }>().props;
    const usuario = auth?.user;
    const nombre = cliente?.nombre || usuario?.name;
    const { isDark, toggleTheme } = useTheme();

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
        <div className="portal-shell public-site flex min-h-dvh bg-background font-sans text-foreground selection:bg-primary selection:text-primary-foreground">
            <Head>
                <meta
                    head-key="robots"
                    name="robots"
                    content="noindex, nofollow"
                />
            </Head>
            <a
                href="#contenido-portal"
                className="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[60] focus:rounded-xl focus:bg-card focus:px-4 focus:py-3"
            >
                Saltar al contenido
            </a>
            <Toast />
            <PortalSidebar
                nombre={nombre}
                tipoCliente={cliente?.tipo_cliente || usuario?.tipo_cliente}
                autenticado={Boolean(usuario)}
            />

            <div
                className={
                    usuario
                        ? 'flex min-w-0 flex-1 flex-col pb-[calc(5rem+env(safe-area-inset-bottom))] lg:pb-0'
                        : 'flex min-w-0 flex-1 flex-col'
                }
            >
                {/* Header Superior Móvil */}
                <header className="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-border/80 bg-background/95 px-4 backdrop-blur-lg lg:hidden">
                    <Link
                        href={usuario ? '/portal' : '/'}
                        className="flex items-center gap-2"
                    >
                        <img
                            src="/images/logo-dark.webp"
                            alt="Hotel Bugambilias"
                            className="h-8 w-auto object-contain dark:hidden"
                        />
                        <img
                            src="/images/logo-claro.webp"
                            alt="Hotel Bugambilias"
                            className="hidden h-8 w-auto object-contain dark:block"
                        />
                    </Link>

                    <div className="flex items-center gap-2">
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            onClick={toggleTheme}
                            aria-label="Alternar tema"
                            className="size-11 rounded-full"
                        >
                            {isDark ? (
                                <Sun className="size-4 text-amber-400" />
                            ) : (
                                <Moon className="size-4 text-muted-foreground" />
                            )}
                        </Button>

                        {usuario ? (
                            <>
                                <Link
                                    href="/portal/perfil"
                                    className="flex size-11 items-center justify-center rounded-full bg-accent text-xs font-semibold text-accent-foreground"
                                    aria-label="Ver perfil"
                                >
                                    {iniciales}
                                </Link>
                            </>
                        ) : (
                            <Link
                                href="/auth/login"
                                className="inline-flex min-h-11 items-center text-sm font-medium text-primary"
                            >
                                Iniciar sesión
                            </Link>
                        )}
                    </div>
                </header>

                <main
                    id="contenido-portal"
                    tabIndex={-1}
                    className="min-w-0 flex-1"
                >
                    <PageLoadingBoundary layout="portal">
                        {children}
                    </PageLoadingBoundary>
                </main>
            </div>

            {usuario && <PortalBottomNav />}
        </div>
    );
};

export default PortalLayout;
