import { Link } from '@inertiajs/react';
import { ChevronLeft, Moon, Sun } from 'lucide-react';
import type { ReactNode } from 'react';
import { PageLoadingBoundary } from '@/modules/shared/components/loading/NavigationLoadingProvider';
import { Button } from '@/modules/shared/components/ui/button';
import { useTheme } from '@/modules/shared/hooks/useTheme';

interface AuthLayoutProps {
    children: ReactNode;
    titulo: string;
    subtitulo: string;
    imagenFondo?: string;
}

export function AuthLayout({
    children,
    titulo,
    subtitulo,
    imagenFondo = '/images/pool-front-view.webp',
}: AuthLayoutProps) {
    const { isDark, toggleTheme } = useTheme();

    return (
        <div className="public-site min-h-dvh bg-background text-foreground">
            <header className="border-b border-border">
                <div className="site-container flex min-h-18 items-center justify-between gap-4 py-3">
                    <Link
                        href="/"
                        className="inline-flex items-center gap-2"
                        aria-label="Volver a Hotel Bugambilias"
                    >
                        <ChevronLeft
                            className="size-4 text-primary"
                            aria-hidden="true"
                        />
                        <img
                            src="/images/logo-dark.webp"
                            alt="Hotel Bugambilias"
                            className="h-9 w-auto dark:hidden"
                        />
                        <img
                            src="/images/logo-claro.webp"
                            alt="Hotel Bugambilias"
                            className="hidden h-9 w-auto dark:block"
                        />
                    </Link>
                    <Button
                        type="button"
                        variant="outline"
                        size="icon"
                        onClick={toggleTheme}
                        aria-label={
                            isDark
                                ? 'Cambiar a tema claro'
                                : 'Cambiar a tema oscuro'
                        }
                    >
                        {isDark ? (
                            <Sun aria-hidden="true" />
                        ) : (
                            <Moon aria-hidden="true" />
                        )}
                    </Button>
                </div>
            </header>

            <main className="site-container grid items-stretch gap-10 py-8 sm:py-12 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] lg:gap-16">
                <div className="mx-auto w-full max-w-lg self-center lg:my-8">
                    <h1 className="font-serif text-4xl font-medium tracking-tight sm:text-5xl">
                        {titulo}
                    </h1>
                    <p className="mt-3 mb-7 text-sm leading-relaxed text-muted-foreground">
                        {subtitulo}
                    </p>
                    <PageLoadingBoundary layout="auth">
                        {children}
                    </PageLoadingBoundary>
                    <div className="mt-7 border-t border-border pt-4 text-sm">
                        <Link
                            href="/contacto"
                            className="text-primary underline underline-offset-4"
                        >
                            Contactar con recepción
                        </Link>
                    </div>
                </div>
                <figure className="relative hidden min-h-120 overflow-hidden bg-muted lg:block">
                    <img
                        src={imagenFondo}
                        alt=""
                        className="absolute inset-0 size-full object-cover"
                    />
                    <figcaption className="absolute inset-x-0 bottom-0 bg-[#241a21]/90 px-7 py-5 text-sm font-medium text-white">
                        Hotel Bugambilias, Estelí
                    </figcaption>
                </figure>
            </main>
        </div>
    );
}

export default AuthLayout;
