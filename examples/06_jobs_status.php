<?php

use Xternalsoft\LararmisVipr\LararmisVipr;

/** @var LararmisVipr $vipr */
$vipr = require_once __DIR__.'/bootstrap.php';

$jobId = 'job_0123456789abcdef';

$response = $vipr->jobs()->status($jobId);

echo $response->body()."\n";
