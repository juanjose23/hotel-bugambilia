import { Skeleton } from '../ui/skeleton';
import { CatalogPageSkeleton } from './pages/CatalogPageSkeleton';
import { DetailPageSkeleton } from './pages/DetailPageSkeleton';
import { FormPageSkeleton } from './pages/FormPageSkeleton';
import { HomePageSkeleton } from './pages/HomePageSkeleton';
import { InfoPageSkeleton } from './pages/InfoPageSkeleton';
import { PortalPageSkeleton } from './pages/PortalPageSkeleton';
import { PromocionDetallePageSkeleton } from './pages/PromocionDetallePageSkeleton';
import { PromocionesPageSkeleton } from './pages/PromocionesPageSkeleton';
import { ReservarPromocionPageSkeleton } from './pages/ReservarPromocionPageSkeleton';
import { FieldsSkeleton } from './primitives';

export type SkeletonLayout = 'public' | 'portal' | 'auth';

type SkeletonVariant =
    | 'home'
    | 'promociones'
    | 'promocion-detalle'
    | 'reservar-promocion'
    | 'catalog'
    | 'detail'
    | 'form'
    | 'dashboard'
    | 'history'
    | 'info';

function variantFor(href: string, layout: SkeletonLayout): SkeletonVariant {
    const path =
        new URL(href, 'http://inertia.local').pathname.replace(/\/$/, '') ||
        '/';

    if (
        layout === 'auth' ||
        /\/(auth|pago|contacto)(\/|$)/.test(path) ||
        /reservar|checkout|perfil|acompanantes|solicitar/.test(path)
    ) {
        return 'form';
    }

    if (layout === 'portal') {
        return path === '/portal' ? 'dashboard' : 'history';
    }

    if (path === '/') {
        return 'home';
    }

    if (path === '/promociones') {
        return 'promociones';
    }

    if (/\/promociones\/[A-Za-z0-9][A-Za-z0-9_-]*\/?$/.test(path)) {
        return 'promocion-detalle';
    }

    if (/promociones\/[A-Za-z0-9][A-Za-z0-9_-]*\/reservar/.test(path)) {
        return 'reservar-promocion';
    }

    if (/^\/(habitaciones|espacios|servicios|restaurante)$/.test(path)) {
        return 'catalog';
    }

    if (/^\/(habitaciones|espacios|servicios)\/.+/.test(path)) {
        return 'detail';
    }

    return 'info';
}

export function PageSkeleton({
    href,
    layout = 'public',
}: {
    href: string;
    layout?: SkeletonLayout;
}) {
    const variant = variantFor(href, layout);

    switch (variant) {
        case 'home':
            return <HomePageSkeleton />;
        case 'promociones':
            return <PromocionesPageSkeleton />;
        case 'promocion-detalle':
            return <PromocionDetallePageSkeleton />;
        case 'reservar-promocion':
            return <ReservarPromocionPageSkeleton />;
        case 'catalog':
            return <CatalogPageSkeleton />;
        case 'detail':
            return <DetailPageSkeleton />;
        case 'form':
            return <FormPageSkeleton compact={layout === 'auth'} />;
        case 'dashboard':
            return <PortalPageSkeleton variant="dashboard" />;
        case 'history':
            return <PortalPageSkeleton variant="history" />;
        case 'info':
        default:
            return <InfoPageSkeleton />;
    }
}

export function PaymentFormSkeleton() {
    return (
        <div
            role="status"
            aria-label="Cargando formulario de pago"
            className="space-y-5 rounded-2xl border border-border p-5"
        >
            <span className="sr-only">Cargando formulario de pago seguro.</span>
            <div aria-hidden="true">
                <FieldsSkeleton count={3} />
            </div>
        </div>
    );
}

export function AvailabilitySkeleton() {
    return (
        <div role="status" aria-label="Consultando disponibilidad">
            <span className="sr-only">Consultando horarios disponibles.</span>
            <div
                aria-hidden="true"
                className="grid grid-cols-3 gap-2 sm:grid-cols-4 md:grid-cols-6"
            >
                {Array.from({ length: 6 }, (_, index) => (
                    <Skeleton key={index} className="h-16 w-full rounded-xl" />
                ))}
            </div>
        </div>
    );
}
