<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Filters extends BaseConfig
{
    // Register custom filters
    public array $aliases = [
        'csrf'     => \CodeIgniter\Filters\CSRF::class,
        'toolbar'  => \CodeIgniter\Filters\DebugToolbar::class,
        'honeypot' => \CodeIgniter\Filters\Honeypot::class,
        'jwt'      => \App\Filters\JWTFilter::class,
        'cors'     => \App\Filters\CorsFilter::class,
    ];

    // Always run these filters
    public array $globals = [
        'before' => [
            'cors',
            // 'csrf' // disabled for API
        ],
        'after' => [],
    ];

    public array $methods = [];
    public array $filters = [];
}
