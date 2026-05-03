<?php

use App\Orchid\PlatformProvider;
use Orchid\Attachment\Engines\Generator;
use Orchid\Support\BootstrapIconsPath;

return [

    

    'domain' => env('PLATFORM_DOMAIN'),

    

    'prefix' => env('PLATFORM_PREFIX', '/admin'),

    

    'middleware' => [
        'public'  => ['web', 'cache.headers:private;must_revalidate;etag'],
        'private' => ['web', 'platform', 'admin', 'cache.headers:private;must_revalidate;etag'],
    ],

    

    'guard' => env('AUTH_GUARD', 'web'),

    

    'auth' => true,

    

    'index' => 'platform.main',

    

    'profile' => 'platform.profile',

    

    'resource' => [
        'stylesheets' => [],
        'scripts'     => [],
    ],

    

    'vite' => [],

    

    'template' => [
        'header' => '',
        'footer' => '',
    ],

    

    'attachment' => [
        'disk'      => env('PLATFORM_FILESYSTEM_DISK', 'public'),
        'generator' => Generator::class,
    ],

    

    'icons' => [
        'bs'  => BootstrapIconsPath::getFolder(),
    ],

    

    'notifications' => [
        'enabled'  => true,
        'interval' => 60,
    ],

    

    'search' => [
        
    ],

    

    'turbo' => [
        'cache'          => true,
        'prefetch'       => true,
        'refresh-method' => 'replace',
        'refresh-scroll' => 'preserve',
    ],

    

    'fallback' => true,

    

    'workspace' => 'platform::workspace.compact',

    

    'prevents_abandonment' => true,

    

    'provider' => PlatformProvider::class,

];
