<?php

namespace Xternalsoft\LararmisVipr\Requests\Jobs;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Xternalsoft\LararmisVipr\Data\JobStatusData;

class GetJobStatusRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $jobId
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/jobs/status/'.urlencode($this->jobId);
    }

    /**
     * Map the response to the JobStatusData DTO.
     */
    public function createDtoFromResponse(Response $response): JobStatusData
    {
        return JobStatusData::fromResponse($response);
    }
}
