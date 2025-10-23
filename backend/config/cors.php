<?php
return [
    'paths' => ['api/*'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['http://localhost:4200'], // URL de ton frontend Angular
    'allowed_headers' => ['*'],
    'supports_credentials' => false,  // puisque pas d’auth avec cookies
];
