<?php

use Xternalsoft\LararmisVipr\LararmisVipr;

/** @var LararmisVipr $vipr */
$vipr = require_once __DIR__.'/bootstrap.php';

$response = $vipr->reports()->generate(reportType: 'export_assets', overrideCache: true);

echo $response->body()."\n";
