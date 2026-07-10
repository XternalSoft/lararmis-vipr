<?php

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\LazyCollection;
use Xternalsoft\LararmisVipr\Data\CustomReportRunData;
use Xternalsoft\LararmisVipr\Support\ReportDownloader;
use Xternalsoft\LararmisVipr\Support\ReportReader;

test('it can stream and parse gzipped NDJSON files', function () {
    $tempFile = tempnam(sys_get_temp_dir(), 'test_ndjson_').'.json.gz';
    $gz = gzopen($tempFile, 'w');
    gzwrite($gz, json_encode(['id' => 1, 'name' => 'Asset A'])."\n");
    gzwrite($gz, json_encode(['id' => 2, 'name' => 'Asset B'])."\n");
    gzclose($gz);

    try {
        $collection = ReportReader::streamNdjsonGz($tempFile);

        expect($collection)->toBeInstanceOf(LazyCollection::class);
        $data = $collection->toArray();

        expect($data)->toHaveCount(2);
        expect($data[0]['name'])->toBe('Asset A');
        expect($data[1]['id'])->toBe(2);
    } finally {
        if (file_exists($tempFile)) {
            unlink($tempFile);
        }
    }
});

test('it can stream and parse gzipped CSV files', function () {
    $tempFile = tempnam(sys_get_temp_dir(), 'test_csv_').'.csv.gz';
    $gz = gzopen($tempFile, 'w');
    gzwrite($gz, "id,name,region\n");
    gzwrite($gz, "10,Asset C,us-east1\n");
    gzwrite($gz, "20,Asset D,eu-west1\n");
    gzclose($gz);

    try {
        $collection = ReportReader::streamCsvGz($tempFile);

        expect($collection)->toBeInstanceOf(LazyCollection::class);
        $data = $collection->toArray();

        expect($data)->toHaveCount(2);
        expect($data[0])->toBe(['id' => '10', 'name' => 'Asset C', 'region' => 'us-east1']);
        expect($data[1])->toBe(['id' => '20', 'name' => 'Asset D', 'region' => 'eu-west1']);
    } finally {
        if (file_exists($tempFile)) {
            unlink($tempFile);
        }
    }
});

test('it can download files using ReportDownloader stream sink', function () {
    $destinationFile = tempnam(sys_get_temp_dir(), 'dest_').'.gz';
    if (file_exists($destinationFile)) {
        unlink($destinationFile);
    }

    // Mock Guzzle Handler to return the mock file contents
    $mockHandler = new MockHandler([
        new Response(200, [], 'test report streaming data content'),
    ]);
    $handlerStack = HandlerStack::create($mockHandler);
    $mockClient = new Client(['handler' => $handlerStack]);

    ReportDownloader::setClient($mockClient);

    try {
        $url = 'https://fake-s3-bucket.amazonaws.com/report.json.gz';
        $result = ReportDownloader::downloadFromUrl($url, $destinationFile);

        expect($result)->toBeTrue();
        expect(file_exists($destinationFile))->toBeTrue();
        expect(file_get_contents($destinationFile))->toBe('test report streaming data content');
    } finally {
        if (file_exists($destinationFile)) {
            unlink($destinationFile);
        }
    }
});

test('it can download custom report run using ReportDownloader', function () {
    $destinationFile = tempnam(sys_get_temp_dir(), 'dest_run_').'.gz';
    if (file_exists($destinationFile)) {
        unlink($destinationFile);
    }

    $mockHandler = new MockHandler([
        new Response(200, [], 'gzipped content bytes'),
    ]);
    $handlerStack = HandlerStack::create($mockHandler);
    $mockClient = new Client(['handler' => $handlerStack]);

    ReportDownloader::setClient($mockClient);

    // Create custom report run with S3 URL
    $run = new CustomReportRunData(
        id: 'run_123',
        scheduledReportId: 'sch_123',
        name: 'Report',
        status: 'READY',
        type: 'NDJSON',
        entity: 'Findings',
        estimatedFileSizeBytes: 100,
        createdAt: 'now',
        createdBy: 'greg',
        ranBy: 'greg',
        description: null,
        downloadUrl: 'https://fake-s3.com/run_123.gz'
    );

    try {
        $result = ReportDownloader::download($run, $destinationFile);

        expect($result)->toBeTrue();
        expect(file_exists($destinationFile))->toBeTrue();
        expect(file_get_contents($destinationFile))->toBe('gzipped content bytes');
    } finally {
        if (file_exists($destinationFile)) {
            unlink($destinationFile);
        }
    }
});
