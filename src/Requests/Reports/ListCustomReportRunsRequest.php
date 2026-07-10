<?php

namespace Xternalsoft\LararmisVipr\Requests\Reports;

use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Xternalsoft\LararmisVipr\Data\CustomReportRunData;

class ListCustomReportRunsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected string $scheduledReportId
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/v1/custom_reports/custom_reports/list/'.urlencode($this->scheduledReportId);
    }

    /**
     * Map the response to an array of CustomReportRunData DTOs.
     *
     * @return CustomReportRunData[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return CustomReportRunData::fromResponse($response);
    }
}
