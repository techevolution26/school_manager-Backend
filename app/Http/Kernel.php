<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel {
    // …

    /**
    * The application's route middleware aliases.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array<string,string>
     */
    protected $routeMiddleware = [
        // you can still alias other middleware here…
        'identify.tenant' => \App\Http\Middleware\IdentifyTenant::class,];

    /**
     * The application's middleware groups.
    *
    * @var array<string, array<int, string>>
    */
    protected $middlewareGroups = [
        'web' => [
            // …
        ],

        'api' => [
            'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            // note: we don’t auto‑apply identify.tenant here,
            // we’ll chain it explicitly in routes/api.php
        ],
    ];
}
