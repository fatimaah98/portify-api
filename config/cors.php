<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // Credentialed browser requests need explicit allowed origins, so a wildcard is not an option
    // here: every host the panel is served from has to be listed, www included. Values are trimmed
    // because the list is edited by hand in the server .env and a stray space breaks the match.
    // A trailing slash is stripped too: browsers never send one in the Origin header.
    'allowed_origins' => array_filter(array_map(fn($origin) => rtrim(trim($origin), '/'), explode(',', env(
        'CORS_ALLOWED_ORIGINS',
        'https://portify.ir,https://www.portify.ir,https://dashboard.portify.ir,http://localhost:3000,http://localhost:5173,http://127.0.0.1:3000,http://127.0.0.1:5173,https://admin-panel.portify.ir'
    )))),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,

];
