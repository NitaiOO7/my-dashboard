<?php

return [
    'provider' => env('CRICKET_PROVIDER', 'cricapi'),
    'api_key' => env('CRICKET_API_KEY'),
    'refresh_seconds' => env('CRICKET_REFRESH_SECONDS', 20),
];
