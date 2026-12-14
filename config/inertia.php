<?php

return [

    'ssr' => [
        'enabled' => env('INERTIA_SSR_ENABLED', true),

        'url' => env(
            'INERTIA_SSR_URL',
            'http://127.0.0.1:13714'
        ),

        'bundle' => base_path('bootstrap/ssr/app.js'),

        'runtime' => env('INERTIA_SSR_RUNTIME', 'node'),
    ],
    'auth' => [

        'paths' => [
            resource_path('js/auth'),
        ],

        'extensions' => [
            'js',
            'jsx',
            'ts',
            'tsx',
        ],

    ],

    'testing' => [

        'ensure_pages_exist' => true,

    ],

];
