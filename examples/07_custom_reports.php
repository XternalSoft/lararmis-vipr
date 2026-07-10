<?php

use Xternalsoft\LararmisVipr\LararmisVipr;

/** @var LararmisVipr $vipr */
$vipr = require_once __DIR__.'/bootstrap.php';

// Try to check status of a specific execution ID: 6a4fb9d1a90b82ff17f5fa44
$response = $vipr->reports()->getCustomReportRunStatus('6a4fb9d1a90b82ff17f5fa44');

echo $response->body()."\n";
