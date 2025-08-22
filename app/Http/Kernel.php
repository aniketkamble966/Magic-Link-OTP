<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $middlewareAliases = [
        // ...
        'token.auth' => \App\Http\Middleware\TokenAuth::class,
    ];
}
