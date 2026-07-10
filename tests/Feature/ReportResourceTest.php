<?php

use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Xternalsoft\LararmisVipr\Data\CustomReportData;
use Xternalsoft\LararmisVipr\Data\CustomReportRunData;
use Xternalsoft\LararmisVipr\Data\ReportExportResponseData;
use Xternalsoft\LararmisVipr\Facades\LararmisVipr;
use Xternalsoft\LararmisVipr\Requests\Reports\ExecuteReportRunRequest;
use Xternalsoft\LararmisVipr\Requests\Reports\GenerateDataExportRequest;
use Xternalsoft\LararmisVipr\Requests\Reports\GetCustomReportRunStatusRequest;
use Xternalsoft\LararmisVipr\Requests\Reports\GetDataExportRequest;
use Xternalsoft\LararmisVipr\Requests\Reports\ListCustomReportRunsRequest;
use Xternalsoft\LararmisVipr\Requests\Reports\ListScheduledCustomReportsRequest;

test('it can generate data export and cast to DTO', function () {
    $mockClient = new MockClient([
        GenerateDataExportRequest::class => MockResponse::make([
            'report_id' => 'report_123',
        ], 201),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $response = LararmisVipr::reports()->generate();
    expect($response->successful())->toBeTrue();

    $dto = $response->dto();
    expect($dto)->toBeInstanceOf(ReportExportResponseData::class);
    expect($dto->reportId)->toBe('report_123');
});

test('it can download raw standard report', function () {
    $mockClient = new MockClient([
        GetDataExportRequest::class => MockResponse::make("row_1\nrow_2", 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $response = LararmisVipr::reports()->get('report_123');
    expect($response->successful())->toBeTrue();
    expect($response->body())->toBe("row_1\nrow_2");
});

test('it can list scheduled custom reports and cast to DTO array', function () {
    $mockClient = new MockClient([
        ListScheduledCustomReportsRequest::class => MockResponse::make([
            [
                'id' => '6a4fb3ba5c3d100c5ee61667',
                'name' => 'Most dangerous finding',
                'created_at' => '2026-07-09T14:44:10.496000Z',
                'created_by' => 'user@example.com',
                'entity' => 'Findings',
                'type' => 'NDJSON',
            ],
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $reports = LararmisVipr::reports()->listScheduledCustomReports()->dto();

    expect($reports)->toBeArray();
    expect($reports)->toHaveCount(1);
    expect($reports[0])->toBeInstanceOf(CustomReportData::class);
    expect($reports[0]->id)->toBe('6a4fb3ba5c3d100c5ee61667');
    expect($reports[0]->name)->toBe('Most dangerous finding');
});

test('it can list custom report runs and cast to DTO array', function () {
    $mockClient = new MockClient([
        ListCustomReportRunsRequest::class => MockResponse::make([
            [
                'id' => '6a4fb9d1a90b82ff17f5fa44',
                'scheduledReportId' => '6a4fb3ba5c3d100c5ee61667',
                'name' => 'Most dangerous finding',
                'status' => 'READY',
                'type' => 'NDJSON',
                'entity' => 'Findings',
                'estimatedFileSizeBytes' => 240052,
                'created_at' => '2026-07-09T15:10:09.963000Z',
                'created_by' => 'user@example.com',
                'ran_by' => 'user@example.com',
            ],
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $runs = LararmisVipr::reports()->listCustomReportRuns('6a4fb3ba5c3d100c5ee61667')->dto();

    expect($runs)->toBeArray();
    expect($runs)->toHaveCount(1);
    expect($runs[0])->toBeInstanceOf(CustomReportRunData::class);
    expect($runs[0]->id)->toBe('6a4fb9d1a90b82ff17f5fa44');
    expect($runs[0]->status)->toBe('READY');
    expect($runs[0]->estimatedFileSizeBytes)->toBe(240052);
});

test('it can execute custom report run and cast to DTO', function () {
    $mockClient = new MockClient([
        ExecuteReportRunRequest::class => MockResponse::make([
            'id' => '6a4fb9d1a90b82ff17f5fa44',
            'status' => 'RUNNING',
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $run = LararmisVipr::reports()->executeCustomReportRun('6a4fb3ba5c3d100c5ee61667')->dto();

    expect($run)->toBeInstanceOf(CustomReportRunData::class);
    expect($run->id)->toBe('6a4fb9d1a90b82ff17f5fa44');
    expect($run->status)->toBe('RUNNING');
});

test('it can fetch custom report run status and cast to DTO with download_url', function () {
    $mockClient = new MockClient([
        GetCustomReportRunStatusRequest::class => MockResponse::make([
            'id' => '6a4fb9d1a90b82ff17f5fa44',
            'status' => 'READY',
            'download_url' => 'https://s3.amazonaws.com/my-report-archive.zip',
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $runStatus = LararmisVipr::reports()->getCustomReportRunStatus('6a4fb9d1a90b82ff17f5fa44')->dto();

    expect($runStatus)->toBeInstanceOf(CustomReportRunData::class);
    expect($runStatus->id)->toBe('6a4fb9d1a90b82ff17f5fa44');
    expect($runStatus->status)->toBe('READY');
    expect($runStatus->downloadUrl)->toBe('https://s3.amazonaws.com/my-report-archive.zip');
});

test('latestReadyRun helper fetches ready run and detailed status with download_url', function () {
    $mockClient = new MockClient([
        ListCustomReportRunsRequest::class => MockResponse::make([
            [
                'id' => 'run_running_1',
                'status' => 'RUNNING',
            ],
            [
                'id' => 'run_ready_2',
                'status' => 'READY',
            ],
        ], 200),
        GetCustomReportRunStatusRequest::class => MockResponse::make([
            'id' => 'run_ready_2',
            'status' => 'READY',
            'download_url' => 'https://s3.amazonaws.com/ready-report.zip',
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $latestRun = LararmisVipr::reports()->latestReadyRun('6a4fb3ba5c3d100c5ee61667');

    expect($latestRun)->toBeInstanceOf(CustomReportRunData::class);
    expect($latestRun->id)->toBe('run_ready_2');
    expect($latestRun->status)->toBe('READY');
    expect($latestRun->downloadUrl)->toBe('https://s3.amazonaws.com/ready-report.zip');
});
