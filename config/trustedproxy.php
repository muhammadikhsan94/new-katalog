<?php

// Dibaca middleware TrustProxies bila properti $proxies kosong.
// Di Docker, aplikasi berada di belakang Caddy sehingga TRUSTED_PROXIES=*.
return [
    'proxies' => env('TRUSTED_PROXIES'),
];
