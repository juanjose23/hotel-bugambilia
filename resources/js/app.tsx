import { createInertiaApp } from '@inertiajs/react';
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import type { ComponentType } from 'react';
import { PortalLayout } from '@/modules/clientes/components/layouts/PortalLayout';
import { ErrorBoundary } from '@/modules/shared/components/ErrorBoundary';
import { Layout } from '@/modules/shared/components/layouts/Layout';
import { NavigationLoadingProvider } from '@/modules/shared/components/loading/NavigationLoadingProvider';
import 'sonner/dist/styles.css';

const appName = import.meta.env.VITE_APP_NAME || 'Hotel Bugambilias';

const queryClient = new QueryClient({
    defaultOptions: {
        queries: {
            staleTime: 1000 * 60 * 5,
            refetchOnWindowFocus: false,
            retry: 1,
        },
    },
});

const paginasGlob = import.meta.glob<{ default: ComponentType<any> }>(
    './pages/**/*.tsx',
);

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) =>
        resolvePageComponent(`./pages/${name}.tsx`, paginasGlob) as any,
    setup({ App, props }) {
        const { initialPage } = props;
        const modulo = initialPage.component.split('/')[0]?.toLowerCase();

        let LayoutComponent = Layout;

        if (modulo === 'portal') {
            LayoutComponent = PortalLayout;
        } else if (modulo === 'auth') {
            LayoutComponent = ({ children }: { children: React.ReactNode }) => <>{children}</>;
        }

        return (
            <QueryClientProvider client={queryClient}>
                <ErrorBoundary>
                    <NavigationLoadingProvider>
                        <LayoutComponent>
                            <App {...props} />
                        </LayoutComponent>
                    </NavigationLoadingProvider>
                </ErrorBoundary>
            </QueryClientProvider>
        );
    },
    progress: {
        color: '#d459ab',
    },
});