<?php

use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Xternalsoft\LararmisVipr\Data\JobStatusData;
use Xternalsoft\LararmisVipr\Facades\LararmisVipr;
use Xternalsoft\LararmisVipr\Requests\Jobs\GetJobStatusRequest;

test('it can fetch background job status and cast to JobStatusData DTO', function () {
    $mockClient = new MockClient([
        GetJobStatusRequest::class => MockResponse::make([
            'job_id' => 'job_123_abc',
            'status' => 'completed',
            'result' => ['total_processed' => 45],
        ], 200),
    ]);

    LararmisVipr::connector()->withMockClient($mockClient);

    $response = LararmisVipr::jobs()->status('job_123_abc');
    expect($response->successful())->toBeTrue();

    $dto = $response->dto();
    expect($dto)->toBeInstanceOf(JobStatusData::class);
    expect($dto->jobId)->toBe('job_123_abc');
    expect($dto->status)->toBe('completed');
    expect($dto->result)->toBe(['total_processed' => 45]);
});
