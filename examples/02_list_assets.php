<?php

use Xternalsoft\LararmisVipr\LararmisVipr;

/** @var LararmisVipr $vipr */
$vipr = require_once __DIR__.'/bootstrap.php';

$response = $vipr->assets()->list(page: 1, pageSize: 2);

echo $response->body()."\n";
