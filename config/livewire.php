<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Livewire Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for Livewire, including the class
    | namespace and component path. Livewire will use these settings to
    | properly load and render your components.
    |
    */

    'class_namespace' => 'App\\Http\\Livewire',

    'component_path' => app_path('Http/Livewire'),

    /*
    |--------------------------------------------------------------------------
    | Middleware
    |--------------------------------------------------------------------------
    |
    | Here you may specify the middleware that should be applied to all
    | Livewire requests. By default, Livewire applies the "web" middleware
    | group to all requests. You may change this behavior here.
    |
    */

    'middleware' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Asset URL
    |--------------------------------------------------------------------------
    |
    | If you are serving your Livewire assets from a different domain or
    | subdomain, you may specify the URL here. This will be used to
    | load the Livewire JavaScript and CSS files.
    |
    */

    'asset_url' => null,

    /*
    |--------------------------------------------------------------------------
    | Temporary File Location
    |--------------------------------------------------------------------------
    |
    | Livewire needs a place to store temporary files such as uploaded
    | files and cached views. By default, Livewire will use the system's
    | temporary directory. You may change this location here.
    |
    */

    'temp_path' => null,

    /*
    |--------------------------------------------------------------------------
    | Cache Driver
    |--------------------------------------------------------------------------
    |
    | Livewire uses the cache to store the compiled view files. By default,
    | Livewire will use the "file" cache driver. You may change this to
    | any other cache driver supported by Laravel.
    |
    */

    'cache_driver' => 'file',

    /*
    |--------------------------------------------------------------------------
    | Debugging
    |--------------------------------------------------------------------------
    |
    | Livewire provides a way to enable debugging for your components. When
    | enabled, Livewire will display detailed error messages and stack traces
    | for any errors that occur in your components.
    |
    */

    'debug' => false,

    /*
    |--------------------------------------------------------------------------
    | Component Auto-Discovery
    |--------------------------------------------------------------------------
    |
    | Livewire can automatically discover your components based on their
    | file names and locations. This feature is enabled by default, but
    | you may disable it here if you prefer to manually register your
    | components.
    |
    */

    'auto_discovery' => true,

    /*
    |--------------------------------------------------------------------------
    | Component Aliases
    |--------------------------------------------------------------------------
    |
    | Here you may specify any aliases for your components. Aliases are
    | shortcuts that allow you to use a shorter or more convenient name
    | for your components when using them in your views.
    |
    */

    'aliases' => [
        // 'alias' => 'component-name',
    ],
];