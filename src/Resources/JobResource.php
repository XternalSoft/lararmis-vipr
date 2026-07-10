<?php

namespace Xternalsoft\LararmisVipr\Resources;

use Saloon\Http\BaseResource;
use Saloon\Http\Response;
use Xternalsoft\LararmisVipr\Requests\Jobs\GetJobStatusRequest;

class JobResource extends BaseResource
{
    /**
     * Retrieve the status of a background job.
     */
    public function status(string $jobId): Response
    {
        return $this->connector->send(new GetJobStatusRequest($jobId));
    }
}
