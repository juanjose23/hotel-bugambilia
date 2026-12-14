import { createInertiaApp } from '@inertiajs/react';
import createServer from '@inertiajs/react/server';
import { renderToString } from 'react-dom/server';
import { AppProviders, resolveInertiaPage } from '@/appInertia';
import { appName } from '@/appName';

createServer((page) =>
    createInertiaApp({
        page,
        render: renderToString,
        resolve: resolveInertiaPage,
        title: (title) => (title ? title + ' - ' + appName : appName),
        setup: ({ App, props }) => (
            <AppProviders>
                <App {...props} />
            </AppProviders>
        ),
    }),
);
