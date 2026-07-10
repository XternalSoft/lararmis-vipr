<?php

require_once __DIR__.'/../vendor/autoload.php';

use Xternalsoft\LararmisVipr\LararmisVipr;

// You can run these examples by setting your credentials here or in environment variables
$baseUrl = getenv('ARMIS_VIPR_BASE_URL') ?: 'https://silkapi.us1.app.silk.security';
$clientId = getenv('ARMIS_VIPR_CLIENT_ID') ?: 'YOUR_CLIENT_ID';
$clientSecret = getenv('ARMIS_VIPR_CLIENT_SECRET') ?: 'YOUR_CLIENT_SECRET';
$token = getenv('ARMIS_VIPR_TOKEN') ?: null;

if ($clientId === 'YOUR_CLIENT_ID' && ! $token) {
    echo "⚠️  Please configure your credentials in 'examples/bootstrap.php' or set the environment variables.\n\n";
}

$vipr = new LararmisVipr(
    baseUrl: $baseUrl,
    clientId: $clientId,
    clientSecret: $clientSecret,
    token: $token
);

return $vipr;
