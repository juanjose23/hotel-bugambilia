import '@inertiajs/core';
import type { PropiedadesCompartidas } from './inertia';

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: PropiedadesCompartidas;
    }
}
