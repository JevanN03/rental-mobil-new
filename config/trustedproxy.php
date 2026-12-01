<?php

$proxies = env('TRUSTED_PROXIES', '127.0.0.1,::1,10.0.0.0/8,172.16.0.0/12,192.168.0.0/16');

if (is_string($proxies)) {
    $trimmed = trim($proxies);

    $proxies = ($trimmed === '*' || $trimmed === '**')
        ? $trimmed
        : array_values(array_filter(array_map('trim', explode(',', $trimmed))));
}

return [

    /*
    | Alamat IP atau subnet reverse proxy yang dipercaya (kompatibel dengan config:cache).
    | Bawaan mempercayai jaringan lokal/privat (Nginx lokal, Docker, Coolify, Load Balancer internal).
    | Ubah TRUSTED_PROXIES=* pada .env jika seluruh trafik masuk melalui Cloudflare atau proxy publik.
    */

    'proxies' => $proxies,

];
