<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Public cache refresh token
    |--------------------------------------------------------------------------
    |
    | GET /cache/refresh-public?token=... requires this value (from .env).
    | Use a long random string in production.
    |
    */

    'cache_refresh_token' => env('CACHE_REFRESH_TOKEN', ''),

];
