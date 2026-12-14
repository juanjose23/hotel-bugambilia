import { createInertiaApp } from '@inertiajs/react';
import { AppProviders, resolveInertiaPage } from '@/appInertia';
import { appName } from '@/appName';

import 'sonner/dist/styles.css';

void createInertiaApp({
    strictMode: false,
    title: (title) => (title ? title + ' - ' + appName : appName),
    resolve: resolveInertiaPage,
    withApp(app) {
        return <AppProviders>{app}</AppProviders>;
    },
    progress: { color: '#d459ab' },
});
