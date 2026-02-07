<?php

namespace Admin\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $middleware = [
        \Admin\Http\Middleware\HandleCors::class,
    ];

    protected $middlewareGroups = [
        'web' => [],
        'api' => [
            'cors',
            'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    protected $routeMiddleware = [
        'cors' => \Admin\Http\Middleware\HandleCors::class,
        'jwt' => \Admin\Http\Middleware\JwtMiddleware::class,
        'permission' => \Admin\Http\Middleware\PermissionMiddleware::class,
    ];
}