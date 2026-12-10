import { Head, Link, router } from '@inertiajs/react';
import { LogOut, Sun, Moon } from 'lucide-react';
import type { ReactNode } from 'react';
import { PageLoadingBoundary } from '@/modules/shared/components/loading/NavigationLoadingProvider';
import { Toast } from '@/modules/shared/components/Toast';
import { Button } from '@/modules/shared/components/ui/button';
import { usePropiedadesPagina } from '@/modules/shared/hooks/usePropiedadesPagina';
import { useTema } from '@/modules/shared/hooks/useTema';
import type { ClienteProfile } from '../../types';
import { PortalBottomNav } from './PortalBottomNav';
import { PortalSidebar } from './PortalSidebar';

export interface PortalLayoutProps {
    children: ReactNode;
}

export const PortalLayout = ({ children }: PortalLayoutProps) => {
    const { auth, cliente } = usePropiedadesPagina<{
        cliente?: ClienteProfile | null;
    }>();
    const usuario = auth?.user;
    const nombre = cliente?.nombre || usuario?.name;
    const { tema, alternarTema } = useTema();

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
        <div className="flex min-h-dvh bg-background font-sans text-foreground selection:bg-primary selection:text-primary-foreground">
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
                <header className="sticky top-0 z-30 flex h-14 items-center justify-between border-b border-border/80 bg-background/95 px-4 backdrop-blur-lg lg:hidden">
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
                            onClick={alternarTema}
                            aria-label="Alternar tema"
                            className="size-11 rounded-full"
                        >
                            {tema === 'dark' ? (
                                <Sun className="size-4 text-amber-400" />
                            ) : (
                                <Moon className="size-4 text-muted-foreground" />
                            )}
                        </Button>

                        {usuario ? (
                            <>
                                <Link
                                    href="/portal/perfil"
                                    className="flex size-10 items-center justify-center rounded-full bg-gradient-to-br from-primary to-primary/80 text-xs font-bold text-primary-foreground shadow-xs"
                                    aria-label="Ver perfil"
                                >
                                    {iniciales}
                                </Link>

                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon"
                                    onClick={() => router.post('/auth/logout')}
                                    className="size-11 rounded-full text-destructive hover:bg-destructive/10 hover:text-destructive"
                                    aria-label="Cerrar sesión"
                                >
                                    <LogOut className="size-4" />
                                </Button>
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
