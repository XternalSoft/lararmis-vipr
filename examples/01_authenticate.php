<?php

use Xternalsoft\LararmisVipr\LararmisVipr;

/** @var LararmisVipr $vipr */
$vipr = require_once __DIR__.'/bootstrap.php';

$response = $vipr->auth()->authenticate(
    getenv('ARMIS_VIPR_CLIENT_ID') ?: 'YOUR_CLIENT_ID',
    getenv('ARMIS_VIPR_CLIENT_SECRET') ?: 'YOUR_CLIENT_SECRET'
);

echo $response->body()."\n";
