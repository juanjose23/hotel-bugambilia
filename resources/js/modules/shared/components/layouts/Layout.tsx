import type { ReactNode } from 'react';
import { PageLoadingBoundary } from '@/modules/shared/components/loading/NavigationLoadingProvider';
import { Footer } from '../Footer';
import { Header } from '../Header';
import { MobileBottomNav } from '../MobileBottomNav';
import { Toast } from '../Toast';

export interface PropsLayout {
    children: ReactNode;
}

export const Layout = ({ children }: PropsLayout) => {
    return (
        <div className="public-site flex min-h-dvh flex-col justify-between bg-background pb-[calc(4rem+env(safe-area-inset-bottom))] font-sans text-foreground selection:bg-primary selection:text-primary-foreground md:pb-0">
            <Toast />
            <a
                href="#contenido-principal"
                className="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-60 focus:rounded-lg focus:bg-card focus:px-4 focus:py-3"
            >
                Saltar al contenido
            </a>
            <Header />
            <main
                id="contenido-principal"
                tabIndex={-1}
                className="min-w-0 grow"
            >
                <PageLoadingBoundary>{children}</PageLoadingBoundary>
            </main>
            <Footer />
            <MobileBottomNav />
        </div>
    );
};

export default Layout;
