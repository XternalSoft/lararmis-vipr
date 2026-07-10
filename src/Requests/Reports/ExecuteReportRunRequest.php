<?php

namespace Xternalsoft\LararmisVipr\Requests\Reports;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Xternalsoft\LararmisVipr\Data\CustomReportRunData;

class ExecuteReportRunRequest extends Request
{
    protected Method $method = Method::POST;

    public function __construct(
        protected string $scheduledReportId
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/custom_reports/custom_reports/run/'.urlencode($this->scheduledReportId);
    }

    /**
     * Map the response to the CustomReportRunData DTO.
     */
    public function createDtoFromResponse(Response $response): CustomReportRunData
    {
        return CustomReportRunData::fromArray($response->json());
    }
}
