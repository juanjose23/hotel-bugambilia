import { QueryClient, QueryClientProvider } from '@tanstack/react-query';

import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

import type { ComponentType, ReactNode } from 'react';
import { useState } from 'react';
import { PortalLayout } from '@/modules/clientes/components/layouts/PortalLayout';

import { ErrorBoundary } from '@/modules/shared/components/ErrorBoundary';
import { Layout } from '@/modules/shared/components/layouts/Layout';
import { NavigationLoadingProvider } from '@/modules/shared/components/loading/NavigationLoadingProvider';
import { ThemeProvider } from '@/modules/shared/components/theme/ThemeProvider';

type ComponenteConLayout = ComponentType<Record<string, unknown>> & {
    layout?:
        | ComponentType<{ children: ReactNode }>
        | ComponentType<{ children: ReactNode }>[]
        | ((page: ReactNode) => ReactNode);
};

const paginasGlob = import.meta.glob<{
    default: ComponenteConLayout;
}>('./pages/**/*.tsx');

export function AppProviders({ children }: { children: ReactNode }) {
    const [queryClient] = useState(
        () =>
            new QueryClient({
                defaultOptions: {
                    queries: {
                        staleTime: 1000 * 60 * 5,
                        refetchOnWindowFocus: false,
                        retry: 1,
                    },
                },
            }),
    );

    return (
        <QueryClientProvider client={queryClient}>
            <ThemeProvider>
                <ErrorBoundary>
                    <NavigationLoadingProvider>
                        {children}
                    </NavigationLoadingProvider>
                </ErrorBoundary>
            </ThemeProvider>
        </QueryClientProvider>
    );
}

export async function resolveInertiaPage(name: string) {
    const modulo = await resolvePageComponent(
        `./pages/${name}.tsx`,
        paginasGlob,
    );

    const page = modulo.default as ComponenteConLayout;

    if (page.layout === undefined) {
        const nombre = name.toLowerCase();

        if (nombre.startsWith('portal/')) {
            page.layout = (contenido: ReactNode) => (
                <PortalLayout>{contenido}</PortalLayout>
            );
        } else if (nombre.startsWith('auth/')) {
            page.layout = (pageContent: ReactNode) => pageContent;
        } else {
            page.layout = (contenido: ReactNode) => (
                <Layout>{contenido}</Layout>
            );
        }
    }

    return page;
}
