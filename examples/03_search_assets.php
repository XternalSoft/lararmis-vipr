<?php

use Xternalsoft\LararmisVipr\LararmisVipr;

/** @var LararmisVipr $vipr */
$vipr = require_once __DIR__.'/bootstrap.php';

$filters = [
    [
        'field' => 'is_active',
        'value' => [
            ['operator' => 'equals', 'value' => true],
        ],
    ],
];

$response = $vipr->assets()->search(filters: $filters, pageSize: 2);

echo $response->body()."\n";
